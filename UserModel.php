<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    protected $table = 'user';

    protected $primaryKey = 'id';
    protected $fillable = [
        'username',
        'nama_depan',
        'nama_belakang',
        'email',
        'email_diverifikasi_pada',
        'password'
    ];
}
