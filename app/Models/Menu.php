<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'tb_menu';
    protected $primaryKey = 'id_menu';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'id_mitra',
        'id_kategori',
        'nama_hidangan',
        'harga',
        'deskripsi',
        'status',
        'foto',
    ];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra', 'id_mitra');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
}
