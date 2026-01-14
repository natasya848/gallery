<?php

namespace App\Models;

use CodeIgniter\Model;

class M_album extends Model
{
    protected $table = 'album';
    protected $primaryKey = 'AlbumID';
    protected $allowedFields = ['NamaAlbum', 'Deskripsi', 'TanggalDibuat', 'UserID'];
    public $timestamps = true;

    public function getAllAlbum()
    {
        return $this->select('album.*, COUNT(foto.FotoID) as total_foto, MAX(foto.LokasiFile) as cover')
                    ->join('foto', 'foto.AlbumID = album.AlbumID', 'left')
                    ->groupBy('album.AlbumID')
                    ->findAll();
    }

    public function getAlbumByUser($userID)
    {
        return $this->select('album.*, COUNT(foto.FotoID) as total_foto, MAX(foto.LokasiFile) as cover')
                    ->join('foto', 'foto.AlbumID = album.AlbumID', 'left')
                    ->where('album.UserID', $userID)
                    ->groupBy('album.AlbumID')
                    ->findAll();
    }
}
