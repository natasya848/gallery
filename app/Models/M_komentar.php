<?php

namespace App\Models;

use CodeIgniter\Model;

class M_komentar extends Model
{
    protected $table      = 'komentarfoto';
    protected $primaryKey = 'KomentarID';
    protected $allowedFields = ['FotoID', 'UserID', 'IsiKomentar', 'TanggalKomentar'];
    protected $useSoftDeletes = false;
    protected $useTimestamps = false;

}
