<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang_Varian extends Model
{
    use HasFactory;
    protected $table = 'barang_varian';
    protected $fillable = [
        'fid_jenis_barang',
        'nama_varian',
        ];


    public $timestamp = true;

    public function jenis_barang(){
        return $this->belongsTo(Barang_jenis::class, 'fid_jenis_barang','id');
    }
    public function penjualan(){
        return $this->hasMany(DetailPenjualan::class,'fid_varian','id');
    }
    public function infoCreator(){
        return $this->hasOne(User::class,'id', 'created_by');
    }
    
    public function infoEditor(){
        return $this->hasOne(User::class,'id', 'updated_by');
    }

    public function pengajuan_Koreksi_detail(){
       return $this->hasMany(PengajuanKoreksiPenjualanDetail::class, 'fid_varian', 'id');
    }

    public function Penjualan_dikoreksi_detail(){
       return $this->hasMany(PenjualanDikoreksiDetail::class, 'fid_varian', 'id');
    }
}
