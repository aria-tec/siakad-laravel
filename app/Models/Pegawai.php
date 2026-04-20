<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'pegawai';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array
     */
    protected $fillable = [
        'nip',
        'nama',
        'jenis_pegawai',
        'status_kepegawaian',
        'unit_kerja',
    ];

    /**
     * Primary key dari tabel ini. 
     * (Opsional: Laravel secara default sudah menganggap 'id' sebagai primary key)
     */
    protected $primaryKey = 'id';
}