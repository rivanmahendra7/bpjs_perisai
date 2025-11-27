<?php

namespace App\Controllers;

use App\Models\User_groupModel;
use App\Models\UsersModel;

class Profil extends BaseController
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
        $data['data'] = $this->usersModel->select('users.img, users.username, user_group.privilege')->join('user_group', 'users.user_group_id = user_group.id', 'left')->find(session('id'));
        $data['title'] = 'Profil';
        $data['js'] = 'profil.js';
        return view('profil', $data);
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
}
