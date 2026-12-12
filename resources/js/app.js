import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    const currencies = window.__CMS_CURRENCIES__ || [{ code: 'USD', symbol: '$', exchange_rate: 1 }];
    const defaultCurr = currencies.find((c) => c.is_default) || currencies[0];
    let savedCode = null;
    try {
        savedCode = localStorage.getItem('mt_currency');
    } catch (_) {}

    const active = currencies.find((c) => c.code === savedCode) || defaultCurr;

    Alpine.store('currency', {
        list: currencies,
        code: active.code,
        symbol: active.symbol,
        rate: parseFloat(active.exchange_rate) || 1,
        set(code) {
            const found = this.list.find((c) => c.code === code);
            if (!found) return;
            this.code = found.code;
            this.symbol = found.symbol;
            this.rate = parseFloat(found.exchange_rate) || 1;
            try {
                localStorage.setItem('mt_currency', found.code);
            } catch (_) {}
        },
        format(usdAmount) {
            const amount = Math.round((parseFloat(usdAmount) || 0) * this.rate);
            return `${this.symbol}${amount.toLocaleString()}`;
        },
    });

    Alpine.directive('reveal', (el, { expression }) => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            return;
        }

        const delayMs = parseInt(expression, 10);
        if (!Number.isNaN(delayMs) && delayMs > 0) {
            el.style.transitionDelay = `${delayMs}ms`;
        }

        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.96) {
            el.classList.add('mt-reveal-visible');
            return;
        }

        el.classList.add('mt-reveal-ready');
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        el.classList.add('mt-reveal-visible');
                        observer.unobserve(el);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' },
        );

        observer.observe(el);
    });
});

Alpine.start();

/**
 * Lazy-load Leaflet.js only when the Tour Route Map enters the viewport,
 * then animate a custom 4x4 SVG vehicle smoothly along the route stops.
 */
window.initLazyTourRouteMap = function (containerId, points, labels = {}) {
    const wrapper = document.getElementById(containerId);
    if (!wrapper || !Array.isArray(points) || points.length === 0) return;

    let initialized = false;

    const loadLeafletAssets = () => {
        if (window.L) return Promise.resolve();

        return new Promise((resolve, reject) => {
            if (!document.getElementById('leaflet-local-css')) {
                const link = document.createElement('link');
                link.id = 'leaflet-local-css';
                link.rel = 'stylesheet';
                link.href = '/vendor/leaflet/leaflet.css';
                document.head.appendChild(link);
            }

            if (document.getElementById('leaflet-local-js')) {
                const existing = document.getElementById('leaflet-local-js');
                existing.addEventListener('load', resolve);
                return;
            }

            const script = document.createElement('script');
            script.id = 'leaflet-local-js';
            script.src = '/vendor/leaflet/leaflet.js';
            script.async = true;
            script.onload = resolve;
            script.onerror = reject;
            document.body.appendChild(script);
        });
    };

    const mountMap = async () => {
        if (initialized) return;
        initialized = true;

        try {
            await loadLeafletAssets();
        } catch (err) {
            return;
        }

        const mapCanvas = wrapper.querySelector('[data-map-canvas]');
        const toggleBtn = wrapper.querySelector('[data-map-toggle]');
        const toggleLabelEl = wrapper.querySelector('[data-map-toggle-label]');
        const pauseIcon = wrapper.querySelector('[data-icon-pause]');
        const playIcon = wrapper.querySelector('[data-icon-play]');
        const statusEl = wrapper.querySelector('[data-map-status]');
        if (!mapCanvas || !window.L) return;

        const startLabel = labels.start || 'START';
        const endLabel = labels.end || 'END';
        const pauseLabel = labels.pause || 'Pause';
        const playLabel = labels.play || 'Play';

        const L = window.L;
        const latLngs = points.map((p) => [parseFloat(p.latitude), parseFloat(p.longitude)]);
        const map = L.map(mapCanvas, { scrollWheelZoom: false });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap',
        }).addTo(map);

        const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--theme-primary').trim() || '#B45309';

        // Dashed route polyline
        L.polyline(latLngs, {
            color: primaryColor,
            weight: 4,
            opacity: 0.85,
            dashArray: '8, 8',
        }).addTo(map);

        const flagSvg = '<svg viewBox="0 0 16 16" width="11" height="11" fill="currentColor" aria-hidden="true"><path d="M3 1v14h1.5V9.5h7l-1.3-3.25L11.5 3H4.5V1H3z"/></svg>';

        // Distinct START, END, and numbered intermediate stop markers
        points.forEach((pt, idx) => {
            const isStart = idx === 0;
            const isEnd = idx === points.length - 1 && points.length > 1;
            let icon;

            if (isStart) {
                icon = L.divIcon({
                    className: '',
                    html: `<div style="transform: translate(-50%, -50%);"><div class="mt-pin-endpoint mt-pin-start">${startLabel}</div></div>`,
                    iconSize: [0, 0],
                    iconAnchor: [0, 0],
                    popupAnchor: [0, -16],
                });
            } else if (isEnd) {
                icon = L.divIcon({
                    className: '',
                    html: `<div style="transform: translate(-50%, -50%);"><div class="mt-pin-endpoint mt-pin-end">${flagSvg}<span>${endLabel}</span></div></div>`,
                    iconSize: [0, 0],
                    iconAnchor: [0, 0],
                    popupAnchor: [0, -16],
                });
            } else {
                icon = L.divIcon({
                    className: '',
                    html: `<div class="mt-pin-badge">${idx + 1}</div>`,
                    iconSize: [26, 26],
                    iconAnchor: [13, 13],
                    popupAnchor: [0, -14],
                });
            }

            const marker = L.marker([pt.latitude, pt.longitude], {
                icon,
                zIndexOffset: isStart || isEnd ? 500 : 100,
            }).addTo(map);

            marker.bindPopup(
                `<div class="text-sm"><strong class="block font-semibold">${idx + 1}. ${pt.stop_name}</strong>${pt.description ? `<span class="text-slate-600">${pt.description}</span>` : ''}</div>`
            );
        });

        const bounds = L.latLngBounds(latLngs);
        const fitRouteBounds = () => {
            map.invalidateSize({ pan: false });
            map.fitBounds(bounds, { padding: [35, 35], maxZoom: 8 });
        };

        fitRouteBounds();
        setTimeout(fitRouteBounds, 220);

        let resizeTimer = null;
        const scheduleRefit = () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(fitRouteBounds, 120);
        };
        window.addEventListener('resize', scheduleRefit);
        window.addEventListener('orientationchange', scheduleRefit);

        // Custom SVG 4x4 Tour Vehicle Marker
        const vehicleSvg = `
            <div class="mt-vehicle-marker" style="width:38px;height:38px;display:flex;align-items:center;justify-content:center;">
                <svg viewBox="0 0 64 40" width="38" height="24" xmlns="http://www.w3.org/2000/svg">
                    <rect x="6" y="12" width="44" height="17" rx="4" fill="#0F172A" stroke="#ffffff" stroke-width="2"/>
                    <path d="M16 12 L22 4 H42 L48 12 Z" fill="${primaryColor}" stroke="#ffffff" stroke-width="2"/>
                    <rect x="23" y="6" width="8" height="5" rx="1" fill="#E2E8F0"/>
                    <rect x="33" y="6" width="8" height="5" rx="1" fill="#E2E8F0"/>
                    <rect x="3" y="15" width="4" height="10" rx="1" fill="#64748B"/>
                    <circle cx="17" cy="30" r="5.5" fill="#1E293B" stroke="#ffffff" stroke-width="2"/>
                    <circle cx="43" cy="30" r="5.5" fill="#1E293B" stroke="#ffffff" stroke-width="2"/>
                </svg>
            </div>`;

        const vehicleIcon = L.divIcon({
            className: '',
            html: vehicleSvg,
            iconSize: [38, 38],
            iconAnchor: [19, 24],
        });

        const vehicleMarker = L.marker(latLngs[0], { icon: vehicleIcon, zIndexOffset: 900 }).addTo(map);

        let animFrameId = null;
        let isPlaying = false;
        let cycleStart = 0;
        let elapsedOffset = 0;

        const totalSegments = Math.max(latLngs.length - 1, 0);
        const segmentDuration = 1600;
        const pauseDuration = 800;
        const totalDuration = totalSegments * segmentDuration;
        const cycleDuration = totalDuration + pauseDuration;

        const syncToggleUi = () => {
            if (toggleLabelEl) {
                toggleLabelEl.textContent = isPlaying ? pauseLabel : playLabel;
            }
            if (pauseIcon) {
                pauseIcon.classList.toggle('hidden', !isPlaying);
            }
            if (playIcon) {
                playIcon.classList.toggle('hidden', isPlaying);
            }
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-pressed', isPlaying ? 'true' : 'false');
            }
        };

        const step = (now) => {
            if (!isPlaying || totalSegments === 0) return;

            const elapsed = (now - cycleStart + elapsedOffset) % cycleDuration;

            if (elapsed >= totalDuration) {
                vehicleMarker.setLatLng(latLngs[latLngs.length - 1]);
                if (statusEl) {
                    statusEl.textContent = points[points.length - 1].stop_name;
                }
            } else {
                const progress = elapsed / totalDuration;
                const scaled = progress * totalSegments;
                const segIdx = Math.min(Math.floor(scaled), totalSegments - 1);
                const segT = scaled - segIdx;

                const start = latLngs[segIdx];
                const end = latLngs[segIdx + 1];
                const lat = start[0] + (end[0] - start[0]) * segT;
                const lng = start[1] + (end[1] - start[1]) * segT;

                vehicleMarker.setLatLng([lat, lng]);

                if (statusEl && points[segIdx]) {
                    statusEl.textContent = `${points[segIdx].stop_name} → ${points[segIdx + 1].stop_name}`;
                }
            }

            animFrameId = requestAnimationFrame(step);
        };

        const startLoop = () => {
            if (totalSegments === 0 || isPlaying) return;
            isPlaying = true;
            cycleStart = performance.now();
            syncToggleUi();
            animFrameId = requestAnimationFrame(step);
        };

        const pauseLoop = () => {
            if (!isPlaying) return;
            elapsedOffset = (performance.now() - cycleStart + elapsedOffset) % cycleDuration;
            isPlaying = false;
            if (animFrameId) {
                cancelAnimationFrame(animFrameId);
                animFrameId = null;
            }
            syncToggleUi();
        };

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                if (isPlaying) {
                    pauseLoop();
                } else {
                    startLoop();
                }
            });
        }

        // Auto-start infinite loop animation when scrolled into view
        setTimeout(startLoop, 350);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries.some((e) => e.isIntersecting)) {
                    observer.disconnect();
                    mountMap();
                }
            },
            { rootMargin: '180px' }
        );
        observer.observe(wrapper);
    } else {
        mountMap();
    }
};

/**
 * Lazy-load Leaflet.js and mount an interactive Marrakech Office map
 * with custom agency marker pin and styled popup.
 */
window.initMarrakechOfficeMap = function (containerId, lat, lng, zoom, agencyName, address) {
    const el = document.getElementById(containerId);
    if (!el) return;

    const canvas = el.querySelector('[data-office-map-canvas]') || el;
    const loader = el.querySelector('[data-office-map-loader]');

    const loadLeaflet = () => {
        if (window.L) return Promise.resolve();
        return new Promise((resolve, reject) => {
            if (!document.getElementById('leaflet-local-css')) {
                const link = document.createElement('link');
                link.id = 'leaflet-local-css';
                link.rel = 'stylesheet';
                link.href = '/vendor/leaflet/leaflet.css';
                document.head.appendChild(link);
            }
            if (document.getElementById('leaflet-local-js')) {
                const existing = document.getElementById('leaflet-local-js');
                existing.addEventListener('load', resolve);
                return;
            }
            const script = document.createElement('script');
            script.id = 'leaflet-local-js';
            script.src = '/vendor/leaflet/leaflet.js';
            script.async = true;
            script.onload = resolve;
            script.onerror = () => {
                const cdn = document.createElement('script');
                cdn.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                cdn.async = true;
                cdn.onload = resolve;
                cdn.onerror = reject;
                document.body.appendChild(cdn);
            };
            document.body.appendChild(script);
        });
    };

    const mount = async () => {
        try {
            await loadLeaflet();
            if (!window.L) return;

            const targetLat = parseFloat(lat) || 31.6295;
            const targetLng = parseFloat(lng) || -7.9811;
            const targetZoom = parseInt(zoom, 10) || 14;

            if (loader) {
                loader.style.display = 'none';
            }

            const map = L.map(canvas, { scrollWheelZoom: false }).setView([targetLat, targetLng], targetZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 18,
            }).addTo(map);

            const markerIcon = L.divIcon({
                className: 'custom-agency-pin',
                html: `<div style="background: linear-gradient(135deg, #B45309, #D97706); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(0,0,0,0.35); border: 3px solid #ffffff;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>`,
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40],
            });

            const marker = L.marker([targetLat, targetLng], { icon: markerIcon }).addTo(map);
            marker.bindPopup(`<div style="padding: 8px; font-family: sans-serif; min-width: 190px;"><strong style="color: #0F172A; font-size: 13px; display: block; margin-bottom: 4px;">${agencyName || 'Agency Head Office'}</strong><span style="font-size: 12px; color: #64748B; line-height: 1.4; display: block;">${address || 'Marrakech, Morocco'}</span></div>`).openPopup();

            setTimeout(() => {
                map.invalidateSize();
            }, 250);

            window.addEventListener('resize', () => {
                map.invalidateSize();
            });
        } catch (e) {
            console.error('Office map init error:', e);
            if (loader) {
                loader.textContent = 'Map unavailable. Please check office address details.';
            }
        }
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                observer.disconnect();
                mount();
            }
        }, { rootMargin: '200px' });
        observer.observe(el);
    } else {
        mount();
    }
};
