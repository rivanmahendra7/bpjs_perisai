<?php

namespace App\Controllers;

use App\Models\Kantor_perisaiModel;
use App\Models\PeriodeModel;
use App\Models\T_iuranModel;

class Iuran extends BaseController
{
    private $periodeModel;
    private $t_iuranModel;
    private $kantor_perisaiModel;

    public function __construct()
    {
        $this->periodeModel = new PeriodeModel();
        $this->t_iuranModel = new T_iuranModel();
        $this->kantor_perisaiModel = new Kantor_perisaiModel();
    }

    public function index()
    {
        // $data['kantor_perisai'] = $this->kantor_perisaiModel->find();
        $data['title'] = 'Iuran';
        $data['js'] = 'iuran.js';
        return view('iuran', $data);
    }

    public function datatable()
    {
        // from datatable
        $start = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search[value]');

        $order_column = $this->request->getPost('order[0][column]');
        $column = $this->request->getPost('columns');
        $order_by = $column[$order_column]['data'];
        $order_dir = $this->request->getPost('order[0][dir]');

        // $startDate = $this->request->getPost('startdate');
        // $endDate = $this->request->getPost('enddate');

        // $filter = $this->request->getPost('filter');

        // query
        $builder = $this->t_iuranModel;
        $builder
            ->select('periode.id, date_format(periode.tgl_awal,"%d-%m-%Y") as tgl_awal, date_format(periode.tgl_akhir,"%d-%m-%Y") as tgl_akhir, sum(total) as total')
            ->join('periode', 't_iuran.periode_id = periode.id', 'left')
            ->groupStart()
            ->like('tgl_awal', $search)
            ->orLike('tgl_akhir', $search)
            ->groupEnd()
            ->groupBy('periode.id')
            ->limit($length, $start)
            ->orderBy($order_by, $order_dir);

        $filtered = $builder->countAllResults(false);
        $data1 = $builder->find();

        foreach ($data1 as $dt) {
            $aksi = "
                    <div class='btn-group'>
                        <button class='btn btn-primary btn-sm m-0' onclick='edit(this.id)' title='Edit' id='" . $dt['id'] . "'><i class='fa fa-edit'></i></button>                        
                        <button class='btn btn-danger btn-sm m-0' onclick='del(this)' title='Delete' id='" . $dt['id'] . "'><i class='fa fa-trash'></i></button>
                    </div>";

            $data[] = array(
                'tgl_awal' => $dt['tgl_awal'],
                'tgl_akhir' => $dt['tgl_akhir'],
                'total' => $dt['total'],
                'action' => $aksi
            );
        }

        $recordTotal = $this->t_iuranModel->select('periode.id')
            ->join('periode', 't_iuran.periode_id = periode.id', 'left')
            ->groupBy('periode_id');
        $recordTotal = $recordTotal->countAllResults();
        $output = array(
            "draw" => $this->request->getPost("draw"),
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $filtered,
            "data" => !empty($data) ? $data : '',
        );
        return json_encode($output);
    }

    public function edit()
    {
        $id = $this->request->getGet('id');
        $data['periode'] = $this->periodeModel->select('id, date_format(periode.tgl_awal,"%d-%m-%Y") as tgl_awal, date_format(periode.tgl_akhir,"%d-%m-%Y") as tgl_akhir')->find($id);
        $data['iuran'] = $this->t_iuranModel
            ->select('t_iuran.id, CONCAT(kantor_perisai.kode," - ",kantor_perisai.nama) as kantor_perisai, t_iuran.perisai_id, perisai.kode, perisai.nama, t_iuran.total')
            ->join('perisai', 't_iuran.perisai_id = perisai.id', 'left')
            ->join('kantor_perisai', 'perisai.kantor_perisai_id = kantor_perisai.id', 'left')
            ->where('t_iuran.periode_id', $id)->find();
        return json_encode($data);
    }

    public function save()
    {
        $data = $this->request->getPost();
        foreach ($data['data'] as $dt) {
            if (!$this->t_iuranModel->save($dt)) {
                $error = $dt['perisai_nama'];
            }
        }

        // set response
        if (empty($error)) {
            $res['success'] = true;
            $res['data'] = '';
        } else {
            $res['success'] = false;
            $res['data'] = $error;
        }
        return $this->response->setJSON($res);
    }

    public function delete()
    {
        $data = $this->request->getPost('id');
        if ($this->t_iuranModel->where('periode_id', $data)->delete()) {
            return json_encode('Data berhasil dihapus.');
        } else {
            header('HTTP/1.1 500 Internal server boboo');
            die('Gagal menyimpan data.');
        }
    }

    public function get_periode()
    {
        $data = $this->periodeModel->select('periode.id,tgl_awal,tgl_akhir')
            ->join('t_iuran', 't_iuran.periode_id = periode.id', 'left')
            ->where('t_iuran.periode_id IS NULL')
            ->orderBy('tgl_awal', 'desc')->find();
        return $this->response->setJSON($data);
    }
}
