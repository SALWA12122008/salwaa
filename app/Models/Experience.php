<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = ['posisi', 'deskripsi', 'tempat', 'tanggal_mulai', 'tanggal_selesai', 'masih_berjalan'];
}