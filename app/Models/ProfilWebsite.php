<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilWebsite extends Model
{
    protected $fillable = ['nama', 'alamat', 'email', 'deskripsi', 'logo'];
}
