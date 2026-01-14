<?php

namespace App\Models;

use CodeIgniter\Model;

class M_user extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'UserID';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array'; 
    protected $useSoftDeletes   = false; 

    protected $allowedFields    = [
        'Username', 'email', 'password', 'level', 'NamaLengkap', 'Alamat'];

    protected $useTimestamps = false; 
    protected $createdField  = 'created_at';

    protected $beforeInsert = ['setCreatedOnly'];

    protected function setCreatedOnly(array $data)
    {
        if (isset($data['data'])) {
            unset($data['data'][$this->updatedField]);
        }
        return $data;
    }

    public function getUserById($id)
    {
        return $this->db->table('user')
                        ->where('UserID', $id)
                        ->get()
                        ->getRow();
    }
}
