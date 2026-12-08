{{--
  Script bersama semua halaman. Semuanya "defer": tidak menahan tampilan, tetap dijalankan BERURUTAN setelah HTML selesai dibaca.
  Script inline yang memakai $ atau moment harus dibungkus DOMContentLoaded.
  moment + new_be_script ada di semua halaman karena tombol "Book Now" di menu memakainya.
  Parameter: kalender (true = pemilih tanggal Lightpick), form_lama (true = form tanggal halaman custom), slider_kamar (true = multislider)
--}}
@php $skrip_tema = config('guestpro.theme'); @endphp
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/jquery-1.11.2.min.js') }}"></script>
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/moment.min.js') }}"></script>
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/bootstrap.js') }}"></script>
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/jquery.waypoints.min.js') }}"></script>
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/modernizr.js') }}"></script>
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/rubick.min.js') }}"></script>
@if(!empty($form_lama))
<script defer src="{{ route('gp_be_config.js') }}"></script>
@endif
@if(!empty($kalender) || !empty($form_lama))
<script defer src="{{ \App\Support\Aset::url('assets/disc/Lightpick-master/lightpick.js') }}"></script>
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/kalender.js') }}"></script>
@endif
@if(!empty($form_lama))
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/script.min.js') }}"></script>
@endif
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/new_be_script.js') }}"></script>
@if(!empty($slider_kamar))
<script defer src="{{ \App\Support\Aset::url($skrip_tema.'/js/multislider.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if ($('#mixedSlider').length) $('#mixedSlider').multislider({ duration: 750, interval: 3000 });
});
</script>
@endif
