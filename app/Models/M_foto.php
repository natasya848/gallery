<?php

namespace App\Models;
use CodeIgniter\Model;

class M_foto extends Model
{		
	protected $table      = 'foto';
	protected $primaryKey = 'FotoID';
	protected $allowedFields = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',
        'UserID'
    ];
	protected $useSoftDeletes = false;
	protected $useTimestamps = false;

	public function getFotoByAlbum($albumID)
    {
        return $this->where('AlbumID', $albumID)
                    ->orderBy('TanggalUnggah', 'DESC')
                    ->findAll();
    }
   }