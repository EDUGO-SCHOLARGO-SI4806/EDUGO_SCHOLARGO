<style>
    .pill-nav { position:relative; display:inline-flex; align-items:center; gap:2px; padding:4px; border-radius:999px; isolation:isolate; }
    .pill-nav .pill-link { position:relative; z-index:1; display:inline-flex; align-items:center; justify-content:center; white-space:nowrap; padding:8px 14px; border-radius:999px; font-size:14px; font-weight:600; color:#475569; text-decoration:none; }
    .pill-nav .pill-link[aria-current] { color:#047857; }
    .pill-nav .pill-link:focus-visible { outline:2px solid #059669; outline-offset:2px; }
    .pill-nav .pill-indicator { position:absolute; left:0; top:0; height:0; width:0; border-radius:999px; background:#d1fae5; pointer-events:none; z-index:0; transition:transform .25s ease,width .25s ease,height .25s ease,opacity .15s ease; }
    @media(prefers-reduced-motion:reduce) { .pill-nav .pill-indicator { transition:none; } }
</style>
<script>
    document.querySelectorAll('.pill-nav').forEach(nav => {
        const links = Array.from(nav.querySelectorAll('.pill-link'));
        const indicator = document.createElement('span');
        indicator.className = 'pill-indicator';
        indicator.setAttribute('aria-hidden', 'true');
        nav.prepend(indicator);
        const current = nav.querySelector('[aria-current]');
        // Animasi hanya saat disorot; saat halaman dibuka penanda langsung di tempatnya.
        function move(link, animate = false) {
            indicator.style.transition = animate ? '' : 'none';
            if (!link) { indicator.style.opacity = '0'; return; }
            indicator.style.opacity = '1';
            indicator.style.width = link.offsetWidth + 'px';
            indicator.style.height = link.offsetHeight + 'px';
            indicator.style.transform = `translate(${link.offsetLeft}px, ${link.offsetTop}px)`;
        }
        links.forEach(link => {
            link.addEventListener('pointerenter', () => move(link, true));
            link.addEventListener('focus', () => move(link, true));
        });
        nav.addEventListener('pointerleave', () => move(current, true));
        nav.addEventListener('focusout', event => { if (!nav.contains(event.relatedTarget)) move(current, true); });
        // Lebar menu bisa berubah setelah font selesai dimuat, jadi posisinya dihitung ulang.
        new ResizeObserver(() => move(current)).observe(nav);
        document.fonts?.ready.then(() => move(current));
        move(current);
        // Di layar sempit menu bisa digeser; pastikan menu yang aktif tetap terlihat.
        const scroller = nav.closest('.student-header-links');
        if (scroller && current) scroller.scrollLeft = current.offsetLeft - (scroller.clientWidth - current.offsetWidth) / 2;
    });
</script>
