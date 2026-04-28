<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    // 🔹 field yang boleh diisi
    protected $fillable = ['anggota_id', 'isi_aspirasi'];

    // 🔹 relasi ke anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}