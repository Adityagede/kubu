/*
 * Posisi kalender Lightpick (dimuat setelah lightpick.js, sebelum kalender dibuat).
 * lightpick.js mematok top:-197px. Pada bulan dengan lebih banyak baris, kalender menutupi kolom tanggal yang sedang disentuh:
 * jari/mouse terangkat di atas kalender, klik dianggap di luar, dan kalender langsung tertutup.
 * Di sini kalender ditempel di atas kolom, atau di bawahnya kalau ruang di atas kurang, jadi tidak pernah menutupi kolom.
 */
(function () {
    if (typeof Lightpick === 'undefined') return;
    var JARAK = 4;

    Lightpick.prototype.updatePosition = function () {
        var el = this.el, field = this._opts.field;

        // Keyboard HP tidak perlu muncul (dan menutupi kalender); di desktop tanggal tetap bisa diketik.
        field.setAttribute('inputmode', 'none');
        field.setAttribute('autocomplete', 'off');

        // Elemen tersembunyi tidak punya ukuran: tampilkan sebentar untuk diukur (tidak sempat terlihat).
        var tersembunyi = el.classList.contains('is-hidden');
        if (tersembunyi) el.classList.remove('is-hidden');
        var tinggi = el.offsetHeight;
        var induk = el.offsetParent || document.body;
        if (tersembunyi) el.classList.add('is-hidden');

        var f = field.getBoundingClientRect(), i = induk.getBoundingClientRect();
        var nav = document.querySelector('.navbar-fixed-top');
        var ruangAtas = f.top - (nav ? Math.max(0, nav.getBoundingClientRect().bottom) : 0);
        var ruangBawah = window.innerHeight - f.bottom;
        var atasKolom = f.top - i.top - induk.clientTop;

        el.style.left = (f.left - i.left - induk.clientLeft) + 'px';
        if (ruangAtas >= tinggi + JARAK || ruangAtas >= ruangBawah) {
            // Patokan sisi bawah: kalau jumlah baris berubah saat ganti bulan, kalender bertambah ke atas.
            el.style.top = 'auto';
            el.style.bottom = (induk.clientHeight - atasKolom + JARAK) + 'px';
        } else {
            el.style.bottom = 'auto';
            el.style.top = (atasKolom + f.height + JARAK) + 'px';
        }
    };

    /*
     * Menghubungkan kalender check-in dan check-out: check-out minimal 1 hari setelah check-in
     * (check-in kosong = hari ini, sama seperti goto_be).
     *  - Tanggal yang terlalu awal dinonaktifkan di kalender check-out.
     *  - Check-out yang sudah dipilih tapi jadi tidak valid dipindah ke hari setelah check-in.
     *  - setelahUbah (opsional) dipanggil setiap kali tanggal berubah, mis. untuk memperbarui link booking.
     */
    window.hubungkanTanggal = function (masuk, keluar, setelahUbah) {
        if (!masuk || !keluar) return;
        var pilihMasuk = masuk._opts.onSelect, pilihKeluar = keluar._opts.onSelect, tampil = keluar.show;
        var dipilih = null;   // check-out pilihan pengunjung (script.js halaman custom menimpa _opts.startDate)

        function minimal() {
            var m = masuk._opts.field.value !== '' && masuk._opts.startDate ? moment(masuk._opts.startDate) : moment();
            return m.startOf('day').add(1, 'day');
        }
        function sesuaikan() {
            var min = minimal();
            keluar._opts.minDate = min;
            if (keluar._opts.field.value === '') dipilih = null;
            if (dipilih && dipilih.isBefore(min, 'day')) keluar.setStartDate(min);
            else keluar._opts.startDate = dipilih;
        }

        masuk._opts.onSelect = function () {
            if (pilihMasuk) pilihMasuk.apply(this, arguments);
            sesuaikan();
            if (setelahUbah) setelahUbah();
        };
        keluar._opts.onSelect = function (tanggal) {
            var min = minimal();
            if (!tanggal || moment(tanggal).isBefore(min, 'day')) tanggal = min;
            dipilih = moment(tanggal);
            keluar._opts.startDate = dipilih;
            if (pilihKeluar) pilihKeluar.call(this, dipilih);
            if (setelahUbah) setelahUbah();
        };
        keluar.show = function () {
            if (keluar.isShowing) return;
            sesuaikan();
            tampil.apply(keluar, arguments);
            if (!dipilih) {
                // Belum ada pilihan: buka di bulan tanggal paling awal yang boleh dipilih.
                keluar.gotoDate(keluar._opts.minDate);
                keluar.updatePosition();
            }
        };
        keluar._opts.minDate = minimal();
    };
})();
