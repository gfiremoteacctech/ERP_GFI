<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSuplier extends Model
{
    use HasFactory;
    protected $table = 'product_supplier';
    protected $guarded = [];

    public $timestamps = true;

    public function jenis_barang(){
        return $this->belongsTo(Barang_jenis::class, 'fid_jenis_barang', 'id');

    }

    public function supplier(){
        return $this->belongsTo(Supplier::class, 'fid_supplier', 'id');
    }



}
