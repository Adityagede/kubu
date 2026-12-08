{{--
  Pemuatan tertunda:
  1. <script type="text/muat-nanti" data-src="..."> dimuat saat interaksi pertama pengunjung (scroll, sentuh, klik, ketik, gerak mouse).
     Dipakai untuk chat widget dan reCAPTCHA. Setelah dimuat, event "muat-nanti" dikirim ke window.
  2. [data-bg] / [data-bg-hp]: gambar latar dipasang saat elemennya hampir terlihat.
  3. Data API yang sudah lama diperbarui setelah halaman selesai dimuat (/segarkan, lihat App\Support\ApiCache).
  4. Slide ke-2 dst. di slider beranda dimuat 3 detik setelah halaman selesai, sebelum slider bergeser.
--}}
<script>
(function () {
  var acara = ['scroll', 'touchstart', 'pointerdown', 'mousemove', 'keydown'], sudah = false;
  function muat() {
    if (sudah) return;
    sudah = true;
    acara.forEach(function (a) { window.removeEventListener(a, muat, { passive: true }); });
    document.querySelectorAll('script[type="text/muat-nanti"]').forEach(function (t) {
      var s = document.createElement('script');
      s.src = t.getAttribute('data-src');
      s.async = true;
      document.body.appendChild(s);
    });
    window.dispatchEvent(new Event('muat-nanti'));
  }
  acara.forEach(function (a) { window.addEventListener(a, muat, { passive: true }); });

  var latar = document.querySelectorAll('[data-bg]');
  function pasang(el) {
    var hp = el.getAttribute('data-bg-hp');
    var u = (hp && window.innerWidth <= 768) ? hp : el.getAttribute('data-bg');
    if (u) el.style.backgroundImage = 'url("' + u + '")';
  }
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (daftar) {
      daftar.forEach(function (d) {
        if (d.isIntersecting) { io.unobserve(d.target); pasang(d.target); }
      });
    }, { rootMargin: '600px' });
    latar.forEach(function (el) { io.observe(el); });
  } else {
    latar.forEach(pasang);
  }

  var basi = {!! json_encode(array_map(function ($k) { return url('/segarkan/' . $k); }, \App\Support\ApiCache::basi()), JSON_UNESCAPED_SLASHES) !!};
  window.addEventListener('load', function () {
    setTimeout(function () {
      basi.forEach(function (u) { if (window.fetch) fetch(u, { credentials: 'omit' }).catch(function () {}); });
    }, 1500);
    setTimeout(function () {
      document.querySelectorAll('#carouselExampleIndicators img[loading="lazy"]').forEach(function (i) { i.loading = 'eager'; });
    }, 3000);
  });
})();
</script>
