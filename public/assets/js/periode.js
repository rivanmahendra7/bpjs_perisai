let id = '';
var columns_tb = [{
    "data": "tgl_awal"
},
{
    "data": "tgl_akhir"
},
{
    "data": "is_active"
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
            url: "/periode/datatable",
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
            "<'row'<'col-md-3'i><'col-md-5'l><'col-md-4'p>>",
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
            targets: [0],
            render: function (data, type, row) {
                res = moment(data, 'YYYY-MM-DD').format('DD-MM-YYYY')
                return res;
            }
        }, {
            targets: [1],
            render: function (data, type, row) {
                res = moment(data, 'YYYY-MM-DD').format('DD-MM-YYYY')
                return res;
            }
        }],
        order: [
            [0, 'desc']
        ]

    });
})

function edit(val) {
    reset_form();
    start_loading()
    $('#modal1').modal('show');
    $.ajax({
        url: '/periode/edit',
        type: 'get',
        dataType: 'json',
        data: {
            id: val
        },
        success: function (data) {
            id = data.id
            $.each(data, function (key, value) {
                $('#' + key).val(value).trigger('change');
            });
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

function reset_form() {
    $('#form1').trigger("reset");
    id = '';
}

$("#form1").on('submit', function (e) {
    e.preventDefault();
    var form = $('#form1')[0];
    var formData = new FormData(form);
    formData.append('id', id);
    start_loading()

    $.ajax({
        url: '/periode/save',
        type: 'POST',
        data: formData,
        success: function (data) {
            $('#modal1').modal('hide');

            $('#datatable1').DataTable().ajax.reload();

            iziToast.success({
                title: 'Berhasil!',
                message: data,
                position: 'topRight'
            });

            reset_form();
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
        },
        cache: false,
        contentType: false,
        processData: false
    });
});

function del(e) {
    // alert('dfj')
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
                url: '/periode/delete',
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

function add() {
    reset_form()
    $('#modal1').modal('show')
}
