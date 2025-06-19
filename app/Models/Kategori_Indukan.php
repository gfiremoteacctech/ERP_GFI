<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori_Indukan extends Model
{
    use HasFactory;
    protected $table = 'barang_indukan_jenis';
    protected $fillable = [
        'nama_kategori',
        'coa',
        ];


    public $timestamp = true;


    public function anakKategori(){
        return $this->hasMany(Barang_jenis::class, 'id', 'fid_indukan');
    }
}
