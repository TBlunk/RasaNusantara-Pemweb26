<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    use HasFactory;

    protected $table = 'tb_mitra';
    protected $primaryKey = 'id_mitra';
    public $incrementing = true;
    public $timestamps = false;

    public function menu()
    {
        return $this->hasMany(Menu::class, 'id_mitra', 'id_mitra');
    }
}
