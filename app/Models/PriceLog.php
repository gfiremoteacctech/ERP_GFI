<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceLog extends Model
{

    protected $table = 'price_log';
    protected $fillable = ['tanggal', 'fid_user', 'fid_barang', 'dari', 'ke', 'keterangan'];


    public $timestamp = false;

    public function productInfo(){
        return $this->hasOne(Product::class, 'id','fid_barang');
    }
    public function userInfo(){
        return $this->hasOne(User::class, 'id','fid_user');
    }

}
