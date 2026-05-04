<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    // 🔹 ini harus di luar function
    protected $fillable = ['nama', 'nim', 'jurusan', 'email', 'password'];

    // 🔹 relasi ke aspirasi
    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class);
    }
}
