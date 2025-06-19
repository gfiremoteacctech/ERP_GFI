<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetodePembayaranPembelian extends Model
{
    use HasFactory;
    protected $table = 'metode_pembayaran_pembelian';
    protected $fillable = [
        'nama_metode',
        'fid_group',
		'created_by',
		'updated_by',
		'deleted'
        ];


    public $timestamp = true;

    public function group(){
        return $this->belongsTo(GroupToko::class, 'fid_group', 'id');
    }
}
