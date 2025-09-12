<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembayaran extends Model
{
    use HasFactory;
    protected $table = 'penjualan_pembayaran';
    protected $guarded = [];

    public $timestamp = true;
    
    public function pemeriksa(){
        return $this->belongsTo(User::class,'diperiksa','id');
    }
    
    public function pelapor(){
        return $this->belongsTo(User::class,'created_by','id');
    }

    public function penjualan(){
        return $this->belongsTo(Penjualan::class,'fid_penjualan', 'id');
    }
	
	public function namaPembayaran(){
		return $this->hasOne(MetodePembayaran::class,'id','type_pembayaran');
	}
	
}
