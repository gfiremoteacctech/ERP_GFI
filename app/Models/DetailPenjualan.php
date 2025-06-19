<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;
    protected $table = 'penjualan_detail';
    protected $fillable = [
        'fid_penjualan',
        'fid_jenis_barang',
        'fid_barang',
        'fid_varian',
        'jumlah',
        'harga_satuan',
        'total',
        'keterangan',
         'created_by', 
        'updated_by',
    ];


    public $timestamp = false;

    public function penjualan(){
        return $this->belongsTo(Penjualan::class,'id_penjualan','id');
    }

    public function jenis(){
        return $this->belongsTo(Barang_jenis::class,'fid_jenis_barang', 'id');
    }
    public function variasi(){
        return $this->belongsTo(Barang_Varian::class,'fid_varian', 'id');
    }
    // public function product(){
    //     return $this->belongsTo(Product::class,'fid_barang', 'id');
    // }
    public function AliasBarang(){
		$penjualan = Penjualan::where('id', $this->fid_penjualan)->first();
		$group = $penjualan->fid_group;
		$alias = Barang_Alias::where('fid_barang', $this->fid_barang)->where('fid_group', $group)->first();
	
        return $alias;
    }
	
	public function productInfo(){
		return $this->hasOne(Product::class, 'id', 'fid_barang');
	}

    public function itemFaktur(){
        return $this->hasMany(DetailItemFaktur::class, 'id', 'fid_item');
    }

    
}
