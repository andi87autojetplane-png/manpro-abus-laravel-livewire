{{--
    Komponen Top Loading Bar
    Simpan sebagai: resources/views/components/top-loader.blade.php
    Pakai di layout utama (langsung setelah <body> dibuka): <x-top-loader />

    Cara kerja:
    - Saat user klik link internal atau submit form, bar mulai "mengisi" (0% -> 90%)
      SELAGI browser masih memuat halaman berikutnya, jadi terasa instan/responsif.
    - Halaman baru render dengan bar dalam kondisi tersembunyi (default), sehingga
      efek visualnya mirip transisi SPA meskipun ini masih multi-page (Blade biasa).
--}}
<div id="top-loader"
    class="fixed top-0 left-0 h-[3px] bg-primary-container z-[100] w-0 opacity-0 transition-[width,opacity] duration-300 ease-out">
</div>

<script>
    (function () {
        const bar = document.getElementById('top-loader');
        let timer = null;
        let progress = 0;

        function start() {
            clearInterval(timer);
            progress = 0;
            bar.style.opacity = '1';
            bar.style.width = '0%';
            bar.offsetHeight; // paksa reflow supaya transisi mulai dari 0
            timer = setInterval(() => {
                // makin dekat 90%, makin lambat -> tidak pernah "selesai" sendiri
                progress += (90 - progress) / 10;
                bar.style.width = Math.min(progress, 90) + '%';
            }, 200);
        }

        function done() {
            clearInterval(timer);
            bar.style.width = '100%';
            setTimeout(() => {
                bar.style.opacity = '0';
                setTimeout(() => { bar.style.width = '0%'; }, 300);
            }, 200);
        }

        // Klik link internal (abaikan anchor #, target _blank, download, link eksternal,
        // atau klik dengan ctrl/cmd/shift yang membuka tab baru)
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');
            if (!link || link.hasAttribute('data-no-loader')) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;
            const rawHref = link.getAttribute('href') || '';
            if (!rawHref || rawHref.startsWith('#')) return;
            if (e.metaKey || e.ctrlKey || e.shiftKey) return;

            let url;
            try { url = new URL(link.href, window.location.href); } catch (err) { return; }
            if (url.origin !== window.location.origin) return; // link eksternal

            start();
        });

        // Submit form (mis. form login/register) juga memicu bar
        document.addEventListener('submit', function (e) {
            if (e.target.hasAttribute('data-no-loader')) return;
            start();
        });

        // Rapikan bar kalau halaman dipulihkan dari bfcache (tombol back/forward)
        window.addEventListener('pageshow', function () {
            done();
        });
    })();
</script>
