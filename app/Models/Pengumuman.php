<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumen'; // ← sesuaikan dengan nama tabel di database kamu

    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
    ];
}
