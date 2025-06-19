<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'barang';
    protected $fillable = ['kode' ,'nama_barang','fid_jenis_barang','harga', 'produk_sendiri', 'harga_jual_terendah',
    'created_by','updated_by','approved','user_approved','tanggal_approved', 'gambar', 'berat', 'panjang_pack', 'lebar_pack', 'tinggi_pack', 'panjang', 'lebar', 'tinggi'];


    public $timestamp = true;

    public function detailpembelian(){
        return $this->hasMany(DetailPembelian::class,'id_product','id');
    }
    public function detailpenjualan(){
        return $this->hasMany(DetailPenjualan::class,'id_product','id');
    }
    
    public function jenisBrand(){
        return $this->belongsTo(Brand_Barang::class, 'fid_brand','id');
    }

    public function jenis(){
        return $this->belongsTo(Barang_jenis::class, 'fid_jenis_barang','id');
    }
    public function varian(){
        return $this->hasMany(Barang_Varian::class, 'fid_barang','id');
    }
    public function listVarian(){
        return $this->hasMany(Barang_Varian::class, 'fid_jenis_barang', 'fid_jenis_barang');
    }
    public function alias(){
        return $this->hasMany(Barang_Alias::class, 'fid_barang','id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_approved','id');
    }

    public function Penjualan_Dikoreksi_Detail(){
       return $this->hasMany(PenjualanDikoreksiDetail::class, 'fid_barang', 'id');
    }

    public function Pengajuan_koreksi_detail(){
       return $this->hasMany(PengajuanKoreksiPenjualanDetail::class, 'fid_barang', 'id');
    }
}
