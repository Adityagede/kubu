
if (document.getElementById('bkf_departure-input') != null) {
    var bkf_picker2 = new Lightpick({
        field: document.getElementById('bkf_departure-input'),
        // minDate: date_config.minDate,   
        onSelect: function(enddate){
            // console.log(date_config.minDate);
            document.getElementById('bkf_departure-input').value = enddate.format('Do MMMM YYYY');
            document.getElementById('bkf_core-departure-input').value = enddate.format('YYYY-MM-DD');
        },
        onClose: function(){
            up_gp_bkforms('bkf');
        }
    });
}
if (document.getElementById('bkf_arrival-input') != null) {
    var bkf_picker = new Lightpick({
        field: document.getElementById('bkf_arrival-input'),
        onSelect: function(startdate){
            document.getElementById('bkf_arrival-input').value = startdate.format('Do MMMM YYYY');
            document.getElementById('bkf_core-arrival-input').value = startdate.format('YYYY-MM-DD');
            bkf_picker2._opts.minDate=startdate.format('YYYY-MM-DD');
            bkf_picker2._opts.startDate=startdate.format('YYYY-MM-DD');
            up_gp_bkforms('bkf');
        },
        onClose: function(){
            up_gp_bkforms('bkf');
        }
    });
}

if (document.getElementById('sdb_departure-input') != null) {
    var sdb_picker2 = new Lightpick({
        field: document.getElementById('sdb_departure-input'),
        // minDate: date_config.minDate,   
        onSelect: function(enddate){
            // console.log(date_config.minDate);
            document.getElementById('sdb_departure-input').value = enddate.format('Do MMMM YYYY');
            document.getElementById('sdb_core-departure-input').value = enddate.format('YYYY-MM-DD');
        },
        onClose: function(){
            up_gp_bkforms('sdb');
        }
    });
}
if (document.getElementById('sdb_arrival-input') != null) {
    var sdb_picker = new Lightpick({
        field: document.getElementById('sdb_arrival-input'),
        onSelect: function(startdate){
            document.getElementById('sdb_arrival-input').value = startdate.format('Do MMMM YYYY');
            document.getElementById('sdb_core-arrival-input').value = startdate.format('YYYY-MM-DD');
            sdb_picker2._opts.minDate=startdate.format('YYYY-MM-DD');
            sdb_picker2._opts.startDate=startdate.format('YYYY-MM-DD');
            up_gp_bkforms('sdb');
        },
        onClose: function(){
            up_gp_bkforms('sdb');
        }
    });
}

if (document.getElementById('scr_departure-input') != null) {
    var scr_picker2 = new Lightpick({
        field: document.getElementById('scr_departure-input'),
        // minDate: date_config.minDate,   
        onSelect: function(enddate){
            // console.log(date_config.minDate);
            document.getElementById('scr_departure-input').value = enddate.format('Do MMMM YYYY');
            document.getElementById('scr_core-departure-input').value = enddate.format('YYYY-MM-DD');
        },
        onClose: function(){
            up_gp_bkforms('scr');
        }
    });
}
if (document.getElementById('scr_arrival-input') != null) {
    var scr_picker = new Lightpick({
        field: document.getElementById('scr_arrival-input'),
        onSelect: function(startdate){
            document.getElementById('scr_arrival-input').value = startdate.format('Do MMMM YYYY');
            document.getElementById('scr_core-arrival-input').value = startdate.format('YYYY-MM-DD');
            scr_picker2._opts.minDate=startdate.format('YYYY-MM-DD');
            scr_picker2._opts.startDate=startdate.format('YYYY-MM-DD');
            up_gp_bkforms('scr');
        },
        onClose: function(){
            up_gp_bkforms('scr');
        }
    });
}

function up_gp_bkforms(identity=null){
    // console.log('identity');

    if (identity==null || (identity!='bkf' && identity!='sdb' && identity!='scr')) {
        // console.log('disabled');
        return false;
    }
    
    // console.log('activated');
    var arrival = document.getElementById(identity+"_core-arrival-input").value;
    var departure = document.getElementById(identity+"_core-departure-input").value;
    var promocode = document.getElementById(identity+"_promocode-input").value;

    var generated_parameter = '?date_checkin='+arrival+'&date_checkout='+departure+'&coupon='+promocode;
    // console.log(guestpro_bkforms_global.use_inwebsite_booking);
    if (guestpro_bkforms_global.use_inwebsite_booking==1) {
        var target_link = guestpro_bkengine_global.website_url+'booking';
    }
    else{
        var target_link = guestpro_bkengine_global.bs_l+'direct/'+guestpro_bkengine_global.cp_c;
    }
    document.getElementById(identity+"_button_handle").innerHTML='<a href="'+target_link+generated_parameter+'"><button class="'+identity+'_button_handle btn btn-lg btn-black btn-contact w-100" type="button">Book Now <i class="fa fa-calendar"></i></button></a>';
}

function open_fixed_gpbkforms() {
    var close_target = document.getElementById('gpbkforms-fixed-bottom-right');  
    close_target.style.height = '0';
    close_target.style.visibility = 'hidden';  

    var open_target = document.getElementById('gpbkforms-fixed-bottom');
    open_target.style.maxHeight = '400px';
    open_target.style.visibility = 'visible';
}

function close_fixed_gpbkforms() {
    var open_target = document.getElementById('gpbkforms-fixed-bottom');
    // open_target.style.height = '0';
    open_target.style.maxHeight = '0';
    open_target.style.visibility = 'hidden';

    var delayInMilliseconds = 500; //1 second

    setTimeout(function() {
        var close_target = document.getElementById('gpbkforms-fixed-bottom-right');  
        close_target.style.height = '56px';
        close_target.style.visibility = 'visible';  
    }, delayInMilliseconds);

    
}