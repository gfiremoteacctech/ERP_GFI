<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status_log_refund extends Model
{
    use HasFactory;

    protected $table = 'status_log_refund';
    protected $fillable = [
       'fid_refund',
       'tanggal_cetak',
       'user_cetak',
       'cetak_ke',
       'status'
    ];
    
    public $timestamp = true;
}