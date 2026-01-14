<?php

namespace App\Controllers;
use App\Models\M_album;
use App\Models\M_model;
use App\Models\M_guru;
use App\Models\PendaftaranalbumModel;
use App\Models\Universal\SemesterModel;
use App\Models\Universal\TahunModel;
use App\Models\Universal\SiswaModel;


class Album extends BaseController
{
    public function index()
    {
        $albumModel = new M_album;
        $userID = session()->get('UserID');
        $role   = session()->get('role');

        if ($role == '1') {
            $albums = $albumModel->getAllAlbum();
        } else {
            $albums = $albumModel->getAlbumByUser($userID);
        }

        return view('album/view', [
            'albums' => $albums
        ]);
    }

    public function store()
    {
        if (!session()->has('UserID')) {
            return redirect()->to('login');
        }

        $albumModel = new M_album();
        $albumModel->insert([
            'NamaAlbum' => $this->request->getPost('NamaAlbum'),
            'Deskripsi' => $this->request->getPost('Deskripsi'),
            'UserID'    => session()->get('UserID')
        ]);

        return redirect()->to('album');
    }

    public function delete($id)
    {
        $albumModel = new M_album;
        $albumModel->delete($id);
        return redirect()->to('album');
    }
}
