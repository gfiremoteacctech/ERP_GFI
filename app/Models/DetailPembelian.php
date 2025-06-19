<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    use HasFactory;
    protected $table = 'pembelian_detail';
    protected $fillable = [
        'fid_pembelian' ,
        'fid_jenis_barang',
        'fid_barang',
        'fid_varian',
        'jumlah',
        'harga_satuan',
        'total',
        'keterangan',
    ];


    public $timestamp = false;

    public function pembelian(){
        return $this->belongsTo(Pembelian::class,'fid_pembelian','id');

    }
    public function productInfo(){
		return $this->hasOne(Product::class, 'id', 'fid_barang');
	}
    public function jenis(){
        return $this->belongsTo(Barang_jenis::class,'fid_jenis_barang', 'id');
    }
    public function variasi(){
        return $this->belongsTo(Barang_Varian::class,'fid_varian', 'id');
    }
    
	public function AliasBarang(){
		$pembelian = Pembelian::where('id', $this->fid_pembelian)->first();
		$group = $pembelian->fid_group;
		$alias = Barang_Alias::where('fid_barang', $this->fid_barang)->where('fid_group', $group)->first();
	
        return $alias;
    }
}
