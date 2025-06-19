<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembayaranPembelian extends Model
{
    use HasFactory;
    protected $table = 'pembelian_pembayaran';
    protected $fillable = [
        'fid_pembelian',
        'tanggal',
        'type_pembayaran',
        'total',
        'total_ppn',
        'total_bayar',
        'keterangan',
        'diperiksa',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    ];
	
	public function namaPembayaran(){
		return $this->hasOne(MetodePembayaranPembelian::class,'id','type_pembayaran');
	}
}
