if (document.getElementById('checkin_input') != null) {
    var be_checkin = new Lightpick({
        field: document.getElementById('checkin_input'),
        onSelect: function(date){
            document.getElementById('checkin_input').value = date.format('dddd, DD MMM YYYY');
        }
    });
}

if (document.getElementById('checkout_input') != null) {
    var be_checkout = new Lightpick({
        field: document.getElementById('checkout_input'),
        onSelect: function(date){
            document.getElementById('checkout_input').value = date.format('dddd, DD MMM YYYY');
        }
    });
}


// Check-out minimal 1 hari setelah check-in (lihat kalender.js)
if (window.hubungkanTanggal) {
    hubungkanTanggal(be_checkin, be_checkout);
    // Halaman custom (/page/...): kalendernya dibuat di script.min.js
    hubungkanTanggal(window.sdb_picker, window.sdb_picker2, function () { up_gp_bkforms('sdb'); });
}

// Book Now di halaman custom (/page/...)
(function () {
    var kotak = document.getElementById('sdb_button_handle');
    var link = kotak && kotak.querySelector('a');
    if (!link || typeof up_gp_bkforms !== 'function' || typeof guestpro_bkengine_global === 'undefined') return;

    // Tujuan sama dengan up_gp_bkforms di script.js, tapi memakai alamat website ini, bukan APP_URL dari .env
    // (di Kubu Tropis masih berisi situs demo yang sudah mati).
    var dasar = guestpro_bkforms_global.use_inwebsite_booking == 1
        ? kotak.getAttribute('data-situs') + 'booking'
        : guestpro_bkengine_global.bs_l + 'direct/' + guestpro_bkengine_global.cp_c;

    function isi(nama) {
        var terlihat = document.getElementById('sdb_' + nama + '-input');
        return terlihat.value.trim() === '' ? '' : document.getElementById('sdb_core-' + nama + '-input').value;
    }

    // Sama seperti goto_be: check-in kosong = hari ini, check-out minimal 1 hari sesudahnya
    function perbarui() {
        var checkin = isi('arrival') || moment().format('YYYY-MM-DD');
        var checkout = isi('departure');
        if (!(checkout > checkin)) checkout = moment(checkin, 'YYYY-MM-DD').add(1, 'd').format('YYYY-MM-DD');
        link.href = dasar + '?date_checkin=' + checkin + '&date_checkout=' + checkout
            + '&coupon=' + encodeURIComponent(document.getElementById('sdb_promocode-input').value.trim());
    }

    // Versi asli membuat ulang tombolnya setiap form berubah. Kalau itu terjadi saat tombol sedang ditekan
    // (mis. tepat setelah mengisi promo), kliknya hilang. Di sini link-nya tetap, hanya alamatnya yang diperbarui.
    var asli = up_gp_bkforms;
    window.up_gp_bkforms = function (form) {
        if (form === 'sdb') perbarui();
        else return asli.apply(this, arguments);
    };
    link.addEventListener('click', perbarui);
    perbarui();
})();

// Isi kolom tanggal -> moment, atau null kalau kosong / tidak terbaca
function baca_tanggal(id){
	var isi = document.getElementById(id).value.trim()
	if(isi == '') return null
	// Format kalender, lalu 2026-12-15 (dibaca waktu setempat, bukan UTC), terakhir format lain yang dikenal browser
	var tanggal = moment(isi, 'dddd, DD MMM YYYY', true)
	if(!tanggal.isValid()) tanggal = moment(isi, 'YYYY-MM-DD', true)
	if(!tanggal.isValid()) tanggal = moment(new Date(isi))
	return tanggal.isValid() ? tanggal : null
}

function goto_be(with_input = true){
	var checkin = moment().format("YYYY-MM-DD")
	var checkout = moment().add(1,'d').format("YYYY-MM-DD")
	var promo_code = 'promo_code_empty'
	if(with_input){
		var masuk = baca_tanggal("checkin_input")
		var keluar = baca_tanggal("checkout_input")
		if(masuk){
			checkin = masuk.format("YYYY-MM-DD")
			checkout = moment(masuk).add(1,'d').format("YYYY-MM-DD")
		}
		// Check-out yang sama dengan / sebelum check-in diabaikan: pakai hari setelah check-in
		if(keluar && keluar.format("YYYY-MM-DD") > checkin){
			checkout = keluar.format("YYYY-MM-DD")
		}
		if(document.getElementById("promo_input").value != ''){
			promo_code = document.getElementById("promo_input").value
		}
	}
	var base_url_dev = 'https://guestapps.guestpro.co.id/'
	var base_url_prod = 'https://secure.guestapp.id/'
	var merchant_code = 'kubu-tropis'

	var genereta_link = base_url_prod+merchant_code+'/hotel-filter-redirect/'+checkin+'/'+checkout+'/'+promo_code
	// var genereta_link = base_url_prod+merchant_code+'/hotel-filter-redirect/'+checkin+'/'+checkout+'/'+promo_code

	window.open(genereta_link)

}

function goto_be_quick(){
	var base_url_dev = 'https://guestapps.guestpro.co.id/'
	var base_url_prod = 'https://secure.guestapp.id/'
	var merchant_code = 'kubu-tropis'

	var genereta_link = base_url_prod+merchant_code+'/booking'
	// var genereta_link = base_url_prod+merchant_code+'/booking'

	window.open(genereta_link)
}