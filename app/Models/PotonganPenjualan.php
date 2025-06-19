<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotonganPenjualan extends Model
{
    use HasFactory;
    protected $table = 'potongan_penjualan';
    protected $fillable = [
        'nominal',
        'fid_pembayaran',
        'fid_jenis_pembayaran',
		'updated_by',
		'created_by',
		'keterangan',
        ];


    public $timestamp = true;

    public function infoPembayaran(){
        return $this->belongsTo(Pembayaran::class, 'fid_pembayaran','id');
    }
    public function infoJenisPembayaran(){
        return $this->hasOne(MetodePembayaran::class,'id','fid_jenis_pembayaran');
    }
}
