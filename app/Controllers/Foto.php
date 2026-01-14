<?php

namespace App\Controllers;

use App\Models\M_foto;
use App\Models\M_album;
use App\Models\M_like;
use App\Models\M_komentar;
use CodeIgniter\API\ResponseTrait;

class Foto extends BaseController
{
    public function index($albumId)
    {
        $fotoModel  = new M_foto();
        $albumModel = new M_album();
        $likeModel = new M_like();
        $komentarModel = new M_komentar();

        $fotos = $fotoModel->getFotoByAlbum($albumId);

        // Add like and comment counts to each photo
        foreach ($fotos as &$foto) {
            $foto['like_count'] = $likeModel->where('FotoID', $foto['FotoID'])->countAllResults();
            $foto['comment_count'] = $komentarModel->where('FotoID', $foto['FotoID'])->countAllResults();
        }

        $data = [
            'album' => $albumModel->find($albumId),
            'foto'  => $fotos
        ];

        return view('foto/view', $data);
    }

    public function create($albumId)
    {
        return view('foto/create', [
            'albumId' => $albumId
        ]);
    }

    public function store()
    {
        $fotoModel = new M_foto();
        $userId = session()->get('UserID');

        if (!$userId) {
            return redirect()->back()->with('error', 'Session user tidak valid');
        }

        $json = $this->request->getPost('foto_bukti_data');
        if (!$json) {
            return redirect()->back()->with('error', 'Tidak ada foto');
        }

        $images = json_decode($json, true);
        if (!is_array($images)) {
            return redirect()->back()->with('error', 'Data foto rusak');
        }

        if (!is_dir(FCPATH . 'uploads')) {
            mkdir(FCPATH . 'uploads', 0777, true);
        }

        foreach ($images as $img) {
            if (!isset($img['dataUrl'])) continue;

            [, $content] = explode(',', $img['dataUrl'], 2);
            $imageData = base64_decode($content, true);
            if ($imageData === false) continue;

            $filename = 'uploads/' . uniqid('foto_') . '.jpg';

            if (file_put_contents(FCPATH . $filename, $imageData) === false) {
                continue;
            }

            $fotoModel->insert([
                'JudulFoto'     => $this->request->getPost('JudulFoto'),
                'DeskripsiFoto' => $this->request->getPost('DeskripsiFoto'),
                'LokasiFile'    => $filename,
                'AlbumID'       => $this->request->getPost('AlbumID'),
                'UserID'        => $userId,
                'TanggalKomentarUnggah' => date('Y-m-d')
            ]);
        }

        return redirect()->back()->with('success', 'Foto berhasil diupload');
    }

    public function detail($fotoID)
    {
        $fotoModel = new M_foto();
        $likeModel = new M_like();
        $komentarModel = new M_komentar();

        $foto = $fotoModel->find($fotoID);
        if (!$foto) {
            return $this->response->setJSON(['error' => 'Foto tidak ditemukan']);
        }

        $likeCount = $likeModel->where('FotoID', $fotoID)->countAllResults();

        $komentar = $komentarModel
            ->select('komentarfoto.KomentarID, komentarfoto.IsiKomentar, user.username')
            ->join('user', 'user.UserID = komentarfoto.UserID')
            ->where('FotoID', $fotoID)
            ->orderBy('KomentarID', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'foto'       => base_url($foto['LokasiFile']),
            'like_count' => $likeCount,
            'komentar'   => array_map(fn($k) => [
                'id'       => $k['KomentarID'],
                'username' => $k['username'],
                'isi'      => $k['IsiKomentar']
            ], $komentar)
        ]);
    }

    public function like()
    {
        $userId = session()->get('UserID');
        if (!$userId) {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }

        $data = $this->request->getJSON(true);
        $fotoID = $data['foto_id'] ?? null;

        if (!$fotoID) {
            return $this->response->setJSON(['error' => 'FotoID kosong']);
        }

        $likeModel = new M_like();

        $exist = $likeModel
            ->where('FotoID', $fotoID)
            ->where('UserID', $userId)
            ->first();

        if ($exist) {
            $likeModel->delete($exist['LikeID']);
        } else {
            $likeModel->insert([
                'FotoID' => $fotoID,
                'UserID' => $userId
            ]);
        }

        $total = $likeModel->where('FotoID', $fotoID)->countAllResults();

        return $this->response->setJSON([
            'like_count' => $total
        ]);
    }

    public function komentar()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['foto_id']) || empty($data['isi'])) {
            return $this->response->setJSON([
                'status' => false,
                'komentar' => []
            ]);
        }

        $komentarModel = new M_komentar();

        $komentarModel->insert([
            'FotoID' => $data['foto_id'],
            'UserID' => session()->get('UserID'),
            'IsiKomentar' => $data['isi'],
            'TanggalKomentar' => date('Y-m-d H:i:s')
        ]);

        $komentar = $komentarModel
            ->select('komentarfoto.KomentarID, komentarfoto.IsiKomentar, user.username')
            ->join('user', 'user.UserID = komentarfoto.UserID')
            ->where('FotoID', $data['foto_id'])
            ->orderBy('KomentarID', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'komentar' => array_map(fn($k) => [
                'id'       => $k['KomentarID'],
                'username' => $k['username'],
                'isi'      => $k['IsiKomentar']
            ], $komentar)
        ]);
    }

    public function deleteKomentar()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['KomentarID'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Komentar ID kosong'
            ]);
        }

        $komentarModel = new M_komentar();

        $komentar = $komentarModel->find($data['KomentarID']);
        if (!$komentar) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Komentar tidak ditemukan'
            ]);
        }

        // Check if user owns the comment
        if ($komentar['UserID'] != session()->get('UserID')) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Tidak memiliki izin'
            ]);
        }

        if ($komentarModel->delete($data['KomentarID'])) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Komentar berhasil dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Gagal menghapus komentar'
            ]);
        }
    }

    public function delete($id)
    {
        $fotoModel = new M_foto();
        $foto = $fotoModel->find($id);

        if (!$foto) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan');
        }

        // Check if user owns the photo
        if ($foto['UserID'] != session()->get('UserID')) {
            return redirect()->back()->with('error', 'Tidak memiliki izin');
        }

        // Delete the file
        if (file_exists(FCPATH . $foto['LokasiFile'])) {
            unlink(FCPATH . $foto['LokasiFile']);
        }

        $fotoModel->delete($id);
        return redirect()->back()->with('success', 'Foto berhasil dihapus');
    }
/*  */
}
