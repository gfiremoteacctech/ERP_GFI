<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\User_Role;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\DetailPembayaran;
use App\Models\GroupMember;
use App\Models\Product;
use App\Models\Pembelian;
use App\Models\PriceLog;
use App\Models\AlurKas;
use App\Models\Faktur_Pajak;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('logincek');
    }

    public function Dashboard(){
		$user = Auth()->user();
		$role = $user->role_admin->nama_role;
		$memberToko = GroupMember::where('fid_user', $user->id)->first();
		$product = Product::where('deleted', 0)->count();
		$priceLogs = PriceLog::orderBy('tanggal', 'DESC')->take(10)->get();
		//$penjualan =  
		if($memberToko){
			$penjualan = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->limit(10)->orderBy('tanggal','ASC')->get();
			$totalPenjualan = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->count();
			$totalPembelian = Pembelian::where('fid_group', $memberToko->fid_group)->where('batal', 0)->count();
			
			$kasKeluar= AlurKas::where('fid_group', $memberToko->fid_group)->where('jenis', '0')->where('deleted', 0)->sum('nominal');
			$kasMasuk = AlurKas::where('fid_group', $memberToko->fid_group)->where('jenis', '1')->where('deleted', 0)->sum('nominal');
			
			$sisaKas = $kasMasuk - $kasKeluar;

            $faktur = Faktur_Pajak::where('fid_group', $memberToko->fid_group)->get();
			
            $countfakturProses = Faktur_Pajak::where('fid_group', $memberToko->fid_group)->where('status', 'Diproses')->count();
			
		}else{
			$penjualan = Penjualan::whereNot('fid_group', 2)->where('batal', 0)->limit(10)->orderBy('tanggal','ASC')->take(20)->get();
			$totalPenjualan = Penjualan::where('batal', 0)->count();
			$totalPembelian = Pembelian::where('batal', 0)->count();
			
			$kasKeluar = AlurKas::where('jenis', '0')->whereNot('fid_group', 2)->where('deleted', 0)->sum('nominal');
			$kasMasuk = AlurKas::where('jenis', '1')->whereNot('fid_group', 2)->where('deleted', 0)->sum('nominal');
			
			$sisaKas = $kasMasuk - $kasKeluar;
            $faktur = Faktur_Pajak::where('fid_group', '2')->get();
            $countfakturProses = Faktur_Pajak::where('fid_group', '2')->where('status', 'Diproses')->count();
		}
		
		//dd($priceLogs);
        return view('dashboard.index-Dashboard', compact('penjualan', 'totalPenjualan', 'totalPembelian', 'product', 'priceLogs', 'sisaKas', 'faktur',
        'countfakturProses'));
    }

    public function pembelian(){
        return view('dashboard.purchase.pembelian');
    }
    public function create_purchase(){
        return view('dashboard.purchase.create_purchase');
    }
    public function edit_purchase(){
        return view('dashboard.purchase.edit_purchase');
    }

    public function Sales(){
        return view('dashboard.salse.index-sales');
    }

    public function create_Sales(){
        return view('dashboard.salse.createSales');
    }

    public function edit_sales(){
       return view('dashboard.salse.editSales');
    }

    public function product(){
        return view('dashboard.product.index-product');
    }

    public function aliasProduct(){
        return view('dashboard.product.aliasProduct');
    }

    public function jenisProduct(){
        return view('dashboard.product.jenisProduct');
    }

    public function create_product(){
        return view('dashboard.product.create-product');
    }

    public function edit_product(){
        return view('dashboard.product.edit-product');
    }


    public function delivery(){
        return view('dashboard.Delivery.delivery_status');
    }


    public function edit_customer(){
        return view ('dashboard.customer.edit_customer');
    }

    public function create_customer(){
        return view('dashboard.customer.create_customer');
    }



}
