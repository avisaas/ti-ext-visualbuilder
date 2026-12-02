(function () {
    const boot = window.__VB_STUDIO_BOOT;
    const i18n = boot.i18n || {};
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const iframe = document.getElementById('vbPreviewFrame');
    const frameWrap = document.getElementById('vbDeviceFrame');

    function t(key, fallback) {
        return (typeof i18n[key] === 'string' && i18n[key] !== '') ? i18n[key] : (fallback || key);
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    let state = JSON.parse(JSON.stringify(boot.state));
    let catalog = boot.catalog;
    let selected = null; // { id, elType }
    let activeSubtab = 'content';
    let history = [JSON.stringify(state.payload)];
    let historyIdx = 0;
    let mediaCallback = null;
    let cssDebounce = null;
    let renderDebounce = null;

    function uid(prefix) {
        return prefix + '_' + Math.random().toString(36).slice(2, 9);
    }

    function deepClone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function toast(msg, isError) {
        const el = document.getElementById('vbToast');
        el.textContent = msg;
        el.className = 'vb-toast is-show' + (isError ? ' is-error' : '');
        clearTimeout(el._t);
        el._t = setTimeout(() => el.classList.remove('is-show'), 2600);
    }

    async function apiPost(endpoint, body) {
        const payload = Object.assign({ ui_lang: boot.uiLocale || 'en' }, body || {});
        const res = await fetch(boot.apiBase + '/' + endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || t('api_error', 'API error'));
        return data;
    }

    function postToIframe(type, data) {
        if (iframe && iframe.contentWindow) {
            iframe.contentWindow.postMessage(Object.assign({ source: 'vb-studio', type }, data || {}), window.location.origin);
        }
    }

    function pushHistory() {
        const snap = JSON.stringify(state.payload);
        if (history[historyIdx] === snap) return;
        history = history.slice(0, historyIdx + 1);
        history.push(snap);
        if (history.length > 40) history.shift();
        historyIdx = history.length - 1;
    }

    function findNode(id) {
        for (let si = 0; si < (state.payload.sections || []).length; si++) {
            const sec = state.payload.sections[si];
            if (sec.id === id) return { kind: 'section', node: sec, si };
            for (let ci = 0; ci < (sec.columns || []).length; ci++) {
                const col = sec.columns[ci];
                if (col.id === id) return { kind: 'column', node: col, sec, si, ci };
                for (let wi = 0; wi < (col.widgets || []).length; wi++) {
                    const w = col.widgets[wi];
                    if (w.id === id) return { kind: 'widget', node: w, col, sec, si, ci, wi };
                }
            }
        }
        return null;
    }

    function findColumn(colId) {
        for (const sec of state.payload.sections || []) {
            for (const col of sec.columns || []) {
                if (col.id === colId) return col;
            }
        }
        return null;
    }

    function makeSection(layoutKey) {
        const preset = catalog.sectionLayouts[layoutKey] || catalog.sectionLayouts['cols-1'];
        return {
            id: uid('sec'),
            layout: layoutKey,
            settings: { container: 'boxed', max_width: '', gap: '20px', align_items: 'stretch' },
            style: { background_type: 'none', background_color: '', gradient_from: '#111827', gradient_to: '#334155', gradient_angle: '135deg', background_image: '', overlay_color: 'rgba(0,0,0,0.4)', color: '', border_style: 'none', border_width: '0', border_color: '#e2e8f0', border_radius: '0px', shadow: 'none' },
            advanced: { padding: { top: '36', right: '16', bottom: '36', left: '16', unit: 'px' }, margin: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' }, hide_desktop: false, hide_tablet: false, hide_mobile: false, css_id: '', css_class: '', custom_css: '' },
            columns: preset.widths.map((w) => ({
                id: uid('col'),
                width: w,
                settings: { vertical_align: 'flex-start' },
                style: { background_color: '', border_style: 'none', border_width: '0', border_color: '#e2e8f0', border_radius: '0px', shadow: 'none' },
                advanced: { padding: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' }, margin: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' }, css_class: '', custom_css: '' },
                widgets: [],
            })),
        };
    }

    function makeWidget(type) {
        const def = catalog.widgets[type];
        const d = def ? deepClone(def.defaults) : { content: {}, style: {}, advanced: {} };
        return { id: uid('w'), type, content: d.content || {}, style: d.style || {}, advanced: d.advanced || {} };
    }

    async function refreshCanvasOnServer(selectId, selectType) {
        try {
            const res = await apiPost('render-widget', {
                node_type: 'canvas',
                node: state.payload,
                custom_css: state.custom_css || '',
                target_type: state.targetType,
                target_code: state.targetCode,
            });
            postToIframe('vb:replace-canvas', { html: res.html, selectId, selectType });
            renderNavigator();
        } catch (err) {
            toast(err.message, true);
        }
    }

    async function refreshSingleNode(nodeId) {
        const found = findNode(nodeId);
        if (!found) return;
        try {
            const res = await apiPost('render-widget', {
                node_type: found.kind === 'section' ? 'section' : 'widget',
                node: found.node,
            });
            postToIframe('vb:replace-node', { id: nodeId, html: res.html });
            syncAllCssToIframe();
        } catch (err) {
            toast(err.message, true);
        }
    }

    function compileQuickCssClient() {
        // Re-render CSS via quick canvas sync or lightweight server css compile
        clearTimeout(cssDebounce);
        cssDebounce = setTimeout(syncAllCssToIframe, 120);
    }

    async function syncAllCssToIframe() {
        try {
            const res = await apiPost('render-widget', {
                node_type: 'canvas',
                node: state.payload,
                custom_css: state.custom_css || '',
                target_type: state.targetType,
                target_code: state.targetCode,
            });
            const tmp = document.createElement('div');
            tmp.innerHTML = res.html;
            const styleEl = tmp.querySelector('style[data-vb-scope]');
            postToIframe('vb:apply-css', { css: styleEl ? styleEl.textContent : '' });
        } catch (_) {}
    }

    function scheduleNodeRender(nodeId) {
        clearTimeout(renderDebounce);
        renderDebounce = setTimeout(() => refreshSingleNode(nodeId), 180);
    }

    function switchTab(tabName) {
        document.querySelectorAll('.vb-stab').forEach((b) => b.classList.toggle('is-active', b.dataset.tab === tabName));
        document.querySelectorAll('.vb-panel').forEach((p) => p.classList.toggle('is-active', p.dataset.panel === tabName));
    }

    function renderElementsPanel() {
        const presetHost = document.getElementById('vbSectionPresets');
        presetHost.innerHTML = '';
        Object.entries(catalog.sectionLayouts).forEach(([key, preset]) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'vb-preset-btn';
            btn.title = preset.label;
            const bars = preset.widths.map((w) => `<span style="width:${w}%"></span>`).join('');
            btn.innerHTML = `<div class="vb-preset-bars">${bars}</div><span>${escHtml(preset.label.split('(')[0].trim())}</span>`;
            btn.addEventListener('click', () => addSection(key));
            presetHost.appendChild(btn);
        });

        renderWidgetsList('');
    }

    function renderWidgetsList(filter) {
        const host = document.getElementById('vbWidgetCategories');
        host.innerHTML = '';
        const q = (filter || '').trim().toLowerCase();

        catalog.categories.forEach((cat) => {
            const list = Object.values(catalog.widgets).filter((w) =>
                w.category === cat.id && (!q || w.name.toLowerCase().includes(q) || w.type.toLowerCase().includes(q))
            );
            if (!list.length) return;

            const heading = document.createElement('div');
            heading.className = 'vb-panel-heading';
            heading.textContent = cat.label;
            host.appendChild(heading);

            const grid = document.createElement('div');
            grid.className = 'vb-widget-grid';
            list.forEach((w) => {
                const tile = document.createElement('div');
                tile.className = 'vb-widget-tile';
                tile.draggable = true;
                tile.innerHTML = `<i class="${w.icon}"></i><span>${w.name}</span>`;
                tile.addEventListener('dragstart', (e) => {
                    e.dataTransfer.setData('text/vb-new-widget', w.type);
                });
                tile.addEventListener('click', () => insertWidgetOnClick(w.type));
                grid.appendChild(tile);
            });
            host.appendChild(grid);
        });
    }

    async function addSection(layoutKey) {
        const sec = makeSection(layoutKey || 'cols-1');
        state.payload.sections = state.payload.sections || [];
        state.payload.sections.push(sec);
        pushHistory();
        await refreshCanvasOnServer(sec.id, 'section');
        openInspector(sec.id, 'section');
    }

    async function insertWidgetOnClick(widgetType) {
        const widget = makeWidget(widgetType);
        state.payload.sections = state.payload.sections || [];
        let targetCol = null;
        if (selected) {
            const found = findNode(selected.id);
            if (found && found.kind === 'column') targetCol = found.node;
            else if (found && found.kind === 'widget') targetCol = found.col;
            else if (found && found.kind === 'section' && found.node.columns?.length) targetCol = found.node.columns[0];
        }
        if (!targetCol) {
            if (!state.payload.sections.length) {
                state.payload.sections.push(makeSection('cols-1'));
            }
            targetCol = state.payload.sections[state.payload.sections.length - 1].columns[0];
        }
        targetCol.widgets = targetCol.widgets || [];
        targetCol.widgets.push(widget);
        pushHistory();
        await refreshCanvasOnServer(widget.id, 'widget');
        openInspector(widget.id, 'widget');
    }

    function openInspector(id, elType) {
        selected = { id, elType };
        const found = findNode(id);
        if (!found) return;

        document.getElementById('vbInspectorEmpty').style.display = 'none';
        document.getElementById('vbInspectorActive').style.display = 'block';
        switchTab('inspector');

        let title = t('element', 'Element');
        if (found.kind === 'section') title = t('section', 'Section');
        else if (found.kind === 'column') title = t('column', 'Column') + ' (' + Math.round(found.node.width || 100) + '%)';
        else if (found.kind === 'widget') title = (catalog.widgets[found.node.type]?.name || found.node.type);

        document.getElementById('vbInspectorTitle').textContent = title;
        document.getElementById('vbInspDup').style.display = found.kind === 'column' ? 'none' : '';
        document.getElementById('vbInspDel').style.display = found.kind === 'column' ? 'none' : '';

        renderInspectorFields(found);
        renderNavigator();
    }

    function renderInspectorFields(found) {
        const body = document.getElementById('vbInspectorBody');
        body.innerHTML = '';

        const node = found.node;
        const onMutate = (needsHtmlRefresh) => {
            pushHistory();
            if (needsHtmlRefresh) {
                scheduleNodeRender(node.id);
            } else {
                compileQuickCssClient();
            }
        };

        if (found.kind === 'section') {
            if (activeSubtab === 'content') {
                body.appendChild(makeSelectField(t('cols_label', 'Columns Layout'), node.layout, Object.fromEntries(Object.entries(catalog.sectionLayouts).map(([k, v]) => [k, v.label])), async (val) => {
                    const preset = catalog.sectionLayouts[val];
                    if (!preset) return;
                    const oldWidgets = (node.columns || []).map((c) => c.widgets || []);
                    node.layout = val;
                    node.columns = preset.widths.map((w, idx) => ({
                        id: uid('col'),
                        width: w,
                        settings: { vertical_align: 'flex-start' },
                        style: { background_color: '', border_style: 'none', border_width: '0', border_color: '#e2e8f0', border_radius: '0px', shadow: 'none' },
                        advanced: { padding: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' }, margin: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' }, css_class: '', custom_css: '' },
                        widgets: oldWidgets[idx] || [],
                    }));
                    // Move extra widgets from removed columns into last column
                    for (let i = preset.widths.length; i < oldWidgets.length; i++) {
                        node.columns[node.columns.length - 1].widgets.push(...oldWidgets[i]);
                    }
                    pushHistory();
                    await refreshCanvasOnServer(node.id, 'section');
                }));
                body.appendChild(makeSelectField(t('container_width', 'Container Width'), node.settings.container || 'boxed', { boxed: t('container_boxed', 'Boxed (Centered)'), full: t('container_full', 'Full Width') }, (val) => { node.settings.container = val; onMutate(false); }));
                body.appendChild(makeTextField(t('col_gap', 'Column Gap'), node.settings.gap || '20px', (val) => { node.settings.gap = val; onMutate(false); }));
                body.appendChild(makeSelectField(t('valign', 'Vertical Alignment'), node.settings.align_items || 'stretch', { stretch: t('valign_stretch', 'Stretch'), 'flex-start': t('valign_top', 'Top'), center: t('valign_center', 'Center'), 'flex-end': t('valign_bottom', 'Bottom') }, (val) => { node.settings.align_items = val; onMutate(false); }));
            } else if (activeSubtab === 'style') {
                body.appendChild(makeSelectField(t('bg_type', 'Background Type'), node.style.background_type || 'none', { none: t('bg_none', 'Transparent'), color: t('bg_color', 'Solid Color'), gradient: t('bg_gradient', 'Gradient'), image: t('bg_image', 'Image') }, (val) => { node.style.background_type = val; renderInspectorFields(found); onMutate(false); }));
                if ((node.style.background_type || 'none') === 'color') {
                    body.appendChild(makeColorField(t('bg_color_lbl', 'Background Color'), node.style.background_color || '#ffffff', (val) => { node.style.background_color = val; onMutate(false); }));
                } else if (node.style.background_type === 'gradient') {
                    body.appendChild(makeColorField(t('grad_from', 'Gradient Start'), node.style.gradient_from || '#111827', (val) => { node.style.gradient_from = val; onMutate(false); }));
                    body.appendChild(makeColorField(t('grad_to', 'Gradient End'), node.style.gradient_to || '#334155', (val) => { node.style.gradient_to = val; onMutate(false); }));
                    body.appendChild(makeTextField(t('grad_angle', 'Angle (e.g. 135deg)'), node.style.gradient_angle || '135deg', (val) => { node.style.gradient_angle = val; onMutate(false); }));
                } else if (node.style.background_type === 'image') {
                    body.appendChild(makeMediaField(t('bg_img_lbl', 'Background Image'), node.style.background_image || '', (val) => { node.style.background_image = val; onMutate(false); }));
                    body.appendChild(makeTextField(t('overlay_lbl', 'Overlay (e.g. rgba(0,0,0,0.45))'), node.style.overlay_color || 'rgba(0,0,0,0.45)', (val) => { node.style.overlay_color = val; onMutate(false); }));
                }
                body.appendChild(makeColorField(t('sec_text_color', 'Section Text Color'), node.style.color || '', (val) => { node.style.color = val; onMutate(false); }));
                body.appendChild(makeSelectField(t('shadow', 'Box Shadow'), node.style.shadow || 'none', { none: t('shadow_none', 'None'), sm: t('shadow_sm', 'Small'), md: t('shadow_md', 'Medium'), lg: t('shadow_lg', 'Large') }, (val) => { node.style.shadow = val; onMutate(false); }));
            } else {
                renderAdvancedTab(body, node, onMutate);
            }
            return;
        }

        if (found.kind === 'column') {
            if (activeSubtab === 'content') {
                body.appendChild(makeNumberField(t('col_width', 'Relative Width (%)'), node.width || 50, 10, 100, (val) => { node.width = parseFloat(val) || 50; onMutate(false); }));
                body.appendChild(makeSelectField(t('valign', 'Vertical Alignment'), node.settings.vertical_align || 'flex-start', { 'flex-start': t('valign_top', 'Top'), center: t('valign_center', 'Center'), 'flex-end': t('valign_bottom', 'Bottom') }, (val) => { node.settings.vertical_align = val; onMutate(false); }));
            } else if (activeSubtab === 'style') {
                body.appendChild(makeColorField(t('col_bg', 'Column Background'), node.style.background_color || '', (val) => { node.style.background_color = val; onMutate(false); }));
                body.appendChild(makeTextField(t('border_radius_px', 'Border Radius (px)'), node.style.border_radius || '0px', (val) => { node.style.border_radius = val; onMutate(false); }));
                body.appendChild(makeSelectField(t('shadow', 'Box Shadow'), node.style.shadow || 'none', { none: t('shadow_none', 'None'), sm: t('shadow_sm', 'Small'), md: t('shadow_md', 'Medium'), lg: t('shadow_lg', 'Large') }, (val) => { node.style.shadow = val; onMutate(false); }));
            } else {
                renderAdvancedTab(body, node, onMutate);
            }
            return;
        }

        // Widget
        const def = catalog.widgets[node.type];
        if (!def) return;

        if (activeSubtab === 'content') {
            (def.fields.content || []).forEach((f) => {
                body.appendChild(renderFieldByType(f, node.content[f.key], (val) => {
                    node.content[f.key] = val;
                    onMutate(true);
                }));
            });
            if (!(def.fields.content || []).length) {
                body.innerHTML = `<p style="color:var(--s-muted)">${escHtml(t('no_content_fields', 'This element has no content settings. Check Style or Advanced tabs.'))}</p>`;
            }
        } else if (activeSubtab === 'style') {
            (def.fields.style || []).forEach((f) => {
                if (f.type === 'responsive_number') {
                    body.appendChild(makeNumberField(f.label + ' (Desktop)', node.style[f.key] ?? '', f.min, f.max, (val) => { node.style[f.key] = val; onMutate(false); }));
                    body.appendChild(makeNumberField(f.label + ' (Tablet)', node.style[f.key + '_tablet'] ?? '', f.min, f.max, (val) => { node.style[f.key + '_tablet'] = val; onMutate(false); }));
                    body.appendChild(makeNumberField(f.label + ' (Mobile)', node.style[f.key + '_mobile'] ?? '', f.min, f.max, (val) => { node.style[f.key + '_mobile'] = val; onMutate(false); }));
                } else {
                    const needsHtml = ['hero', 'three_hero', 'parallax_showcase', 'marquee_bar', 'dish_card', 'promo_banner', 'testimonial', 'info_box', 'accordion', 'icon_box', 'image', 'video', 'divider', 'map', 'site_logo', 'nav_menu', 'social_links'].includes(node.type) || node.type.startsWith('ti_');
                    body.appendChild(renderFieldByType(f, node.style[f.key], (val) => {
                        node.style[f.key] = val;
                        onMutate(needsHtml);
                    }));
                }
            });
        } else {
            renderAdvancedTab(body, node, onMutate);
        }
    }

    function renderAdvancedTab(body, node, onMutate) {
        node.advanced = node.advanced || { padding: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' }, margin: { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' } };
        node.advanced.padding = node.advanced.padding || { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' };
        node.advanced.margin = node.advanced.margin || { top: '0', right: '0', bottom: '0', left: '0', unit: 'px' };

        body.appendChild(makeBoxField(t('padding_px', 'Padding (px)'), node.advanced.padding, () => onMutate(false)));
        body.appendChild(makeBoxField(t('margin_px', 'Margin (px)'), node.advanced.margin, () => onMutate(false)));
        body.appendChild(makeToggleField(t('hide_desktop', 'Hide on Desktop'), !!node.advanced.hide_desktop, (v) => { node.advanced.hide_desktop = v; onMutate(false); }));
        body.appendChild(makeToggleField(t('hide_tablet', 'Hide on Tablet'), !!node.advanced.hide_tablet, (v) => { node.advanced.hide_tablet = v; onMutate(false); }));
        body.appendChild(makeToggleField(t('hide_mobile', 'Hide on Mobile'), !!node.advanced.hide_mobile, (v) => { node.advanced.hide_mobile = v; onMutate(false); }));
        body.appendChild(makeTextField(t('css_id', 'CSS ID'), node.advanced.css_id || '', (v) => { node.advanced.css_id = v; onMutate(true); }));
        body.appendChild(makeTextField(t('css_class', 'CSS Classes'), node.advanced.css_class || '', (v) => { node.advanced.css_class = v; onMutate(true); }));
        body.appendChild(makeTextareaField(t('custom_css_el', 'Element Custom CSS'), node.advanced.custom_css || '', (v) => { node.advanced.custom_css = v; onMutate(false); }));
    }

    function renderFieldByType(f, value, onChange) {
        switch (f.type) {
            case 'textarea':
            case 'richtext':
            case 'code':
                return makeTextareaField(f.label, value ?? '', onChange);
            case 'select':
                return makeSelectField(f.label, value ?? '', f.options || {}, onChange);
            case 'color':
                return makeColorField(f.label, value ?? '', onChange);
            case 'align':
                return makeAlignField(f.label, value ?? 'left', onChange);
            case 'number':
                return makeNumberField(f.label, value ?? '', f.min, f.max, onChange);
            case 'toggle':
                return makeToggleField(f.label, !!value, onChange);
            case 'media':
                return makeMediaField(f.label, value ?? '', onChange);
            case 'font':
                return makeSelectField(f.label, value ?? '', Object.assign({ '': t('font_global', 'Theme Global Font') }, Object.fromEntries(catalog.googleFonts.map((g) => [g, g]))), onChange);
            case 'shadow':
                return makeSelectField(f.label, value ?? 'none', { none: t('shadow_none', 'None'), sm: t('shadow_sm', 'Small'), md: t('shadow_md', 'Medium'), lg: t('shadow_lg', 'Large') }, onChange);
            default:
                return makeTextField(f.label, value ?? '', onChange, f.placeholder);
        }
    }

    function makeFieldWrap(label) {
        const d = document.createElement('div');
        d.className = 'vb-field';
        if (label) {
            const l = document.createElement('label');
            l.textContent = label;
            d.appendChild(l);
        }
        return d;
    }

    function makeTextField(label, val, onChange, placeholder) {
        const w = makeFieldWrap(label);
        const i = document.createElement('input');
        i.type = 'text';
        i.value = val;
        if (placeholder) i.placeholder = placeholder;
        i.addEventListener('input', () => onChange(i.value));
        w.appendChild(i);
        return w;
    }

    function makeNumberField(label, val, min, max, onChange) {
        const w = makeFieldWrap(label);
        const i = document.createElement('input');
        i.type = 'number';
        i.value = val;
        if (min !== undefined) i.min = min;
        if (max !== undefined) i.max = max;
        i.addEventListener('input', () => onChange(i.value));
        w.appendChild(i);
        return w;
    }

    function makeTextareaField(label, val, onChange) {
        const w = makeFieldWrap(label);
        const t = document.createElement('textarea');
        t.value = val;
        t.addEventListener('input', () => onChange(t.value));
        w.appendChild(t);
        return w;
    }

    function makeSelectField(label, val, options, onChange) {
        const w = makeFieldWrap(label);
        const s = document.createElement('select');
        Object.entries(options).forEach(([k, v]) => {
            const opt = document.createElement('option');
            opt.value = k;
            opt.textContent = v;
            if (String(val) === String(k)) opt.selected = true;
            s.appendChild(opt);
        });
        s.addEventListener('change', () => onChange(s.value));
        w.appendChild(s);
        return w;
    }

    function makeColorField(label, val, onChange) {
        const w = makeFieldWrap(label);
        const row = document.createElement('div');
        row.className = 'vb-color-row';
        const picker = document.createElement('input');
        picker.type = 'color';
        picker.value = /^#[0-9a-f]{6}$/i.test(val) ? val : '#6c3bf5';
        const txt = document.createElement('input');
        txt.type = 'text';
        txt.value = val;
        txt.placeholder = t('hex_ph', '#hex or empty');
        picker.addEventListener('input', () => { txt.value = picker.value; onChange(picker.value); });
        txt.addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test(txt.value)) picker.value = txt.value; onChange(txt.value); });
        row.appendChild(picker);
        row.appendChild(txt);
        w.appendChild(row);
        return w;
    }

    function makeAlignField(label, val, onChange) {
        const w = makeFieldWrap(label);
        const row = document.createElement('div');
        row.className = 'vb-align-row';
        [['left', 'fa-align-left'], ['center', 'fa-align-center'], ['right', 'fa-align-right']].forEach(([k, ic]) => {
            const b = document.createElement('button');
            b.type = 'button';
            if (val === k) b.classList.add('is-active');
            b.innerHTML = `<i class="fa ${ic}"></i>`;
            b.addEventListener('click', () => {
                row.querySelectorAll('button').forEach((x) => x.classList.remove('is-active'));
                b.classList.add('is-active');
                onChange(k);
            });
            row.appendChild(b);
        });
        w.appendChild(row);
        return w;
    }

    function makeToggleField(label, checked, onChange) {
        const w = makeFieldWrap('');
        const row = document.createElement('label');
        row.className = 'vb-toggle-row';
        row.innerHTML = `<span>${label}</span>`;
        const cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.checked = checked;
        cb.addEventListener('change', () => onChange(cb.checked));
        row.appendChild(cb);
        w.appendChild(row);
        return w;
    }

    function makeBoxField(label, boxObj, onChange) {
        const w = makeFieldWrap(label);
        const grid = document.createElement('div');
        grid.className = 'vb-box-grid';
        [['top', t('top', 'Top')], ['right', t('right', 'Right')], ['bottom', t('bottom', 'Bottom')], ['left', t('left', 'Left')]].forEach(([side, title]) => {
            const cell = document.createElement('div');
            const inp = document.createElement('input');
            inp.type = 'number';
            inp.value = boxObj[side] ?? '0';
            inp.addEventListener('input', () => { boxObj[side] = inp.value; onChange(); });
            const cap = document.createElement('span');
            cap.textContent = title;
            cell.appendChild(inp);
            cell.appendChild(cap);
            grid.appendChild(cell);
        });
        w.appendChild(grid);
        return w;
    }

    function makeMediaField(label, val, onChange) {
        const w = makeFieldWrap(label);
        const row = document.createElement('div');
        row.className = 'vb-media-row';
        const inp = document.createElement('input');
        inp.type = 'text';
        inp.value = val;
        inp.placeholder = t('img_url_ph', 'Image URL');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'vb-tool-btn';
        btn.innerHTML = '<i class="fa fa-folder-open"></i>';
        btn.title = t('choose_media', 'Choose or upload from Media Library');
        const prev = document.createElement('img');
        prev.className = 'vb-media-preview';
        prev.style.display = val ? 'block' : 'none';
        if (val) prev.src = val;

        const update = (url) => {
            inp.value = url;
            prev.src = url;
            prev.style.display = url ? 'block' : 'none';
            onChange(url);
        };
        inp.addEventListener('input', () => update(inp.value));
        btn.addEventListener('click', () => openMediaModal(update));
        row.appendChild(inp);
        row.appendChild(btn);
        w.appendChild(row);
        w.appendChild(prev);
        return w;
    }

    function renderGlobalStylesForm() {
        const host = document.getElementById('vbGlobalStylesForm');
        host.innerHTML = '';
        const gs = state.global_styles || {};
        gs.colors = gs.colors || {};
        gs.typography = gs.typography || {};
        gs.layout = gs.layout || {};

        const applyGlobalLive = async () => {
            try {
                const res = await apiPost('save', {
                    type: 'global_styles',
                    code: 'global_styles',
                    locale: state.targetType === 'global_styles' ? (state.locale || '*') : '*',
                    mode: 'draft',
                    global_styles: gs,
                });
                postToIframe('vb:apply-global-head', { html: res.globalHeadHtml || '' });
            } catch (_) {}
        };

        let gsDeb = null;
        const scheduleGs = () => {
            clearTimeout(gsDeb);
            gsDeb = setTimeout(applyGlobalLive, 180);
        };

        host.appendChild(makeToggleField(t('global_enable', 'Enable Global Styles on Site'), !!state.global_styles_active, (v) => { state.global_styles_active = v; }));
        const h1 = document.createElement('div'); h1.className = 'vb-panel-heading'; h1.textContent = t('global_palette', 'Color Palette'); host.appendChild(h1);
        [['primary', t('c_primary', 'Primary Color')], ['secondary', t('c_secondary', 'Secondary Color')], ['accent', t('c_accent', 'Accent Color')], ['background', t('c_bg', 'Page Background')], ['surface', t('c_surface', 'Surface / Card Background')], ['text', t('c_text', 'Primary Text')]].forEach(([k, lbl]) => {
            host.appendChild(makeColorField(lbl, gs.colors[k] || '', (v) => { gs.colors[k] = v; scheduleGs(); }));
        });

        const h2 = document.createElement('div'); h2.className = 'vb-panel-heading'; h2.textContent = t('global_typo', 'Typography (Google Fonts)'); host.appendChild(h2);
        const fontOpts = Object.fromEntries(catalog.googleFonts.map((f) => [f, f]));
        host.appendChild(makeSelectField(t('heading_font', 'Heading Font'), gs.typography.heading_font || 'Inter', fontOpts, (v) => { gs.typography.heading_font = v; scheduleGs(); }));
        host.appendChild(makeSelectField(t('body_font', 'Body Font'), gs.typography.body_font || 'Inter', fontOpts, (v) => { gs.typography.body_font = v; scheduleGs(); }));
        host.appendChild(makeNumberField(t('base_size', 'Base Font Size (px)'), gs.typography.base_size || '16', 12, 24, (v) => { gs.typography.base_size = v; scheduleGs(); }));

        const h3 = document.createElement('div'); h3.className = 'vb-panel-heading'; h3.textContent = t('global_layout', 'Layout & Buttons'); host.appendChild(h3);
        host.appendChild(makeNumberField(t('global_container', 'Container Width (px)'), gs.layout.container_width || '1200', 800, 1800, (v) => { gs.layout.container_width = v; scheduleGs(); }));
        host.appendChild(makeNumberField(t('global_card_radius', 'Card Radius (px)'), gs.layout.border_radius || '12', 0, 50, (v) => { gs.layout.border_radius = v; scheduleGs(); }));
        host.appendChild(makeNumberField(t('global_btn_radius', 'Button Radius (px)'), gs.layout.button_radius || '8', 0, 999, (v) => { gs.layout.button_radius = v; scheduleGs(); }));
        host.appendChild(makeTextareaField(t('global_custom_css', 'Global Custom CSS'), gs.custom_css || '', (v) => { gs.custom_css = v; scheduleGs(); }));
    }

    function renderNavigator() {
        const tree = document.getElementById('vbNavigatorTree');
        tree.innerHTML = '';
        (state.payload.sections || []).forEach((sec, si) => {
            const box = document.createElement('div');
            box.className = 'vb-tree-sec';
            const secRow = document.createElement('div');
            secRow.className = 'vb-tree-item' + (selected?.id === sec.id ? ' is-selected' : '');
            secRow.innerHTML = `<span><i class="fa fa-columns"></i> ${escHtml(t('section', 'Section'))} ${si + 1} (${escHtml(sec.layout)})</span>`;
            secRow.addEventListener('click', () => {
                postToIframe('vb:select-from-studio', { id: sec.id, elType: 'section' });
                openInspector(sec.id, 'section');
            });
            box.appendChild(secRow);

            const colsWrap = document.createElement('div');
            colsWrap.className = 'vb-tree-cols';
            (sec.columns || []).forEach((col, ci) => {
                const colRow = document.createElement('div');
                colRow.className = 'vb-tree-item' + (selected?.id === col.id ? ' is-selected' : '');
                colRow.innerHTML = `<span><i class="fa fa-square"></i> ${escHtml(t('column', 'Column'))} ${ci + 1}</span>`;
                colRow.addEventListener('click', () => {
                    postToIframe('vb:select-from-studio', { id: col.id, elType: 'column' });
                    openInspector(col.id, 'column');
                });
                colsWrap.appendChild(colRow);

                const wWrap = document.createElement('div');
                wWrap.className = 'vb-tree-widgets';
                (col.widgets || []).forEach((w) => {
                    const wRow = document.createElement('div');
                    wRow.className = 'vb-tree-item' + (selected?.id === w.id ? ' is-selected' : '');
                    const label = catalog.widgets[w.type]?.name || w.type;
                    wRow.innerHTML = `<span><i class="fa fa-cube"></i> ${label}</span>`;
                    wRow.addEventListener('click', () => {
                        postToIframe('vb:select-from-studio', { id: w.id, elType: 'widget' });
                        openInspector(w.id, 'widget');
                    });
                    wWrap.appendChild(wRow);
                });
                colsWrap.appendChild(wWrap);
            });
            box.appendChild(colsWrap);
            tree.appendChild(box);
        });
    }

    async function handleNodeAction(action, id, elType) {
        if (action === 'add-section') {
            await addSection('cols-1');
            return;
        }
        const found = findNode(id);
        if (!found) return;

        if (found.kind === 'section') {
            const arr = state.payload.sections;
            if (action === 'up' && found.si > 0) [arr[found.si - 1], arr[found.si]] = [arr[found.si], arr[found.si - 1]];
            else if (action === 'down' && found.si < arr.length - 1) [arr[found.si + 1], arr[found.si]] = [arr[found.si], arr[found.si + 1]];
            else if (action === 'dup') {
                const clone = deepClone(found.node);
                clone.id = uid('sec');
                (clone.columns || []).forEach((c) => { c.id = uid('col'); (c.widgets || []).forEach((w) => { w.id = uid('w'); }); });
                arr.splice(found.si + 1, 0, clone);
            } else if (action === 'del') {
                arr.splice(found.si, 1);
                selected = null;
                document.getElementById('vbInspectorActive').style.display = 'none';
                document.getElementById('vbInspectorEmpty').style.display = 'block';
            }
        } else if (found.kind === 'widget') {
            const arr = found.col.widgets;
            if (action === 'up' && found.wi > 0) [arr[found.wi - 1], arr[found.wi]] = [arr[found.wi], arr[found.wi - 1]];
            else if (action === 'down' && found.wi < arr.length - 1) [arr[found.wi + 1], arr[found.wi]] = [arr[found.wi], arr[found.wi + 1]];
            else if (action === 'dup') {
                const clone = deepClone(found.node);
                clone.id = uid('w');
                arr.splice(found.wi + 1, 0, clone);
            } else if (action === 'del') {
                arr.splice(found.wi, 1);
                selected = null;
                document.getElementById('vbInspectorActive').style.display = 'none';
                document.getElementById('vbInspectorEmpty').style.display = 'block';
            }
        }
        pushHistory();
        await refreshCanvasOnServer(selected?.id, selected?.elType);
    }

    async function saveLayout(mode) {
        try {
            const isGlobalOnly = state.targetType === 'global_styles';
            const res = await apiPost('save', {
                type: state.targetType,
                code: state.targetCode,
                locale: state.locale || '*',
                mode,
                status: isGlobalOnly ? true : document.getElementById('vbLiveStatus').checked,
                payload: state.payload,
                custom_css: state.custom_css || '',
                global_styles: state.global_styles,
                global_styles_active: !!state.global_styles_active,
            });
            if (res.revisions) state.revisions = res.revisions;
            if (mode === 'publish' && !isGlobalOnly) {
                document.getElementById('vbLiveStatus').checked = !!res.status;
            }
            toast(mode === 'publish' ? t('toast_published', 'Published successfully!') : t('toast_draft_saved', 'Draft saved!'));
        } catch (err) {
            toast(err.message, true);
        }
    }

    // Media modal
    async function openMediaModal(cb) {
        mediaCallback = cb;
        const searchEl = document.getElementById('vbMediaSearch');
        if (searchEl) searchEl.value = '';
        document.getElementById('vbMediaModal').classList.add('is-open');
        await loadMedia('', true);
    }

    async function loadMedia(search, fresh, highlightPath) {
        const grid = document.getElementById('vbMediaGrid');
        grid.innerHTML = escHtml(t('media_loading', 'Loading media...'));
        const qs = new URLSearchParams({
            search: search || '',
            ui_lang: boot.uiLocale || 'en',
        });
        if (fresh) qs.set('fresh', '1');
        const res = await fetch(boot.apiBase + '/media?' + qs.toString(), {
            headers: { 'Accept': 'application/json' },
        });
        const data = await res.json();
        grid.innerHTML = '';
        const files = data.files || [];
        files.forEach((f) => {
            const tile = document.createElement('div');
            tile.className = 'vb-media-tile' + (highlightPath && f.path === highlightPath ? ' is-highlight' : '');
            tile.innerHTML = `<img src="${escHtml(f.url)}" alt="${escHtml(f.name)}" loading="lazy"><span>${escHtml(f.name)}</span>`;
            tile.addEventListener('click', () => {
                if (mediaCallback) mediaCallback(f.url);
                document.getElementById('vbMediaModal').classList.remove('is-open');
            });
            grid.appendChild(tile);
        });
        if (!files.length) {
            grid.innerHTML = `<p style="color:var(--s-muted)">${escHtml(t('media_empty', 'No images found. Use "Upload Image" above.'))}</p>`;
        }
    }

    // Events wiring
    document.querySelectorAll('.vb-stab').forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.tab)));
    document.querySelectorAll('#vbInspectorSubtabs button').forEach((b) => {
        b.addEventListener('click', () => {
            activeSubtab = b.dataset.subtab;
            document.querySelectorAll('#vbInspectorSubtabs button').forEach((x) => x.classList.toggle('is-active', x === b));
            if (selected) {
                const found = findNode(selected.id);
                if (found) renderInspectorFields(found);
            }
        });
    });

    document.getElementById('vbWidgetSearch').addEventListener('input', (e) => renderWidgetsList(e.target.value));
    document.getElementById('vbNavAddSection').addEventListener('click', () => addSection('cols-1'));
    document.getElementById('vbInspDup').addEventListener('click', () => selected && handleNodeAction('dup', selected.id, selected.elType));
    document.getElementById('vbInspDel').addEventListener('click', () => selected && handleNodeAction('del', selected.id, selected.elType));
    document.getElementById('vbSaveDraftBtn').addEventListener('click', () => saveLayout('draft'));
    document.getElementById('vbPublishBtn').addEventListener('click', () => saveLayout('publish'));

    function navigateStudio(type, code, locale, uiLang) {
        const url = new URL(boot.studioBase, window.location.origin);
        url.searchParams.set('type', type || state.targetType);
        url.searchParams.set('code', code || state.targetCode);
        url.searchParams.set('locale', locale !== undefined ? locale : (state.locale || '*'));
        url.searchParams.set('ui_lang', uiLang || boot.uiLocale || 'en');
        window.location.href = url.toString();
    }

    document.getElementById('vbLiveStatus').addEventListener('change', async (e) => {
        try {
            await apiPost('toggle', {
                type: state.targetType,
                code: state.targetCode,
                locale: state.locale || '*',
                status: e.target.checked,
            });
            toast(e.target.checked
                ? t('toast_override_on', 'Override enabled on live storefront')
                : t('toast_override_off', 'Override disabled (original theme restored)'));
        } catch (err) {
            toast(err.message, true);
        }
    });

    document.getElementById('vbTargetSelect').addEventListener('change', (e) => {
        const [type, code] = e.target.value.split(':');
        navigateStudio(type, code);
    });

    document.getElementById('vbLocaleSelect')?.addEventListener('change', (e) => {
        navigateStudio(state.targetType, state.targetCode, e.target.value);
    });

    document.getElementById('vbUiLangSelect')?.addEventListener('change', (e) => {
        navigateStudio(state.targetType, state.targetCode, state.locale || '*', e.target.value);
    });

    document.querySelectorAll('#vbViewportGroup button').forEach((b) => {
        b.addEventListener('click', () => {
            document.querySelectorAll('#vbViewportGroup button').forEach((x) => x.classList.remove('is-active'));
            b.classList.add('is-active');
            frameWrap.className = 'vb-device-frame is-' + b.dataset.device;
        });
    });

    document.getElementById('vbUndoBtn').addEventListener('click', async () => {
        if (historyIdx > 0) {
            historyIdx--;
            state.payload = JSON.parse(history[historyIdx]);
            await refreshCanvasOnServer();
        }
    });
    document.getElementById('vbRedoBtn').addEventListener('click', async () => {
        if (historyIdx < history.length - 1) {
            historyIdx++;
            state.payload = JSON.parse(history[historyIdx]);
            await refreshCanvasOnServer();
        }
    });

    function defaultTemplateFilter() {
        if (state.targetType === 'header') return 'header';
        if (state.targetType === 'footer') return 'footer';
        if (state.targetCode === 'home') return 'home';
        if (state.targetCode.includes('menu')) return 'menu';
        if (state.targetCode.includes('reservation')) return 'reservation';
        if (state.targetCode === 'cart' || state.targetCode === 'locations') return 'cart_locations';
        if (state.targetCode === 'contact' || state.targetType === 'custom_page') return 'contact_landing';
        return 'all';
    }

    function clonePayloadWithFreshIds(payload) {
        const copy = deepClone(payload);
        (copy.sections || []).forEach((sec) => {
            sec.id = uid('sec');
            (sec.columns || []).forEach((col) => {
                col.id = uid('col');
                (col.widgets || []).forEach((w) => {
                    w.id = uid('w');
                });
            });
        });
        return copy;
    }

    let currentTplCat = 'all';

    function renderTemplatesModal(activeCat, searchTerm) {
        currentTplCat = activeCat || 'all';
        const bar = document.getElementById('vbTemplatesFilterBar');
        const grid = document.getElementById('vbTemplatesGrid');
        const searchEl = document.getElementById('vbTemplatesSearch');
        const countEl = document.getElementById('vbTemplatesCount');
        const query = (searchTerm !== undefined ? searchTerm : (searchEl ? searchEl.value : '')).trim().toLowerCase();

        const allTpls = boot.templates || [];
        const catCounts = { all: allTpls.length };
        allTpls.forEach((tpl) => {
            catCounts[tpl.category] = (catCounts[tpl.category] || 0) + 1;
        });

        bar.innerHTML = '';
        (boot.templateCategories || []).forEach((cat) => {
            const p = document.createElement('button');
            p.type = 'button';
            p.className = 'vb-tpl-pill' + (currentTplCat === cat.id ? ' is-active' : '');
            const cnt = catCounts[cat.id] || 0;
            p.textContent = `${cat.label} (${cnt})`;
            p.addEventListener('click', () => renderTemplatesModal(cat.id));
            bar.appendChild(p);
        });

        const list = allTpls.filter((tpl) => {
            const matchesCat = currentTplCat === 'all' || tpl.category === currentTplCat;
            if (!matchesCat) return false;
            if (!query) return true;
            const hay = `${tpl.name || ''} ${tpl.badge || ''} ${tpl.description || ''} ${tpl.id || ''}`.toLowerCase();
            return hay.includes(query);
        });

        if (countEl) {
            countEl.textContent = `${list.length} / ${allTpls.length}`;
        }

        grid.innerHTML = '';
        if (!list.length) {
            grid.innerHTML = `<div class="vb-tpl-empty">${escHtml(t('tpl_no_results', 'No templates match your search.'))}</div>`;
            return;
        }

        let activeTplId = '';
        try {
            activeTplId = localStorage.getItem(`vb_tpl:${state.targetType}:${state.targetCode}`) || '';
        } catch (_) {}

        list.forEach((tpl) => {
            const secCount = (tpl.payload && Array.isArray(tpl.payload.sections)) ? tpl.payload.sections.length : 0;
            const isActive = tpl.id === activeTplId;
            const card = document.createElement('div');
            card.className = 'vb-tpl-card' + (isActive ? ' is-active' : '');
            card.innerHTML = `
                <div class="vb-tpl-head">
                    <h4>${escHtml(tpl.name)}</h4>
                    <span class="vb-tpl-badge">${escHtml(tpl.badge || tpl.category)}</span>
                </div>
                <div class="vb-tpl-meta"><i class="fa fa-layer-group"></i><span>${secCount} ${escHtml(t('tpl_sections_label', 'sections'))}</span></div>
                <p title="${escHtml(tpl.description)}">${escHtml(tpl.description)}</p>
                <div class="vb-tpl-btns">
                    <button type="button" class="vb-btn-primary" data-tpl-id="${escHtml(tpl.id)}" data-mode="replace">${escHtml(t('tpl_use', 'Use Template'))}</button>
                    <button type="button" class="vb-btn-secondary" data-tpl-id="${escHtml(tpl.id)}" data-mode="append" title="${escHtml(t('tpl_append_title', 'Append these sections to the bottom of the page'))}">${escHtml(t('tpl_append', '+ Append'))}</button>
                </div>`;
            grid.appendChild(card);
        });
    }

    const vbTplGrid = document.getElementById('vbTemplatesGrid');
    if (vbTplGrid) {
        vbTplGrid.addEventListener('click', async (e) => {
            const btn = e.target.closest('button[data-mode][data-tpl-id]');
            if (!btn) return;
            const tplId = btn.getAttribute('data-tpl-id');
            const mode = btn.getAttribute('data-mode');
            const tpl = (boot.templates || []).find((item) => item.id === tplId);
            if (!tpl || !tpl.payload) return;

            try {
                localStorage.setItem(`vb_tpl:${state.targetType}:${state.targetCode}`, tplId);
            } catch (_) {}
            document.getElementById('vbTemplatesModal').classList.remove('is-open');
            try {
                const cloned = clonePayloadWithFreshIds(tpl.payload);
                if (mode === 'append') {
                    state.payload.sections = (state.payload.sections || []).concat(cloned.sections || []);
                    pushHistory();
                    await refreshCanvasOnServer();
                    toast(t('toast_tpl_appended', 'Sections appended to page!'));
                } else {
                    state.payload = cloned;
                    pushHistory();
                    await refreshCanvasOnServer();
                    toast(t('toast_tpl_applied', 'Template applied to draft!'));
                }
            } catch (err) {
                toast(err.message || t('api_error', 'API error'), true);
            }
        });
    }

    const vbTplSearch = document.getElementById('vbTemplatesSearch');
    if (vbTplSearch) {
        vbTplSearch.addEventListener('input', () => renderTemplatesModal(currentTplCat, vbTplSearch.value));
    }

    document.getElementById('vbTemplatesBtn').addEventListener('click', () => {
        if (vbTplSearch) vbTplSearch.value = '';
        renderTemplatesModal(defaultTemplateFilter(), '');
        document.getElementById('vbTemplatesModal').classList.add('is-open');
    });

    document.getElementById('vbRevisionsBtn').addEventListener('click', () => {
        const host = document.getElementById('vbRevisionsList');
        host.innerHTML = '';
        (state.revisions || []).forEach((rev) => {
            const row = document.createElement('div');
            row.className = 'vb-rev-row';
            row.innerHTML = `<div><strong>${escHtml(rev.note || t('rev_default_note', 'Revision'))}</strong><div style="font-size:11px;color:var(--s-muted)">${escHtml(rev.created_at || '')}</div></div><button type="button" class="vb-tool-btn">${escHtml(t('rev_restore', 'Restore'))}</button>`;
            row.querySelector('button').addEventListener('click', async () => {
                const res = await apiPost('restore-revision', { revision_id: rev.revision_id });
                state.payload = res.payload;
                state.custom_css = res.custom_css || '';
                pushHistory();
                document.getElementById('vbRevisionsModal').classList.remove('is-open');
                await refreshCanvasOnServer();
                toast(t('toast_rev_restored', 'Revision restored to draft!'));
            });
            host.appendChild(row);
        });
        if (!(state.revisions || []).length) host.innerHTML = `<p style="color:var(--s-muted)">${escHtml(t('rev_empty', 'No revisions saved yet. Click "Publish" to create your first snapshot.'))}</p>`;
        document.getElementById('vbRevisionsModal').classList.add('is-open');
    });

    document.getElementById('vbJsonBtn').addEventListener('click', () => {
        document.getElementById('vbJsonTextarea').value = JSON.stringify(state.payload, null, 2);
        document.getElementById('vbJsonModal').classList.add('is-open');
    });
    document.getElementById('vbCopyJsonBtn').addEventListener('click', () => {
        navigator.clipboard?.writeText(document.getElementById('vbJsonTextarea').value);
        toast(t('toast_json_copied', 'JSON copied!'));
    });
    document.getElementById('vbImportJsonBtn').addEventListener('click', async () => {
        try {
            const parsed = JSON.parse(document.getElementById('vbJsonTextarea').value);
            if (!parsed || !Array.isArray(parsed.sections)) throw new Error(t('err_invalid_json', 'Invalid JSON: missing "sections" array.'));
            state.payload = parsed;
            pushHistory();
            document.getElementById('vbJsonModal').classList.remove('is-open');
            await refreshCanvasOnServer();
            toast(t('toast_json_imported', 'JSON imported!'));
        } catch (err) {
            toast(err.message, true);
        }
    });

    document.getElementById('vbMediaSearch').addEventListener('input', (e) => loadMedia(e.target.value));
    document.getElementById('vbMediaFile').addEventListener('change', async (e) => {
        const inputEl = e.target;
        const file = inputEl.files?.[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('file', file);
        try {
            const res = await fetch(boot.apiBase + '/media/upload?ui_lang=' + encodeURIComponent(boot.uiLocale || 'en'), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: fd,
            });
            const data = await res.json();
            if (res.ok && data.ok) {
                toast(t('toast_img_uploaded', 'Image uploaded!'));
                const searchEl = document.getElementById('vbMediaSearch');
                if (searchEl) searchEl.value = '';
                await loadMedia('', true, data.path);
            } else {
                toast(data.error || t('err_upload', 'Upload failed'), true);
            }
        } catch (err) {
            toast(err.message || t('err_upload', 'Upload failed'), true);
        } finally {
            inputEl.value = '';
        }
    });

    document.querySelectorAll('[data-close-modal]').forEach((b) => {
        b.addEventListener('click', () => document.getElementById(b.dataset.closeModal).classList.remove('is-open'));
    });

    // Listen to messages from preview iframe
    window.addEventListener('message', async function (e) {
        if (e.origin !== window.location.origin) return;
        const msg = e.data || {};
        if (msg.source !== 'vb-iframe') return;

        if (msg.type === 'vb:select') {
            openInspector(msg.id, msg.elType);
        } else if (msg.type === 'vb:action') {
            await handleNodeAction(msg.action, msg.id, msg.elType);
        } else if (msg.type === 'vb:inline-edit') {
            const found = findNode(msg.id);
            if (found && found.kind === 'widget') {
                found.node.content[msg.field] = msg.value;
                pushHistory();
                if (selected?.id === msg.id) renderInspectorFields(found);
            }
        } else if (msg.type === 'vb:drop-new-widget') {
            const col = findColumn(msg.columnId);
            if (!col) return;
            const newW = makeWidget(msg.widgetType);
            col.widgets = col.widgets || [];
            if (msg.targetWidgetId) {
                const idx = col.widgets.findIndex((w) => w.id === msg.targetWidgetId);
                const insertIdx = idx >= 0 ? (msg.position === 'after' ? idx + 1 : idx) : col.widgets.length;
                col.widgets.splice(insertIdx, 0, newW);
            } else {
                col.widgets.push(newW);
            }
            pushHistory();
            await refreshCanvasOnServer(newW.id, 'widget');
            openInspector(newW.id, 'widget');
        } else if (msg.type === 'vb:move-widget') {
            const src = findNode(msg.widgetId);
            const destCol = findColumn(msg.columnId);
            if (!src || src.kind !== 'widget' || !destCol) return;
            const [moved] = src.col.widgets.splice(src.wi, 1);
            destCol.widgets = destCol.widgets || [];
            if (msg.targetWidgetId) {
                const idx = destCol.widgets.findIndex((w) => w.id === msg.targetWidgetId);
                const insertIdx = idx >= 0 ? (msg.position === 'after' ? idx + 1 : idx) : destCol.widgets.length;
                destCol.widgets.splice(insertIdx, 0, moved);
            } else {
                destCol.widgets.push(moved);
            }
            pushHistory();
            await refreshCanvasOnServer(moved.id, 'widget');
            openInspector(moved.id, 'widget');
        }
    });

    // Keyboard shortcuts Ctrl+Z / Ctrl+Y / Ctrl+S
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
            e.preventDefault();
            saveLayout('draft');
        }
    });

    // Initialize UI
    renderElementsPanel();
    renderNavigator();
    renderGlobalStylesForm();
    if (state.targetType === 'global_styles') {
        switchTab('global');
    }
})();
