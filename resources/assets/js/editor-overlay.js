(function () {
    const canvas = () => document.querySelector('[data-vb-canvas="1"][data-vb-editable="1"]');
    let selectedId = null;
    let selectedType = null;
    let dragWidgetId = null;

    const i18n = (window.__VB_EDITOR_CTX && window.__VB_EDITOR_CTX.i18n) || {};
    const t = function (key, fallback) { return i18n[key] || fallback; };
    const toolbar = document.createElement('div');
    toolbar.className = 'vb-el-toolbar';
    toolbar.innerHTML = `
        <span class="vb-tb-label"></span>
        <button type="button" data-act="up" title="${t('move_up', 'Move up')}">↑</button>
        <button type="button" data-act="down" title="${t('move_down', 'Move down')}">↓</button>
        <button type="button" data-act="dup" title="${t('duplicate', 'Duplicate')}">⧉</button>
        <button type="button" data-act="del" class="vb-tb-del" title="${t('delete', 'Delete')}">✕</button>
    `;
    document.body.appendChild(toolbar);

    function postToParent(type, data) {
        if (window.parent && window.parent !== window) {
            window.parent.postMessage(Object.assign({ source: 'vb-iframe', type }, data || {}), window.location.origin);
        }
    }

    function positionToolbar(el) {
        if (!el || !el.isConnected) {
            toolbar.classList.remove('is-visible');
            return;
        }
        const rect = el.getBoundingClientRect();
        toolbar.style.top = Math.max(4, rect.top - 26) + 'px';
        toolbar.style.left = Math.max(4, rect.left) + 'px';
        toolbar.classList.add('is-visible');
    }

    function selectElement(id, elType) {
        document.querySelectorAll('.vb-is-selected').forEach((n) => n.classList.remove('vb-is-selected'));
        selectedId = id;
        selectedType = elType;
        const el = document.querySelector(`[data-vb-id="${CSS.escape(id)}"]`);
        if (!el) {
            toolbar.classList.remove('is-visible');
            return;
        }
        el.classList.add('vb-is-selected');
        const label = elType === 'section'
            ? t('section', 'Section')
            : (elType === 'column' ? t('column', 'Column') : (el.dataset.vbWidget || 'Widget'));
        toolbar.querySelector('.vb-tb-label').textContent = label;
        toolbar.querySelector('[data-act="up"]').style.display = elType === 'column' ? 'none' : '';
        toolbar.querySelector('[data-act="down"]').style.display = elType === 'column' ? 'none' : '';
        toolbar.querySelector('[data-act="dup"]').style.display = elType === 'column' ? 'none' : '';
        toolbar.querySelector('[data-act="del"]').style.display = elType === 'column' ? 'none' : '';
        positionToolbar(el);
        postToParent('vb:select', { id, elType });
    }

    toolbar.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-act]');
        if (!btn || !selectedId) return;
        e.preventDefault();
        e.stopPropagation();
        postToParent('vb:action', { action: btn.dataset.act, id: selectedId, elType: selectedType });
    });

    document.addEventListener('click', function (e) {
        const c = canvas();
        if (!c || !c.contains(e.target)) return;

        if (e.target.closest('[data-vb-action="add-section"]')) {
            e.preventDefault();
            postToParent('vb:action', { action: 'add-section' });
            return;
        }

        // Prevent links inside editable canvas from navigating away during editing
        if (e.target.closest('a') && !e.target.closest('[contenteditable="true"]')) {
            e.preventDefault();
        }

        const targetEl = e.target.closest('[data-vb-id]');
        if (!targetEl) return;
        e.stopPropagation();
        selectElement(targetEl.dataset.vbId, targetEl.dataset.vbType);
    }, true);

    // Double click inline editing for Heading / Text / Button
    document.addEventListener('dblclick', function (e) {
        const c = canvas();
        if (!c || !c.contains(e.target)) return;
        const widget = e.target.closest('[data-vb-type="widget"]');
        if (!widget) return;

        const wType = widget.dataset.vbWidget;
        let editable = null;
        let field = null;
        let rich = false;

        if (wType === 'heading') {
            editable = widget.querySelector('.vb-heading-text');
            field = 'text';
        } else if (wType === 'text') {
            editable = widget.querySelector('.vb-rich-text');
            field = 'html';
            rich = true;
        } else if (wType === 'button') {
            editable = widget.querySelector('.vb-btn-label');
            field = 'text';
        }

        if (!editable) return;
        e.preventDefault();
        e.stopPropagation();
        editable.setAttribute('contenteditable', 'true');
        editable.classList.add('vb-inline-active');
        editable.focus();

        const onBlur = function () {
            editable.removeAttribute('contenteditable');
            editable.classList.remove('vb-inline-active');
            editable.removeEventListener('blur', onBlur);
            const value = rich ? editable.innerHTML : editable.innerText;
            postToParent('vb:inline-edit', { id: widget.dataset.vbId, field, value });
        };
        editable.addEventListener('blur', onBlur);
    });

    // Enable drag reordering for widgets inside canvas + drops from parent sidebar
    function bindDragTargets() {
        const c = canvas();
        if (!c) return;
        c.querySelectorAll('[data-vb-type="widget"]').forEach((w) => {
            w.setAttribute('draggable', 'true');
            if (w.dataset.vbDragBound) return;
            w.dataset.vbDragBound = '1';

            w.addEventListener('dragstart', function (e) {
                dragWidgetId = w.dataset.vbId;
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/vb-move-widget', dragWidgetId);
            });
            w.addEventListener('dragend', function () {
                dragWidgetId = null;
                clearDropMarkers();
            });
            w.addEventListener('dragover', function (e) {
                if (!hasBuilderDrag(e)) return;
                e.preventDefault();
                e.stopPropagation();
                clearDropMarkers();
                const rect = w.getBoundingClientRect();
                const after = (e.clientY - rect.top) > rect.height / 2;
                w.classList.add(after ? 'vb-drop-after' : 'vb-drop-before');
            });
            w.addEventListener('drop', function (e) {
                if (!hasBuilderDrag(e)) return;
                e.preventDefault();
                e.stopPropagation();
                const rect = w.getBoundingClientRect();
                const position = (e.clientY - rect.top) > rect.height / 2 ? 'after' : 'before';
                const col = w.closest('[data-vb-type="column"]');
                const colId = col ? col.dataset.vbId : null;
                const newType = e.dataTransfer.getData('text/vb-new-widget');
                const moveId = e.dataTransfer.getData('text/vb-move-widget') || dragWidgetId;
                clearDropMarkers();

                if (newType && colId) {
                    postToParent('vb:drop-new-widget', { widgetType: newType, columnId: colId, targetWidgetId: w.dataset.vbId, position });
                } else if (moveId && moveId !== w.dataset.vbId && colId) {
                    postToParent('vb:move-widget', { widgetId: moveId, columnId: colId, targetWidgetId: w.dataset.vbId, position });
                }
            });
        });

        c.querySelectorAll('[data-vb-type="column"]').forEach((col) => {
            if (col.dataset.vbColBound) return;
            col.dataset.vbColBound = '1';
            col.addEventListener('dragover', function (e) {
                if (!hasBuilderDrag(e)) return;
                e.preventDefault();
                col.classList.add('vb-drop-active');
            });
            col.addEventListener('dragleave', function () {
                col.classList.remove('vb-drop-active');
            });
            col.addEventListener('drop', function (e) {
                if (!hasBuilderDrag(e)) return;
                e.preventDefault();
                e.stopPropagation();
                const newType = e.dataTransfer.getData('text/vb-new-widget');
                const moveId = e.dataTransfer.getData('text/vb-move-widget') || dragWidgetId;
                clearDropMarkers();
                if (newType) {
                    postToParent('vb:drop-new-widget', { widgetType: newType, columnId: col.dataset.vbId, targetWidgetId: null, position: 'end' });
                } else if (moveId) {
                    postToParent('vb:move-widget', { widgetId: moveId, columnId: col.dataset.vbId, targetWidgetId: null, position: 'end' });
                }
            });
        });
    }

    function hasBuilderDrag(e) {
        const types = Array.from(e.dataTransfer?.types || []);
        return types.includes('text/vb-new-widget') || types.includes('text/vb-move-widget') || !!dragWidgetId;
    }

    function clearDropMarkers() {
        document.querySelectorAll('.vb-drop-active,.vb-drop-before,.vb-drop-after').forEach((n) => {
            n.classList.remove('vb-drop-active', 'vb-drop-before', 'vb-drop-after');
        });
    }

    window.addEventListener('scroll', () => {
        if (selectedId) {
            positionToolbar(document.querySelector(`[data-vb-id="${CSS.escape(selectedId)}"]`));
        }
    }, true);

    window.addEventListener('message', function (e) {
        if (e.origin !== window.location.origin) return;
        const msg = e.data || {};
        if (msg.source !== 'vb-studio') return;

        if (msg.type === 'vb:apply-global-head') {
            const oldStyle = document.getElementById('vb-global-styles');
            if (oldStyle) oldStyle.remove();
            const oldFont = document.getElementById('vb-google-fonts');
            if (oldFont) oldFont.remove();
            if (msg.html) {
                document.head.insertAdjacentHTML('beforeend', msg.html);
            }
        }

        if (msg.type === 'vb:apply-css') {
            const c = canvas();
            if (!c) return;
            let scopeStyle = c.previousElementSibling;
            if (!scopeStyle || scopeStyle.tagName !== 'STYLE') {
                scopeStyle = document.createElement('style');
                scopeStyle.setAttribute('data-vb-scope', 'live');
                c.parentNode.insertBefore(scopeStyle, c);
            }
            scopeStyle.textContent = msg.css || '';
        }

        if (msg.type === 'vb:replace-canvas') {
            const c = canvas();
            if (!c) return;
            const prevStyle = c.previousElementSibling;
            if (prevStyle && prevStyle.tagName === 'STYLE' && prevStyle.hasAttribute('data-vb-scope')) {
                prevStyle.remove();
            }
            const wrapper = document.createElement('div');
            wrapper.innerHTML = msg.html;
            const parent = c.parentNode;
            while (wrapper.firstChild) {
                parent.insertBefore(wrapper.firstChild, c);
            }
            c.remove();
            bindDragTargets();
            if (msg.selectId) {
                selectElement(msg.selectId, msg.selectType || 'widget');
            } else if (selectedId) {
                const el = document.querySelector(`[data-vb-id="${CSS.escape(selectedId)}"]`);
                if (el) selectElement(selectedId, selectedType);
                else toolbar.classList.remove('is-visible');
            }
        }

        if (msg.type === 'vb:replace-node') {
            const existing = document.querySelector(`[data-vb-id="${CSS.escape(msg.id)}"]`);
            if (!existing) return;
            const tmp = document.createElement('div');
            tmp.innerHTML = msg.html;
            const newNode = tmp.firstElementChild;
            if (newNode) {
                existing.replaceWith(newNode);
                bindDragTargets();
                if (selectedId === msg.id) {
                    selectElement(msg.id, newNode.dataset.vbType);
                }
            }
        }

        if (msg.type === 'vb:select-from-studio') {
            const el = document.querySelector(`[data-vb-id="${CSS.escape(msg.id)}"]`);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                selectElement(msg.id, msg.elType);
            }
        }
    });

    bindDragTargets();
    postToParent('vb:ready', window.__VB_EDITOR_CTX || {});
})();
