<?php

namespace App\Models;

use CodeIgniter\Model;

class M_like extends Model
{
    protected $table            = 'like_foto';
    protected $primaryKey       = 'LikeID';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['FotoID', 'UserID', 'TanggalLike'];

    protected $useTimestamps = false;
    protected $createdField  = 'TanggalLike';
    protected $updatedField  = null;

    protected $beforeInsert = ['setCreatedOnly'];

    protected function setCreatedOnly(array $data)
    {
        if (isset($data['data'])) {
            unset($data['data'][$this->updatedField]);
        }
        return $data;
    }

}
