<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengiriman extends Model
{
    use HasFactory;
    protected $table = 'penjualan_pengiriman';
    protected $guarded  =[];

    public function SO(){
        return $this->belongsTo(Penjualan::class, 'fid_penjualan', 'id');
    }

    public function Admin(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function ItemPengiriman(){
        return $this->hasMany(List_Item_Penerimaan::class, 'fid_surat_jalan', 'id');
    }


}
