<?php

namespace App\Controllers;

use App\Models\M_user;
use CodeIgniter\HTTP\RedirectResponse;

class Register extends BaseController
{
    public function index()
    {
        return view('register');
    }

    public function aksi_register()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'username'      => 'required',
            'email'         => 'required',
            'password'      => 'required',
            'nama_lengkap'  => 'required',
            'alamat'        => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $M_user = new M_user();

        $data = [
            'Username'    => $this->request->getPost('username'),
            'email'       => $this->request->getPost('email'),
            'password'    => md5($this->request->getPost('password')),
            'NamaLengkap' => $this->request->getPost('nama_lengkap'),
            'Alamat'      => $this->request->getPost('alamat'),
            'level'       => 2, 
        ];

        $M_user->insert($data);

        return redirect()->to(base_url('login'))
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

}