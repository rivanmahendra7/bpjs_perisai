<?php

namespace App\Controllers;

use App\Models\User_groupModel;
use App\Models\UsersModel;

class Auth extends BaseController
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
        if (session('loggedIn')) {
            return redirect()->to('/home');
        } else {
            return redirect()->to('login');
        }
    }

    public function get_session()
    {
        $data = session()->get();
        return json_encode($data);
    }

    public function login()
    {
        $post = $this->request->getPost();
        if ($post) {
            $pwd = mySandi($post['password'], 'e');
            $model1 = $this->usersModel->where('username', $post['username'])->where('password', $pwd)->first();

            $model = [];
            // cek metode login
            if (!empty($model1)) {
                // cek metode1
                $model = $model1;
            } else {
                return $this->response->setStatusCode(401)->setJSON('Username / Password salah');
            }

            // login success
            $user['nama'] = $model['username'];
            $group = $this->user_groupModel->where('id', $model['user_group_id'])->first();
            $img = '';

            $date_now = date('Y-m-d');

            $data['id'] = $model['id'];
            $data['username'] = $model['username'];
            $data['id_user_group'] = $group['id'];
            $data['role'] = $group['privilege'];
            $data['photo'] = $img;
            $data['loggedIn'] = true;

            session()->set($data);
            return $this->response->setJSON(array('data' => 'ok'));
        } else {
            return view('login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
