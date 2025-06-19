<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailItemFaktur extends Model
{
    use HasFactory;

    protected $table = 'detail_item_faktur';
    protected $guarded = [];

    public function faktur(){
        return $this->belongsTo(Faktur_Pajak::class, 'fid_faktur_pajak', 'id');
    }


    public function Items(){
        return $this->belongsTo(DetailPenjualan::class, 'fid_item', 'id');
    }

    public function user_create(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function user_update(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
    public function AliasBarang(){
		$faktur = Faktur_Pajak::where('id', $this->fid_faktur_pajak)->first();
		$group = $faktur->fid_group;
		$alias = Barang_Alias::where('fid_barang', $this->fid_item)->where('fid_group', $group)->first();
	
        return $alias;
    }
}
