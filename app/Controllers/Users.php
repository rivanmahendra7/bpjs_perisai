<?php

namespace App\Controllers;

use App\Models\User_groupModel;
use App\Models\UsersModel;

class Users extends BaseController
{
    private $usersModel;
    private $user_groupModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->user_groupModel = new User_groupModel();
    }

    public function index()
    {
        $data['user_group'] = $this->user_groupModel->find();
        $data['title'] = 'Users';
        $data['js'] = 'users.js';
        return view('users', $data);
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
        $builder = $this->usersModel;
        $builder
            ->select('users.id, users.username, user_group.privilege')
            ->join('user_group', 'users.user_group_id = user_group.id', 'left')
            ->groupStart()
            ->like('username', $search)
            ->orLike('privilege', $search)
            ->groupEnd()
            ->limit($length, $start)
            ->orderBy($order_by, $order_dir);

        $filtered = $builder->countAllResults(false);
        $data1 = $builder->find();

        foreach ($data1 as $dt) {
            if (session('id') == $dt['id']) {
                $aksi = "
                        <div class='btn-group'>
                            <button class='btn btn-primary btn-sm m-0' onclick='edit(this.id)' title='Edit' id='" . $dt['id'] . "'><i class='fa fa-edit'></i></button>                        
                            <button class='btn btn-danger btn-sm m-0' title='Delete' disabled><i class='fa fa-trash'></i></button>
                        </div>";
            } else {
                $aksi = "
                        <div class='btn-group'>
                            <button class='btn btn-primary btn-sm m-0' onclick='edit(this.id)' title='Edit' id='" . $dt['id'] . "'><i class='fa fa-edit'></i></button>                        
                            <button class='btn btn-danger btn-sm m-0' onclick='del(this)' title='Delete' id='" . $dt['id'] . "'><i class='fa fa-trash'></i></button>
                        </div>";
            }

            $data[] = array(
                'username' => $dt['username'],
                'privilege' => $dt['privilege'],
                'action' => $aksi
            );
        }
        $recordTotal = $this->usersModel;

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
        $data = $this->usersModel->select('id,username,user_group_id')->find($id);
        return json_encode($data);
    }

    public function save()
    {
        $data = $this->request->getPost();

        if (!empty($data['password'])) {
            $data['password'] = mySandi($data['password'], 'e');
        } else {
            unset($data['password']);
        }

        if (!$this->usersModel->save($data)) {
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
        if ($this->usersModel->delete($data)) {
            return json_encode('Data berhasil dihapus.');
        } else {
            header('HTTP/1.1 500 Internal server boboo');
            die('Gagal menyimpan data.');
        }
    }
}
