<?php

namespace App\Controllers;

use App\Models\Kantor_perisaiModel;
use App\Models\PerisaiModel;
use App\Models\T_akuisisiModel;
use App\Models\T_insentifModel;
use App\Models\T_iuranModel;

class Home extends BaseController
{
    private $t_akuisisiModel;
    private $t_iuranModel;
    private $t_insentifModel;
    private $kantor_perisaiModel;
    private $perisaiModel;

    public function __construct()
    {
        $this->t_akuisisiModel = new T_akuisisiModel();
        $this->t_iuranModel = new T_iuranModel();
        $this->t_insentifModel = new T_insentifModel();
        $this->kantor_perisaiModel = new Kantor_perisaiModel();
        $this->perisaiModel = new PerisaiModel();
    }

    public function index()
    {
        $data['iuran_periode'] = $this->t_iuranModel
            ->select('periode.id, date_format(periode.tgl_awal,"%d-%m-%Y") as tgl_awal, date_format(periode.tgl_akhir,"%d-%m-%Y") as tgl_akhir')
            ->join('periode', 't_iuran.periode_id = periode.id')
            ->groupBy('t_iuran.periode_id')
            ->orderBy('periode.tgl_awal', 'desc')->find();

        $data['akuisisi_periode'] = $this->t_akuisisiModel
            ->select('periode.id, date_format(periode.tgl_awal,"%d-%m-%Y") as tgl_awal, date_format(periode.tgl_akhir,"%d-%m-%Y") as tgl_akhir')
            ->join('periode', 't_akuisisi.periode_id = periode.id')
            ->groupBy('t_akuisisi.periode_id')
            ->orderBy('periode.tgl_awal', 'desc')->find();

        $data['kantor_perisai'] = $this->kantor_perisaiModel->select("count(*) as jumlah")->first();
        $data['perisai'] = $this->perisaiModel->select("count(*) as jumlah")->first();

        $data['title'] = 'Home';
        $data['js'] = 'home.js';
        return view('home', $data);
    }

    public function get_data_chart()
    {
        $periode_id = $this->request->getGet('id');
        // labels
        $this->t_akuisisiModel
            ->select('perisai.nama')
            ->join('perisai', 't_akuisisi.perisai_id = perisai.id', 'left');
        if (!empty($periode_id)) {
            $this->t_akuisisiModel->where('periode_id', $periode_id);
        }
        $labels = $this->t_akuisisiModel->groupBy('perisai.id')->orderBy('perisai.nama')
            ->find();
        foreach ($labels as $row) {
            $data['labels'][] = $row['nama'];
        }

        // dataset akuisisi
        $this->t_akuisisiModel
            ->select('sum(t_akuisisi.total) as total, kantor_perisai.nama as kantor')
            ->join('perisai', 't_akuisisi.perisai_id = perisai.id', 'left')
            ->join('kantor_perisai', 'perisai.kantor_perisai_id = kantor_perisai.id', 'left');
        if (!empty($periode_id)) {
            $this->t_akuisisiModel->where('periode_id', $periode_id);
        }
        $akuisisi = $this->t_akuisisiModel->groupBy('perisai.id')->orderBy('perisai.nama')
            ->find();
        $data['datasets'][0]['label'] = 'Akuisisi';
        $data['datasets'][0]['backgroundColor'] = '#36a2eb';
        $data['datasets'][0]['borderWidth'] = 1;
        foreach ($akuisisi as $row) {
            $data['datasets'][0]['data'][] = $row['total'];
            $data['datasets'][0]['kantor'][] = $row['kantor'];
        }

        return $this->response->setJSON($data);
    }

    public function get_data_chart_iuran()
    {
        $periode_id = $this->request->getGet('id');
        // labels
        $this->t_iuranModel
            ->select('perisai.nama')
            ->join('perisai', 't_iuran.perisai_id = perisai.id', 'left');
        if (!empty($periode_id)) {
            $this->t_iuranModel->where('periode_id', $periode_id);
        }
        $labels = $this->t_iuranModel->groupBy('perisai.id')->orderBy('perisai.nama')
            ->find();
        foreach ($labels as $row) {
            $data['labels'][] = $row['nama'];
        }

        // dataset iuran
        $this->t_iuranModel
            ->select('sum(t_iuran.total) as total, kantor_perisai.nama as kantor')
            ->join('perisai', 't_iuran.perisai_id = perisai.id', 'left')
            ->join('kantor_perisai', 'perisai.kantor_perisai_id = kantor_perisai.id', 'left');
        if (!empty($periode_id)) {
            $this->t_iuranModel->where('periode_id', $periode_id);
        }
        $iuran = $this->t_iuranModel->groupBy('t_iuran.perisai_id')->orderBy('perisai.nama')
            ->find();
        $data['datasets'][0]['label'] = 'Iuran';
        $data['datasets'][0]['backgroundColor'] = '#ff6384';
        $data['datasets'][0]['borderWidth'] = 1;
        foreach ($iuran as $row) {
            $data['datasets'][0]['data'][] = $row['total'];
            $data['datasets'][0]['kantor'][] = $row['kantor'];
        }

        return $this->response->setJSON($data);
    }

    public function get_data_chart_insentif()
    {
        // labels
        $labels = $this->t_insentifModel
            ->select('perisai.nama')
            ->join('perisai', 't_insentif.perisai_id = perisai.id', 'left')
            ->where('periode_id', 2)
            ->orderBy('perisai.nama')
            ->find();
        foreach ($labels as $row) {
            $data['labels'][] = $row['nama'];
        }

        // dataset insentif
        $insentif = $this->t_insentifModel
            ->select('t_insentif.total')
            ->join('perisai', 't_insentif.perisai_id = perisai.id', 'left')
            ->where('periode_id', 2)
            ->orderBy('perisai.nama')
            ->find();
        $data['datasets'][0]['label'] = 'Insentif';
        $data['datasets'][0]['backgroundColor'] = '#cc65fe';
        $data['datasets'][0]['borderWidth'] = 1;
        foreach ($insentif as $row) {
            $data['datasets'][0]['data'][] = $row['total'];
        }

        return $this->response->setJSON($data);
    }
}
