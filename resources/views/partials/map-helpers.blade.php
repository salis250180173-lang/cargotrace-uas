<style>
    @keyframes map-marker-pulse {
        0%   { transform: scale(1); opacity: 0.75; }
        70%  { transform: scale(2); opacity: 0; }
        100% { transform: scale(2); opacity: 0; }
    }
    .ct-map-pin {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
    }
    .ct-map-pin-pulse {
        position: absolute;
        inset: 0;
        border-radius: 9999px;
        background: rgba(220, 38, 38, 0.45);
        animation: map-marker-pulse 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
    }
</style>
<script>
    window.createCargoDivIcon = function (variant) {
        const configs = {
            origin: {
                bg: '#2563EB',
                ring: '#FFFFFF',
                pulse: false,
                svg: '<circle cx="12" cy="12" r="4" fill="#FFFFFF"/>'
            },
            transit: {
                bg: '#F97316',
                ring: '#FFFFFF',
                pulse: false,
                svg: '<path d="M5 13l2-5h10l2 5M6 13v4h2v-2h8v2h2v-4" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>'
            },
            maritime: {
                bg: '#0284C7',
                ring: '#FFFFFF',
                pulse: false,
                svg: '<path d="M4 14l8-3 8 3-2 4H6l-2-4zm5-5h6v3H9V9z" fill="#FFFFFF"/>'
            },
            destination: {
                bg: '#16A34A',
                ring: '#FFFFFF',
                pulse: false,
                svg: '<path d="M8 12.5l2.5 2.5L16 9.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>'
            },
            delayed: {
                bg: '#DC2626',
                ring: '#FFFFFF',
                pulse: true,
                svg: '<path d="M12 7v6m0 3.5h.01" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>'
            }
        };

        const c = configs[variant] || configs.origin;
        const pulseHtml = c.pulse ? '<span class="ct-map-pin-pulse"></span>' : '';
        const html = `
            <div class="ct-map-pin">
                ${pulseHtml}
                <div style="position:relative;width:22px;height:22px;border-radius:9999px;background:${c.bg};border:2px solid ${c.ring};box-shadow:0 2px 6px rgba(15,23,42,0.35);display:flex;align-items:center;justify-content:center;">
                    <svg width="13" height="13" viewBox="0 0 24 24">${c.svg}</svg>
                </div>
            </div>`;

        return L.divIcon({
            html: html,
            className: '',
            iconSize: [24, 24],
            iconAnchor: [12, 12],
            popupAnchor: [0, -12]
        });
    };
</script>

