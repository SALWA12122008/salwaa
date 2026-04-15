<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $table = 'about';
    protected $fillable = ['nama', 'deskripsi', 'tempat_lahir', 'tanggal_lahir'];
}