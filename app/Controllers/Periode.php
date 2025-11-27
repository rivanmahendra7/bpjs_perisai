<?php

namespace App\Controllers;

use App\Models\PeriodeModel;

class Periode extends BaseController
{
    private $periodeModel;

    public function __construct()
    {
        $this->periodeModel = new PeriodeModel();
    }

    public function index()
    {
        $data['title'] = 'Periode';
        $data['js'] = 'periode.js';
        return view('periode', $data);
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
        $builder = $this->periodeModel;
        $builder
            ->select('periode.*')
            ->groupStart()
            ->like('tgl_awal', $search)
            ->orLike('tgl_akhir', $search)
            ->groupEnd()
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
            $is_active = '';
            if ($dt['is_active']) {
                $is_active = 'Aktif';
            } else {
                $is_active = 'Tidak aktif';
            }
            $data[] = array(
                'tgl_awal' => $dt['tgl_awal'],
                'tgl_akhir' => $dt['tgl_akhir'],
                'is_active' => $is_active,
                'action' => $aksi
            );
        }
        $recordTotal = $this->periodeModel;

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
        $data = $this->periodeModel->find($id);
        return json_encode($data);
    }

    public function save()
    {
        $data = $this->request->getPost();

        if (!$this->periodeModel->save($data)) {
            header('HTTP/1.1 500 Internal Server Booboo');
            header('Content-Type: application/json; charset=UTF-8');
            die('Data gagal disimpan.');
        } else {
            return 'Data berhasil disimpan.';
        }
    }

    public function delete()
    {
        $data = $this->request->getPost();
        if ($this->periodeModel->delete($data)) {
            return json_encode('Data berhasil dihapus.');
        } else {
            header('HTTP/1.1 500 Internal server boboo');
            die('Gagal menyimpan data.');
        }
    }

    public function get_periode()
    {
        $data = $this->periodeModel->select('id,tgl_awal,tgl_akhir')->orderBy('tgl_awal', 'desc')->where('is_active', 1)->find();
        return $this->response->setJSON($data);
    }
}
