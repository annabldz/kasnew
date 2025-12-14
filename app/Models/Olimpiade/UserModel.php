<?php

namespace App\Models\Olimpiade;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id_user';
    protected $allowedFields = [
        'username', 'password', 'nama', 'level', 'foto', 'status_delete',
        'created_at', 'updated_at', 'deleted_at'
    ];
}
