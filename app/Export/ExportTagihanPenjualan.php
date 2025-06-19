<?php

namespace App\Export;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\MetodePembayaran;
use App\Models\User;
use App\Models\User_Role;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\PotonganPenjualan;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use App\Models\User_log;
use App\Models\AlurKas;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\DetailPenjualan;
use App\Models\Product;
use App\Models\Barang_Alias;

class ExportTagihanPenjualan implements FromView
{
    protected $listPenjualan;

    public function __construct($listPenjualan)
    {
        $this->listPenjualan = $listPenjualan;
    }
    
    public function view(): View
    {
        $listPenjualan = $this->listPenjualan;
        return view('excell-view.tagihan-penjualan', compact('listPenjualan'));
    }
}