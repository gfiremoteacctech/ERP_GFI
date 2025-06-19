<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang_jenis extends Model
{
    use HasFactory;
    protected $table = 'barang_jenis';
    protected $fillable = [
        'nama_jenis',
        ];


    public $timestamp = true;


    public function barang(){
        return $this->hasMany(Product::class, 'fid_jenis_barang','id');
    }
    public function penjualan(){
        return $this->hasMany(DetailPenjualan::class,'fid_jenis_barang','id');
    }

    public function varian(){
        return $this->hasMany(Barang_Varian::class, 'fid_jenis_barang','id');
    }

    public function product_supplier(){
        return $this->hasMany(ProductSuplier::class, 'fid_jenis_barang', 'id');
    }
    
    public function induk_kategori(){
        return $this->hasOne(Kategori_Indukan::class, 'id','fid_indukan');
    }

    public function Penjualan_Dikoreksi_Detail(){
      return $this->hasMany(PenjualanDikoreksiDetail::class, 'fid_jenis_barang', 'id');
    }

    public function Pengajuan_koreksi_detail(){
      return $this->hasMany(PengajuanKoreksiPenjualanDetail::class, 'fid_jenis_barang', 'id');
    }
}
