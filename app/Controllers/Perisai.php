<?php

namespace App\Controllers;

use App\Models\Kantor_perisaiModel;
use App\Models\PerisaiModel;

class Perisai extends BaseController
{
    private $kantor_perisaiModel;
    private $perisaiModel;

    public function __construct()
    {
        $this->kantor_perisaiModel = new Kantor_perisaiModel();
        $this->perisaiModel = new PerisaiModel();
    }

    public function index()
    {
        $data['kantor_perisai'] = $this->kantor_perisaiModel->find();
        $data['title'] = 'Perisai';
        $data['js'] = 'perisai.js';
        return view('perisai', $data);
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
        $builder = $this->perisaiModel;
        $builder
            ->select('perisai.*, concat(kantor_perisai.kode,"-",kantor_perisai.nama) as kantor_perisai, perisai.is_active as status')
            ->join('kantor_perisai', 'perisai.kantor_perisai_id = kantor_perisai.id', 'left')
            ->join('jenis_perisai', 'perisai.jenis_perisai_id = jenis_perisai.id', 'left')
            ->groupStart()
            ->like('perisai.kode', $search)
            ->orLike('perisai.nama', $search)
            ->orLike('kantor_perisai.kode', $search)
            ->orLike('kantor_perisai.nama', $search)
            ->orLike('jenis_perisai.nama', $search)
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

            $data[] = array(
                'kode' => $dt['kode'],
                'nama' => $dt['nama'],
                'status' => $dt['status'],
                'kantor_perisai' => $dt['kantor_perisai'],
                'action' => $aksi
            );
        }
        $recordTotal = $this->perisaiModel;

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
        $data = $this->perisaiModel->find($id);
        return json_encode($data);
    }

    public function save()
    {
        $data = $this->request->getPost();

        if (!$this->perisaiModel->save($data)) {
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
        if ($this->perisaiModel->delete($data)) {
            return json_encode('Data berhasil dihapus.');
        } else {
            header('HTTP/1.1 500 Internal server boboo');
            die('Gagal menyimpan data.');
        }
    }

    public function get_by_kantor()
    {
        $kantor_perisai_id = $this->request->getGet('kantor_perisai_id');
        $data = $this->perisaiModel->select('id,kode,nama')->where('kantor_perisai_id', $kantor_perisai_id)->where('is_active', 1)->find();
        return $this->response->setJSON($data);
    }

    public function get_perisai()
    {
        $data = $this->perisaiModel->select('perisai.id,perisai.kode,perisai.nama,kantor_perisai.nama as kantor')
            ->join('kantor_perisai', 'perisai.kantor_perisai_id = kantor_perisai.id', 'left')
            ->where('is_active', 1)->orderBy('perisai.kantor_perisai_id')->orderBy('perisai.kode')->find();
        return $this->response->setJSON($data);
    }
}
