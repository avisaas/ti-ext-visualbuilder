(function () {
    document.addEventListener('click', function (e) {
        const navToggle = e.target.closest('.vb-nav-toggle');
        if (navToggle) {
            const nav = navToggle.closest('.vb-nav-menu');
            const panel = nav ? nav.querySelector('.vb-nav-links') : null;
            const section = navToggle.closest('.vb-section');
            if (panel) {
                const opening = !panel.classList.contains('is-open');
                panel.classList.toggle('is-open', opening);
                navToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
                if (nav) nav.classList.toggle('is-open', opening);
                if (section) section.classList.toggle('vb-nav-section-open', opening);
                const ico = navToggle.querySelector('i');
                if (ico) {
                    ico.className = opening ? 'fa fa-times' : 'fa fa-bars';
                }
            }
            return;
        }

        const btn = e.target.closest('[data-vb-copy]');
        if (!btn) return;
        const code = btn.getAttribute('data-vb-copy') || '';
        if (!code) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).then(function () {
                const label = btn.querySelector('span');
                if (label) {
                    const orig = label.textContent;
                    label.textContent = (window.__VB_RUNTIME_I18N && window.__VB_RUNTIME_I18N.copied) || 'Copied!';
                    setTimeout(function () { label.textContent = orig; }, 1600);
                }
            });
        }
    });

    const isEditorIframe = !!window.__VB_EDITOR_CTX || /[?&]vb_editor=1/.test(window.location.search);
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let threePromise = null;
    let pointer = { x: 0, y: 0 };

    function loadThree() {
        if (threePromise) return threePromise;
        threePromise = import('https://cdn.jsdelivr.net/npm/three@0.169.0/build/three.module.min.js')
            .catch(function () { return null; });
        return threePromise;
    }

    function initCanvasFallback2D(canvas, cfg) {
        const ctx = canvas.getContext('2d');
        if (!ctx) return;
        const count = Math.min(90, Math.max(25, Number(cfg.count) || 80));
        const pts = [];
        for (let i = 0; i < count; i++) {
            pts.push({
                x: Math.random(),
                y: Math.random(),
                r: 1 + Math.random() * 2.4,
                vx: (Math.random() - 0.5) * 0.00045,
                vy: -0.0002 - Math.random() * 0.0006,
                a: 0.25 + Math.random() * 0.65,
            });
        }

        function resize() {
            const rect = canvas.parentElement.getBoundingClientRect();
            canvas.width = Math.max(200, Math.floor(rect.width));
            canvas.height = Math.max(200, Math.floor(rect.height));
        }
        resize();
        window.addEventListener('resize', resize);

        let raf = 0;
        function tick(now) {
            if (!document.body.contains(canvas)) return;
            const w = canvas.width;
            const h = canvas.height;
            ctx.clearRect(0, 0, w, h);

            if (cfg.preset === 'silk_waves') {
                ctx.strokeStyle = cfg.accent || '#e6c387';
                ctx.lineWidth = 1.1;
                for (let row = 0; row < 5; row++) {
                    ctx.globalAlpha = 0.14 + row * 0.05;
                    ctx.beginPath();
                    for (let x = 0; x <= w; x += 24) {
                        const y = h * (0.45 + row * 0.08) + Math.sin(x * 0.007 + now * 0.0012 + row) * (24 + pointer.y * 28);
                        if (x === 0) ctx.moveTo(x, y);
                        else ctx.lineTo(x, y);
                    }
                    ctx.stroke();
                }
                ctx.globalAlpha = 1;
            } else {
                for (let i = 0; i < pts.length; i++) {
                    const p = pts[i];
                    if (!reducedMotion) {
                        p.x = (p.x + p.vx + 1) % 1;
                        p.y = (p.y + p.vy + 1) % 1;
                    }
                    const px = (p.x + pointer.x * 0.03 * (p.r * 0.5)) * w;
                    const py = (p.y + pointer.y * 0.03 * (p.r * 0.5)) * h;
                    ctx.globalAlpha = p.a;
                    ctx.fillStyle = cfg.accent || '#e6c387';
                    ctx.beginPath();
                    ctx.arc(px, py, p.r, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.globalAlpha = 1;
            }

            if (!reducedMotion && !document.hidden) {
                raf = requestAnimationFrame(tick);
            }
        }
        tick(0);
    }

    async function initThreeHero(heroEl) {
        if (heroEl.dataset.vbThreeBound === '1') return;
        heroEl.dataset.vbThreeBound = '1';

        const canvas = heroEl.querySelector('.vb-three-canvas');
        if (!canvas) return;

        let cfg = { preset: 'gold_embers', accent: '#e6c387', count: 140 };
        try {
            cfg = Object.assign(cfg, JSON.parse(heroEl.dataset.vbThree || '{}'));
        } catch (_) {}

        const THREE = await loadThree();
        if (!THREE) {
            initCanvasFallback2D(canvas, cfg);
            return;
        }

        let renderer;
        try {
            renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' });
        } catch (_) {
            initCanvasFallback2D(canvas, cfg);
            return;
        }

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(52, 1, 0.1, 100);
        camera.position.z = 5.5;

        const accentColor = new THREE.Color(cfg.accent || '#e6c387');
        const mainGroup = new THREE.Group();
        scene.add(mainGroup);

        let waveGeo = null;
        let basePos = null;
        if (cfg.preset === 'silk_waves') {
            waveGeo = new THREE.PlaneGeometry(14, 7, 46, 22);
            basePos = waveGeo.attributes.position.array.slice();
            const wireMat = new THREE.MeshBasicMaterial({
                color: accentColor,
                wireframe: true,
                transparent: true,
                opacity: 0.24,
            });
            const waveMesh = new THREE.Mesh(waveGeo, wireMat);
            waveMesh.rotation.x = -0.82;
            waveMesh.position.y = -0.6;
            mainGroup.add(waveMesh);
        } else {
            const count = Math.min(300, Math.max(40, Number(cfg.count) || 140));
            const geo = new THREE.BufferGeometry();
            const positions = new Float32Array(count * 3);
            for (let i = 0; i < count; i++) {
                positions[i * 3] = (Math.random() - 0.5) * 11;
                positions[i * 3 + 1] = (Math.random() - 0.5) * 6.5;
                positions[i * 3 + 2] = (Math.random() - 0.5) * 5;
            }
            geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
            const mat = new THREE.PointsMaterial({
                color: accentColor,
                size: cfg.preset === 'aurora_mesh' ? 0.14 : 0.085,
                transparent: true,
                opacity: cfg.preset === 'aurora_mesh' ? 0.65 : 0.85,
                blending: THREE.AdditiveBlending,
                depthWrite: false,
            });
            const points = new THREE.Points(geo, mat);
            mainGroup.add(points);

            if (cfg.preset === 'aurora_mesh') {
                const ringGeo = new THREE.TorusKnotGeometry(1.5, 0.36, 90, 14);
                const ringMat = new THREE.MeshBasicMaterial({
                    color: accentColor,
                    wireframe: true,
                    transparent: true,
                    opacity: 0.12,
                });
                const knot = new THREE.Mesh(ringGeo, ringMat);
                knot.position.set(1.8, 0, -1.2);
                mainGroup.add(knot);
            }
        }

        function resize() {
            const rect = heroEl.getBoundingClientRect();
            const w = Math.max(200, Math.floor(rect.width));
            const h = Math.max(200, Math.floor(rect.height));
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
            renderer.setSize(w, h, false);
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
        }
        resize();

        const ro = typeof ResizeObserver === 'function' ? new ResizeObserver(resize) : null;
        if (ro) ro.observe(heroEl);
        else window.addEventListener('resize', resize);

        let visible = true;
        if (typeof IntersectionObserver === 'function') {
            new IntersectionObserver(function (entries) {
                visible = entries[0] ? entries[0].isIntersecting : true;
            }).observe(heroEl);
        }

        function animate(now) {
            if (!document.body.contains(canvas)) {
                renderer.dispose();
                if (ro) ro.disconnect();
                return;
            }
            if (visible && !document.hidden) {
                const t = reducedMotion ? 0 : now * 0.0005;
                mainGroup.rotation.y += (pointer.x * 0.28 - mainGroup.rotation.y) * 0.04;
                mainGroup.rotation.x += (-pointer.y * 0.18 - mainGroup.rotation.x) * 0.04;
                if (waveGeo && basePos && !reducedMotion) {
                    const arr = waveGeo.attributes.position.array;
                    for (let i = 0; i < arr.length; i += 3) {
                        const bx = basePos[i];
                        const by = basePos[i + 1];
                        arr[i + 2] = Math.sin(bx * 0.75 + t * 2.2) * 0.38 + Math.cos(by * 0.9 + t * 1.6) * 0.25;
                    }
                    waveGeo.attributes.position.needsUpdate = true;
                } else if (!reducedMotion) {
                    mainGroup.rotation.z = Math.sin(t * 0.4) * 0.08;
                }
                renderer.render(scene, camera);
            }
            if (!reducedMotion) {
                requestAnimationFrame(animate);
            }
        }
        animate(0);
    }

    function initReveals(root) {
        const items = (root || document).querySelectorAll('.vb-reveal');
        if (!items.length) return;
        if (isEditorIframe || reducedMotion || typeof IntersectionObserver !== 'function') {
            items.forEach(function (el) { el.classList.add('is-inview'); });
            return;
        }
        document.body.classList.add('vb-anim-ready');
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-inview');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el) {
            if (!el.classList.contains('is-inview')) io.observe(el);
        });
    }

    function bindTilt(root) {
        if (reducedMotion) return;
        (root || document).querySelectorAll('.vb-tilt-card').forEach(function (card) {
            if (card.dataset.vbTiltBound === '1') return;
            card.dataset.vbTiltBound = '1';
            card.addEventListener('pointermove', function (e) {
                if (e.pointerType !== 'mouse') return;
                const r = card.getBoundingClientRect();
                const rx = ((e.clientY - r.top) / r.height - 0.5) * -7;
                const ry = ((e.clientX - r.left) / r.width - 0.5) * 7;
                card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
            });
            card.addEventListener('pointerleave', function () {
                card.style.transform = '';
            });
        });
    }

    let parallaxTick = 0;
    function updateParallax() {
        parallaxTick = 0;
        if (reducedMotion || isEditorIframe) return;
        const vh = window.innerHeight || 800;
        document.querySelectorAll('[data-vb-parallax]').forEach(function (el) {
            const strength = Math.min(120, Math.max(0, Number(el.getAttribute('data-vb-parallax')) || 0));
            if (!strength) return;
            const rect = el.getBoundingClientRect();
            const progress = ((rect.top + rect.height * 0.5) / vh) - 0.5;
            const offset = Math.max(-strength, Math.min(strength, -progress * strength));
            el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
        });
    }

    window.addEventListener('pointermove', function (e) {
        if (e.pointerType === 'mouse') {
            pointer.x = (e.clientX / Math.max(1, window.innerWidth)) - 0.5;
            pointer.y = (e.clientY / Math.max(1, window.innerHeight)) - 0.5;
        }
    }, { passive: true });

    window.addEventListener('scroll', function () {
        if (!parallaxTick) parallaxTick = requestAnimationFrame(updateParallax);
    }, { passive: true });

    function vbInitDynamic(root) {
        const scope = root || document;
        scope.querySelectorAll('.vb-three-hero[data-vb-three]').forEach(initThreeHero);
        initReveals(scope);
        bindTilt(scope);
        updateParallax();
    }

    window.vbInitDynamic = vbInitDynamic;

    function bootRuntime() {
        vbInitDynamic(document);
        if (typeof MutationObserver === 'function') {
            let mutDeb = null;
            const mo = new MutationObserver(function () {
                clearTimeout(mutDeb);
                mutDeb = setTimeout(function () { vbInitDynamic(document); }, 60);
            });
            document.querySelectorAll('[data-vb-canvas="1"], .vb-slot').forEach(function (target) {
                mo.observe(target, { childList: true, subtree: true });
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootRuntime);
    } else {
        bootRuntime();
    }
})();
