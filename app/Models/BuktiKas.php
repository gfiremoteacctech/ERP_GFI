<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiKas extends Model
{

    protected $table = 'bukti_kas';
    protected $fillable = [
        'fid_alur_kas',
		'filename',
		'storage_link',
		'created_by',
		'updated_by',
		'deleted',
	];


    public $timestamp = true;
}
