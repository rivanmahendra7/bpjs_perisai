
myChart = new Chart($('#myChart'), {
    type: 'bar',
    data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        },
        tooltips: {
            callbacks: {
                title: function (tooltipItem, data) {
                    return data['labels'][tooltipItem[0]['index']];
                },
                label: function (tooltipItem, data) {
                    return data['datasets'][0]['kantor'][tooltipItem['index']];
                },
                afterLabel: function (tooltipItem, data) {
                    val = data['datasets'][0]['data'][tooltipItem['index']];
                    return val
                }
            },
            displayColors: false
        }
    }
});

$('#akuisisi_periode').on('change', function (e) {
    let id = this.value
    get_data_chart(id)
})

get_data_chart()

function get_data_chart(periode = '') {
    if (periode) {
        periode = '?id=' + periode
    }
    $.ajax({
        type: 'get',
        url: 'home/get_data_chart' + periode,
        data: {
            // kode_fakultas: kode_fakultas,
            // kode_jurusan: kode_jurusan,
            // angkatan: angkatan,
        },
        dataType: 'json',
        success: function (data) {
            myChart.data.labels = data.labels;
            myChart.data.datasets = data.datasets;
            myChart.update();
        },
        error: function (er) {
            alert(er.responseText);
        }
    });
}

// iuran chart
iuranChart = new Chart($('#iuranChart'), {
    type: 'bar',
    data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        },
        tooltips: {
            callbacks: {
                title: function (tooltipItem, data) {
                    return data['labels'][tooltipItem[0]['index']];
                },
                label: function (tooltipItem, data) {
                    return data['datasets'][0]['kantor'][tooltipItem['index']];
                },
                afterLabel: function (tooltipItem, data) {
                    val = data['datasets'][0]['data'][tooltipItem['index']];
                    return rp(val)
                }
            },
            // backgroundColor: '#FFF',
            // titleFontSize: 16,
            // titleFontColor: '#0066ff',
            // bodyFontColor: '#000',
            // bodyFontSize: 14,
            displayColors: false
        }
    }
});


get_data_chart_iuran()

function get_data_chart_iuran(periode = '') {
    if (periode) {
        periode = '?id=' + periode
    }
    $.ajax({
        type: 'get',
        url: 'home/get_data_chart_iuran' + periode,
        data: {
            // periode: periode,
            // kode_jurusan: kode_jurusan,
            // angkatan: angkatan,
        },
        dataType: 'json',
        success: function (data) {
            iuranChart.data.labels = data.labels;
            iuranChart.data.datasets = data.datasets;
            iuranChart.update();
        },
        error: function (er) {
            alert(er.responseText);
        }
    });
}

$('#iuran_periode').on('change', function (e) {
    let id = this.value
    get_data_chart_iuran(id)
})

// insentif chart
// const ctx_insentif = document.getElementById('insentifChart');
insentifChart = new Chart($('#insentifChart'), {
    type: 'bar',
    data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            },
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    }
});

get_data_chart_insentif()

function get_data_chart_insentif() {
    $.ajax({
        type: 'get',
        url: 'home/get_data_chart_insentif',
        data: {
            // kode_fakultas: kode_fakultas,
            // kode_jurusan: kode_jurusan,
            // angkatan: angkatan,
        },
        dataType: 'json',
        success: function (data) {
            insentifChart.data.labels = data.labels;
            insentifChart.data.datasets = data.datasets;
            insentifChart.update();
        },
        error: function (er) {
            alert(er.responseText);
        }
    });
}