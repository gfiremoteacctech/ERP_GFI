<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanKoreksiPenjualanDetail extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_koreksi_penjualan_detail';
    protected $guarded = [];

    public function KoreksiPenjualan(){
       return $this->belongsTo(PengajuanKoreksiPenjualan::class, 'fid_koreksi_penjualan', 'id');

    }

    public function JenisBarang(){
      return  $this->belongsTo(Barang_jenis::class, 'fid_jenis_barang', 'id');
    }

    public function Barang(){
      return  $this->belongsTo(Product::class, 'fid_barang', 'id');
    }

    public function VarianBarang(){
      return  $this->belongsTo(Barang_Varian::class, 'fid_varian', 'id');
    }

    public function Admin(){
      return  $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function AliasBarang(){
		$revisi = PengajuanKoreksiPenjualan::where('id', $this->fid_koreksi_penjualan)->first();
		$group = $revisi->fid_group;
		$alias = Barang_Alias::where('fid_barang', $this->fid_barang)->where('fid_group', $group)->first();
	
        return $alias;
    }

    
}
