<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanDikoreksiDetail extends Model
{
    use HasFactory;
    protected $table = 'penjualan_dikoreksi_detail';
    protected $guarded = [];


    public function PenjualanDikoreksi(){
      return $this->belongsTo(PenjualanDikoreksi::class, 'fid_penjualan_dikoreksi', 'id');
    }

    public function JenisBarang(){
       return $this->belongsTo(Barang_jenis::class, 'fid_jenis_barang', 'id');
    }

    public function Barang(){
       return $this->belongsTo(Product::class, 'fid_barang', 'id');
    }

    public function varian(){
       return $this->belongsTo(Barang_Varian::class, 'fid_varian', 'id');
    }

    public function admin(){
       return $this->belongsTo(User::class, 'created_by', 'id');
    }
}

