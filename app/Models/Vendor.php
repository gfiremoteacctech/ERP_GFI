<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'vendor';
    protected $fillable = ['name' ,'alamat', 'no_telphone'];


    public $timestamp = false;

    public function pembelian(){
        return $this->hasMany(Pembelian::class,'id_vendor','id');

    }
}
