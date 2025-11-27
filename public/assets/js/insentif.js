let periode_id = '';
var columns_tb = [{
    "data": "tgl_awal"
},
{
    "data": "tgl_akhir"
},
{
    "data": "total"
},
{
    "data": "action",
    "className": "text-center"
}
];
$(document).ready(function () {
    $('#datatable1').DataTable({
        "processing": true,
        "serverSide": true,
        "ordering": true,
        "info": true,
        "ajax": {
            url: "/insentif/datatable",
            type: 'post',
            data: function (d) {
            },
            error: function () {
                // error handling
                $(".tabel_serverside-error").html("");
                $("#datatable").append('<tbody class="tabel_serverside-error"><tr><th colspan="3">Data Tidak Ditemukan di Server</th></tr></tbody>');
                $("#datatable").css("display", "none");
            },
            // success: function(data) {
            //     console.log(data)
            // }
        },
        "columns": columns_tb,
        dom: "<'row'<'col-md-6'B><'col-md-6'f>>" +
            "<'row'<'col-md-12'tr>>" +
            "<'row'<'col-md-4'i><'col-md-5'l><'col-md-3'p>>",
        'pageLength': 10,
        buttons: [
            // {
            //     text: 'Tambah',
            //     action: function (e, dt, node, config) {
            //         add()
            //     },
            //     attr: {
            //         id: 'add'
            //     },
            //     className: 'btn btn-primary'
            // },
            {
                extend: "copy",
                className: 'btn btn-light',
                exportOptions: {
                    columns: [0, 1]
                }
            },
            {
                extend: "print",
                className: 'btn btn-light',
                exportOptions: {
                    columns: [0, 1]
                }
            },
            {
                extend: "excel",
                className: 'btn btn-light',
                exportOptions: {
                    columns: [0, 1]
                }
            }
        ],
        "oLanguage": {
            "sLengthMenu": "_MENU_ data per halaman",
            "sSearch": "",
            "sSearchPlaceholder": 'Pencarian',
            "sZeroRecords": "Tidak ada data",
            "sInfo": "Menampilkan _START_ s/d _END_ dari _TOTAL_ data",
            "sInfoEmpty": "Menampilkan 0 s/d 0 dari 0 data",
            "sInfoFiltered": "(di filter dari _MAX_ total data)",
            "oPaginate": {
                "sFirst": "<i class='fa fa-angle-double-left'></i>",
                "sLast": "<i class='fa fa-angle-double-right'></i>",
                "sPrevious": "<i class='fa fa-angle-left'></i>",
                "sNext": "<i class='fa fa-angle-right'></i>"
            }
        },
        columnDefs: [{
            targets: [-1],
            orderable: false
        }, {
            targets: [2],
            render: function (data) {
                return rp(data)
            }
        }],
        order: [
            [0, 'desc']
        ]

    });
})

// function reset_form() {
//     $('#form1').trigger("reset");
//     id = '';
// }

function reset_form_kolektif() {
    $('#form2').trigger("reset");
    $('#kolektif_periode_id').removeAttr('disabled')
    $('#btn_show_perisai').removeAttr('disabled')
    $('#perisai_peserta tbody').html('')
    id = '';
}

$("#form2").on('submit', function (e) {
    e.preventDefault()
    start_loading()

    // var form = $(this)[0];
    // var formData = new FormData(form);
    // var object = {};
    // formData.forEach((value, key) => object[key] = value);
    // var json = JSON.stringify(object);
    // console.log(json)
    // periode_id = periode_id

    // get data insentif
    var id = $("input:checked").closest("tr").find("input[name='id[]']").map(function () {
        return $(this).val();
    }).get();
    var perisai_id = $("input:checked").closest("tr").find("input[name='perisai_id[]']").map(function () {
        return $(this).val();
    }).get();
    var perisai_nama = $("input:checked").closest("tr").find("input[name='perisai_nama[]']").map(function () {
        return $(this).val();
    }).get();
    var total = $("input:checked").closest("tr").find("input[name='total[]']").map(function () {
        return $(this).val().replace(/\./g, "").replace(",", ".");
    }).get();
    jum = $("input:checked").closest("tr").find("input[name='perisai_id[]']").length;
    var arr = new Array(jum);
    for (i = 0; i < jum; i++) {
        arr[i] = { id: id[i], perisai_id: perisai_id[i], perisai_nama: perisai_nama[i], periode_id: periode_id, total: total[i] }
    }

    $.ajax({
        url: '/insentif/save',
        type: 'POST',
        data: { data: arr },
        dataType: 'json',
        success: function (data) {
            $('#modal2').modal('hide');

            $('#datatable1').DataTable().ajax.reload();

            iziToast.success({
                title: 'Berhasil!',
                message: data,
                position: 'topRight'
            });

            reset_form_kolektif();
        },
        error: function (er) {
            console.log(er.responseText);
            iziToast.error({
                title: 'Gagal!',
                message: er.responseText,
                position: 'topRight'
            });
        },
        complete: function () {
            end_loading()
        }
    });

});

function del(e) {
    Swal.fire({
        icon: 'warning',
        title: 'Yakin hapus data ini ?',
        // showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: 'Iya',
        // denyButtonText: `Tidak`,
        cancelButtonText: 'Tidak'
    }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
            $.ajax({
                method: 'post',
                url: '/insentif/delete',
                data: { id: e.id },
                dataType: 'json',
                success: function (data) {
                    iziToast.success({
                        title: 'Berhasil!',
                        message: data,
                        position: 'topRight'
                    });
                    $('#datatable1').DataTable().ajax.reload();
                },
                error: function (data) {
                    toastr.error(data.responseText);
                }
            })
        }
    })
}

function edit(val) {
    reset_form_kolektif();
    start_loading()
    $('#modal2').modal('show');
    $.ajax({
        url: '/insentif/edit',
        type: 'get',
        dataType: 'json',
        data: {
            id: val
        },
        success: function (data) {
            periode_id = data['periode']['id']

            $('#kolektif_periode_id').html('<option>' + data['periode']['tgl_awal'] + ' s/d ' + data['periode']['tgl_akhir'] + '</option>').attr('disabled', 'disabled')
            $('#btn_show_perisai').attr('disabled', 'disabled')

            // show perisai
            let table_mk = $('#perisai_peserta tbody')
            table_mk.html('')
            let no = 1;
            $.each(data['insentif'], function (key, val) {
                tr = $('<tr>')
                table_mk.append(tr)
                tr.append(`<td>
                        <div class="custom-control custom-checkbox">
                            <input onchange="toggle_checkbox_perisai(this)" checked="true" type="checkbox" name="id[]" class="custom-control-input" value="${val['id']}" id="id_${val['id']}">
                            <label class="custom-control-label" for="id_${val['id']}">${no++}</label>
                        </div>
                    </td>`)
                // tr.append(`<td><input name="id[]" value="` + val['id'] + `" type="hidden">` + no++ + `</td>`)
                tr.append(`<td><label for="id_${val['id']}">` + val['kantor_perisai'] + `</label></td>`)
                tr.append(`<td><label for="id_${val['id']}">` + val['kode'] + `</td></label>`)
                tr.append(`<td><input name="perisai_id[]" value="` + val['perisai_id'] + `" type="hidden"><input name="perisai_nama[]" value="` + val['nama'] + `" type="hidden"><label for="id_${val['id']}">` + val['nama'] + `</label></td>`)
                tr.append(`<td>` + `<input type="text" name="total[]" value="` + val['total'] + `" class="form-control nominal">` + `</td>`)
            })

            // nominal = new AutoNumeric('.nominal', {

            // });
            const autoNumericOptions = {
                digitGroupSeparator: '.',
                decimalCharacter: ',',
                decimalPlacesOverride: '0',
                modifyValueOnWheel: false,
                unformatOnSubmit: false,
                decimalPlaces: 2
            };
            new AutoNumeric.multiple(".nominal", null, autoNumericOptions);
        },
        error: function (er) {
            Swal.fire({
                title: 'Gagal ambil data!',
                text: er.responseText,
                icon: 'error',
                confirmButtonText: 'Tutup'
            })
        },
        complete: function () {
            end_loading()
        }
    })

}

function add() {
    reset_form_kolektif()
    $('#modal2').modal('show')
    get_insentif_periode('#kolektif_periode_id')
}

function get_insentif_periode(selector = '#periode_id', param = '') {
    $(selector).html('')
    $.ajax({
        url: '/insentif/get_periode',
        type: 'get',
        dataType: 'json',
        success: function (data) {
            // $(selector).append('<option selected value="">Pilih ..</option>')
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

async function get_perisai(el) {
    $('#perisai_id').html('')
    kantor_perisai_id = el.value;
    data_send = { kantor_perisai_id: kantor_perisai_id }
    qry = Object.keys(data_send).map(key => key + '=' + data_send[key]).join('&')
    const data_result = await fetch_data('/perisai/get_by_kantor?' + qry, '', 'get')
        .then((data) => {
            return data
        })
        .catch((error) => {
            alert(error)
        })
    $('#perisai_id').append('<option value="">Pilih ...</option>')
    $.each(data_result, function (key, val) {
        $('#perisai_id').append('<option value="' + val.id + '">' + val.kode + ' - ' + val.nama + '</option>')
    })
}

function show_perisai() {
    kolektif_periode_id = $('#kolektif_periode_id').val()
    periode_id = kolektif_periode_id
    $.ajax({
        url: 'perisai/get_perisai',
        method: 'get',
        dataType: 'json',
        success: function (data) {
            let table_mk = $('#perisai_peserta tbody')
            table_mk.html('')
            let no = 1;
            $.each(data, function (key, val) {
                tr = $('<tr>')
                table_mk.append(tr)
                tr.append(`<td>
                        <div class="custom-control custom-checkbox">
                            <input onchange="toggle_checkbox_perisai(this)" checked="true" type="checkbox" name="perisai_id[]" class="custom-control-input" value="${val['id']}" id="perisai_id_${val['id']}">
                            <label class="custom-control-label" for="perisai_id_${val['id']}">${no++}</label>
                        </div>
                    </td>`)
                // tr.append(`<td>` + no++ + `</td>`)
                tr.append(`<td><label for="perisai_id_${val['id']}">` + val['kantor'] + `</label></td>`)
                tr.append(`<td><label for="perisai_id_${val['id']}">` + val['kode'] + `</label></td>`)
                tr.append(`<td><input name="perisai_nama[]" value="` + val['nama'] + `" type="hidden"><label for="perisai_id_${val['id']}">` + val['nama'] + `</label></td>`)
                tr.append(`<td>` + `<input type="text" name="total[]" class="form-control nominal">` + `</td>`)
            })

            const autoNumericOptions = {
                digitGroupSeparator: '.',
                decimalCharacter: ',',
                decimalPlacesOverride: '0',
                modifyValueOnWheel: false,
                unformatOnSubmit: false,
                decimalPlaces: 2
            };
            new AutoNumeric.multiple(".nominal", null, autoNumericOptions);
        },
        error: function (er) {
            alert(er.responseText)
        }
    })
}

function toggle_checkbox_perisai(e) {
    let checked = $(e).prop("checked");
    $(e).closest("tr").find("select").prop("disabled", !checked);
    $(e).closest("tr").find("input[type='text']").prop("disabled", !checked);
}