<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class List_Item_Penerimaan extends Model
{
    use HasFactory;
    protected $table = 'list_item_pengiriman_pembelian';
    protected $guarded  = [];
    public $timestamp = true;

    public function penerimaan(){
        return $this->belongsTo(DetailTerimaPengiriman::class, 'fid_surat_jalan', 'id');
    }

    public function jenisBarang(){
        return $this->belongsTo(Barang_jenis::class, 'fid_jenis_barang','id');
    }

     public function AliasBarang(){
		$pembelian = Pembelian::where('id', $this->penerimaan->fid_pembelian)->first();
		$group = $pembelian->fid_group;
		$alias = Barang_Alias::where('fid_barang', $this->fid_barang)->where('fid_group', $group)->first();
	
        return $alias;
    }

    public function Varian(){
        return $this->belongsTo(Barang_Varian::class,'fid_varian','id');
    }
    
    public function productInfo(){
		return $this->hasOne(Product::class, 'id', 'fid_barang');
	}
}
