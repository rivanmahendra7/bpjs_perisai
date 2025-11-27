
Pace.on('start', function () {
    start_loading()
});
Pace.on('done', function () {
    end_loading()
    $(".cover").fadeOut(2000);
});

function start_loading(selector = '#simpan') {
    $(selector).addClass('btn-progress')
    $(selector).attr('disabled', 'disabled')
}

function end_loading(selector = '#simpan') {
    $(selector).removeClass('btn-progress')
    $(selector).removeAttr('disabled')
}

async function fetch_data(url = '', data = {}, method = 'get') {
    // Default options are marked with *
    let response = ''
    if (method == 'get') {
        response = await fetch(url, {
            method: method, // *GET, POST, PUT, DELETE, etc.
            mode: 'cors', // no-cors, *cors, same-origin
            cache: 'no-cache', // *default, no-cache, reload, force-cache, only-if-cached
            credentials: 'same-origin', // include, *same-origin, omit
            headers: {
                'Content-Type': 'application/json'
                // 'Content-Type': 'application/x-www-form-urlencoded',
            },
            redirect: 'follow', // manual, *follow, error
            referrerPolicy: 'no-referrer', // no-referrer, *no-referrer-when-downgrade, origin, origin-when-cross-origin, same-origin, strict-origin, strict-origin-when-cross-origin, unsafe-url
        });
    } else {
        response = await fetch(url, {
            method: method, // *GET, POST, PUT, DELETE, etc.
            mode: 'cors', // no-cors, *cors, same-origin
            cache: 'no-cache', // *default, no-cache, reload, force-cache, only-if-cached
            credentials: 'same-origin', // include, *same-origin, omit
            headers: {
                'Content-Type': 'application/json'
                // 'Content-Type': 'application/x-www-form-urlencoded',
            },
            redirect: 'follow', // manual, *follow, error
            referrerPolicy: 'no-referrer', // no-referrer, *no-referrer-when-downgrade, origin, origin-when-cross-origin, same-origin, strict-origin, strict-origin-when-cross-origin, unsafe-url
            body: JSON.stringify(data) // body data type must match "Content-Type" header
        });
    }

    return response.json(); // parses JSON response into native JavaScript objects
}

function get_periode(selector = '#periode_id', param = '') {
    $(selector).html('')
    $.ajax({
        url: '/periode/get_periode',
        type: 'get',
        dataType: 'json',
        success: function (data) {
            $(selector).append('<option selected value="">Pilih ..</option>')
            $.each(data, function (key, val) {
                tgl_awal = moment(val.tgl_awal, 'YYYY-MM-DD').format('DD-MM-YYYY')
                tgl_akhir = moment(val.tgl_akhir, 'YYYY-MM-DD').format('DD-MM-YYYY')
                if (val.id == param) {
                    $(selector).append('<option selected value="' + val.id + '">' + tgl_awal + ' s/d ' + tgl_akhir + '</option>')
                } else {
                    $(selector).append('<option value="' + val.id + '">' + tgl_awal + ' s/d ' + tgl_akhir + '</option>')
                }
            })
        },
        complete: () => {
        },
        error: function (er) {
            alert(er.responseText)
        }
    })
}

function rp(angka) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(angka);
}