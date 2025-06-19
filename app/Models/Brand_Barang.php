<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand_Barang extends Model
{
    protected $table = 'brand_barang';
    protected $fillable = ['brand' ,'kode_brand','created_by','updated_by', 'deleted'];
    
}