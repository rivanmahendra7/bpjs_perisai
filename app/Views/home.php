<?php
$this->extend('layout/template');
$this->section('content');
?>
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title"></h4>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body ">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-info bubble-shadow-small">
                                        <i class="far fa-building"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Kantor Perisai</p>
                                        <h4 class="card-title"><?= $kantor_perisai['jumlah']; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-primary bubble-shadow-small">
                                        <i class="fa fa-shield-alt"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Perisai</p>
                                        <h4 class="card-title"><?= $perisai['jumlah']; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Chart Akuisisi</div>
                            </div>
                        </div>
                        <div class="card-body">
                            <select id="akuisisi_periode" class="form-control">
                                <option value="">Semua periode</option>
                                <?php
                                foreach ($akuisisi_periode as $row) {
                                ?>
                                    <option value="<?= $row['id'] ?>"><?= $row['tgl_awal'] . ' s/d ' . $row['tgl_akhir']; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <canvas id="myChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">
                                    Chart Iuran
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <select id="iuran_periode" class="form-control">
                                <option value="">Semua periode</option>
                                <?php
                                foreach ($iuran_periode as $row) {
                                ?>
                                    <option value="<?= $row['id'] ?>"><?= $row['tgl_awal'] . ' s/d ' . $row['tgl_akhir']; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <canvas id="iuranChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Chart Insentif</div>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="insentifChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.6.0/chart.min.js" integrity="sha512-GMGzUEevhWh8Tc/njS0bDpwgxdCJLQBWG3Z2Ct+JGOpVnEmjvNx6ts4v6A2XJf1HOrtOsfhv3hBKpK9kE5z8AQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<?= $this->endSection(); ?>