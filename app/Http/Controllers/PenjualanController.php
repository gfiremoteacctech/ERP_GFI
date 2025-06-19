<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang_Alias;
use App\Models\Barang_jenis;
use App\Models\Barang_Varian;
use App\Models\GroupToko;
use App\Models\GroupMember;

class PenjualanController extends Controller
{

    public function __construct()
    {
        $this->middleware('logincek');
    }

    public function Sales(){
        return view('dashboard.salse.index-sales');
    }

    public function create_Sales(){
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $customer = Customer::all();
        $product = Product::all();
        $group = GroupToko::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();

        return view('dashboard.salse.createSales', compact(
            'customer',
            'product',
            'group',
            'aliasProduct'

        ));
    }


     public function CreateData(Request $request){
        $penjualan = new Penjualan();
        $penjualan->kode_penjualan = $request->kode_penjualan;
        $penjualan->id_customer = $request->id_customer;
        $penjualan->terms = $request->terms;
        $penjualan->total = $request->total;


        $penjualanDetail = new DetailPenjualan();
        $penjualanDetail->id_penjualan =  $penjualan->id;
        $penjualanDetail->id_product = $request->id_product;
        $penjualanDetail->qty = $request->qty;
        $penjualanDetail->unit_price = $request->unit_price;
        $penjualanDetail->discount = $request->discount;
        $penjualanDetail->tax = $request->tax;
        $penjualanDetail->amount = $request->amount;
        $penjualanDetail->description = $request->description;

        dd($penjualan, $penjualanDetail);
     }


     public function getVariasi(Request $request){
        $productAlias = $request->barang;
        return Barang_Varian::where('fid_barang', $productAlias)->get()->pluck('id','nama_varian');
     }


     public function edit_sales(){
        return view('dashboard.salse.editSales');
     }

     public function EditData(Request $request, $id){
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->kode_penjualan = $request->kode_penjualan;
        $penjualan->id_customer = $request->id_customer;
        $penjualan->terms = $request->terms;
        $penjualan->total = $request->total;


        $penjualanDetail = DetailPenjualan::where('id_penjualan', $penjualan->id);
        $penjualanDetail->id_penjualan =  $penjualan->id;
        $penjualanDetail->id_product = $request->id_product;
        $penjualanDetail->qty = $request->qty;
        $penjualanDetail->unit_price = $request->unit_price;
        $penjualanDetail->discount = $request->discount;
        $penjualanDetail->tax = $request->tax;
        $penjualanDetail->amount = $request->amount;
        $penjualanDetail->description = $request->description;

        dd($penjualan, $penjualanDetail);
     }
}
