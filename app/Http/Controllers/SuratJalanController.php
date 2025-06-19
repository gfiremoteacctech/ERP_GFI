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
use App\Models\DetailPembayaran;
use App\Models\DetailPengiriman;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\Pembelian;
use Illuminate\Support\Carbon;
use App\Models\User_Log;
use App\Models\User;
use App\Models\List_Item_Pengiriman;
use App\Models\Status_log_SJ;
use App\Models\DetailTerimaPengiriman;
use App\Models\List_Item_Penerimaan;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Format;
use PDF;

class SuratJalanController extends Controller
{
    public function listSuratJalan(Request $request, $id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);
        $sj = DetailPengiriman::where('fid_penjualan', $dec)->orderBy('updated_at', 'desc')->get();
        $idx = Penjualan::where('id', $dec)->first();

        $detailSj= DetailPengiriman::where('fid_penjualan', $dec)->first();
        if(isset($detailSj)){
            $detailBarang= List_Item_Pengiriman::where('fid_surat_jalan', $detailSj->id)->get();
            $memberToko = GroupMember::where('fid_user',  $detailSj->created_by)->first();
            $getRelation = $memberToko->group()->first();
            $kode = $getRelation->kode_invoice;
        }else{
            $detailBarang = [];
            $memberToko = GroupMember::where('fid_user',  $idx->created_by)->first();
            $getRelation = $memberToko->group()->first();
            $kode = $getRelation->kode_invoice;
        }
        
        return view('dashboard.Delivery.Suratjalan', compact('sj','idx','detailSj','detailBarang','kode'));
    }
    
    public function editSJ(Request $request, $id){
        $admin = Auth()->user()->id;
        //dd($id);
        $dec = decrypt($id);

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        $date = Carbon::now();
       //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        
        $detailSj= DetailPengiriman::where('id', $dec)->first();
        
        $getNoSj = $detailSj->no_surat_jalan;

        
        if(isset($detailSj)){
             $detailBarang= List_Item_Pengiriman::where('fid_surat_jalan', $detailSj->id)->get();
        }else{
             $detailBarang= [];
        }
       
        $idx = Penjualan::where('id', $dec)->first();

        return view('dashboard.Delivery.UpdateSuratjalan',  compact(
            'getNoSj',
            'detailSj',
            'detailBarang',
            'product',
            'group',
            'jenis_barang',
            'aliasProduct',
            'idx'
        ));
    }
    

    public function DropshiperSj(Request $request, $id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        $date = Carbon::now();
        
        $idx = Penjualan::where('id', $dec)->first();
        
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noSuratJalan = 'SJ/'.$kodeGroup.'/'.$y.'/'.$m.'/';

        $lastNoSj = DetailPengiriman::where('no_surat_jalan', 'LIKE', '%'.$noSuratJalan .'%')->OrderBy('no_surat_jalan', 'DESC')->first();

        if($lastNoSj){
            $lastSuratJalan = $lastNoSj->no_surat_jalan;
            $lastSuratJalan = explode('/',   $lastSuratJalan);

            $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan)-1]) + 1);
            $prefixSuratJalan =  $noSuratJalan.$d.'/'.$lastSuratJalan;
        }else{
            $prefixSuratJalan = $noSuratJalan.$d.'/'.'0001';

        }

        $getNoSj = $prefixSuratJalan;
        
        /*
        $detailSj= DetailPengiriman::where('fid_penjualan', $dec)->first();
        if(isset($detailSj)){
             $detailBarang= List_Item_Pengiriman::where('fid_surat_jalan', $detailSj->id)->get();
        }else{
             $detailBarang= [];
        }
        */
       
    

        return view('dashboard.Delivery.CreateDropshiper',  compact(
            'getNoSj',
            'product',
            'group',
            'jenis_barang',
            'aliasProduct',
            'idx'
        ));
    }

    public function postdropshiperSJ($id, Request $request){

        $admin = Auth()->user()->id;

        $dec = decrypt($id);
        $idx = Penjualan::where('id', $dec)->first();
        $detailPengiriman = New DetailPengiriman();
        $detailPengiriman->fid_penjualan = $idx->id;
        
        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Membuat Surat Jalan Dropship ";

        
       
        
    
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        
        $date = Carbon::now();
       //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noSuratJalan = 'SJ/'.$kodeGroup.'/'.$y.'/'.$m.'/';

        $lastNoSj = DetailPengiriman::where('no_surat_jalan', 'LIKE', '%'.$noSuratJalan .'%')->OrderBy('no_surat_jalan', 'DESC')->first();

        if($lastNoSj){
            $lastSuratJalan = $lastNoSj->no_surat_jalan;
            $lastSuratJalan = explode('/',   $lastSuratJalan);

            $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan)-1]) + 1);
            $prefixSuratJalan =  $noSuratJalan.$d.'/'.$lastSuratJalan;
        }else{
            $prefixSuratJalan = $noSuratJalan.$d.'/'.'0001';

        }

        $getNoSj = $prefixSuratJalan;
        
        $detailPengiriman-> no_surat_jalan = $getNoSj;
        
        
        $detailPengiriman-> tanggal_sj = $request->tanggal_sj;
        $detailPengiriman-> tanggal_kirim = $request->tanggal_kirim;
        $detailPengiriman-> tipe = $request->tipe;
        $detailPengiriman-> alamat = $request->alamat;
        $detailPengiriman-> keterangan = $request->keterangan;
        $detailPengiriman-> customer = $request->customer;
        $detailPengiriman-> no_telpon = $request->noTelp;
        $detailPengiriman-> pengiriman = $request->tipe;
        $detailPengiriman-> jenis_surat_jalan = $request->jenis_surat_jalan;
        if($detailPengiriman->pengiriman == "Dropshipper"){
            $detailPengiriman->pengirim_dropshipper = $request->nama_pengirim;
        }
        if($request->info_ekspedisi !== ""){
            $detailPengiriman->info_ekspedisi = $request->info_ekspedisi;
        }
        $detailPengiriman-> created_by = $admin;
        $detailPengiriman-> updated_by = $admin;

        //dd($request);
        if($detailPengiriman->save()){
             
               $listpengiriman = $request->input('itemPengiriman');
               foreach($listpengiriman as $itemPengiriman){
                // dd($itemPengiriman);

                
                $barang = Product::where('id',  $itemPengiriman['alias'])->first();

                   $listItem = New List_Item_Pengiriman();
                   $listItem->fid_surat_jalan = $detailPengiriman->id;
                   $listItem->fid_jenis_barang = $barang->fid_jenis_barang;
                   $listItem->fid_barang =   $itemPengiriman['alias']; //alias barang
                   $listItem->fid_varian = $itemPengiriman['variasi'];
                   $listItem->jumlah = $itemPengiriman['jumlah'];
                   $listItem->keterangan = $itemPengiriman['keterangan'];
                   $listItem->created_by = $admin;
                   $listItem->updated_by = $admin;

                   $listItem->save();
            }

            return redirect()->route('ListSuratJalan', encrypt($dec))->with('Success', 'Berhasil menambahkan data baru');
        }else{
            return redirect()->back()->with('Faild', 'Gagal Menabahkan data baru');
        }

    }

    public function postStatus(Request $request){

        $admin = Auth()->user()->id;
        $surat_jalan = DetailPengiriman::where('id',  $request->id)->first();

        $status_print = Status_log_SJ::where('fid_surat_jalan', $surat_jalan->id)->latest()->first();
        //dd($status_print->cetak_ke + 1);
        $status = new Status_log_SJ();
        $status->fid_surat_jalan = $surat_jalan->id;
        $status->tanggal_cetak = Carbon::now()->format('d-m-y');
        $status->user_cetak= $admin;
        if($status_print == null){
            $status->cetak_ke = 1;
        }else{
            $status->cetak_ke = $status_print->cetak_ke + 1;
        }

        $status->status = 'Sudah Di Print';
        //dd($status);
        $status->save();

        return response()->json([
            'status' => 1,
            'message' => 'berhasil',
        ]);
    }
    
    public function postUpdateSuratJalan(Request $request, $id){
        $admin = Auth()->user()->id;
        $dec = decrypt($id);
        
        $detailSj = DetailPengiriman::where('id', $dec)->first();
        //dd($dec, $detailSj);
        $detailSj->alamat = $request->alamat;
        $detailSj-> tanggal_sj = $request->tanggal_sj;
        $detailSj-> tanggal_kirim = $request->tanggal_kirim;
        $detailSj-> tipe = $request->tipe;
        $detailSj-> alamat = $request->alamat;
        $detailSj-> keterangan = $request->keterangan;
        $detailSj-> customer = $request->customer;
        $detailSj-> no_telpon = $request->noTelp;
        
        $detailSj-> pengiriman = $request->tipe;
        $detailSj-> jenis_surat_jalan = $request->jenis_surat_jalan;
        if($detailSj->pengiriman == "Dropshipper"){
            $detailSj->pengirim_dropshipper = $request->nama_pengirim;
        }
        if($detailSj->info_ekspedisi !== ""){
            $detailSj->info_ekspedisi = $request->info_ekspedisi;
        }
        $detailSj-> updated_by = $admin;
        
        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Revisi surat jalan -".$detailSj->no_surat_jalan;
        
        $listPengiriman = $request->itemPengiriman;
        
        foreach($listPengiriman as $li){
            if(isset($li['id'])){
                $entryKirim = List_Item_Pengiriman::where('id', $li['id'])->first();
                $entryKirim->jumlah = $li['jumlah'];
                $entryKirim->save();
            }else{
                
            }
        }
        //dd($request);
        
        $activity->save();
        
        $detailSj->save();
        
        return redirect()->route('ListSuratJalan', encrypt($detailSj->fid_penjualan));
        
    }

    public function updateDropshiperSj(Request $request, $id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        $date = Carbon::now();
       //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noSuratJalan = 'SJ/'.$kodeGroup.'/'.$y.'/'.$m.'/';

        $lastNoSj = DetailPengiriman::where('no_surat_jalan', 'LIKE', '%'.$noSuratJalan .'%')->OrderBy('no_surat_jalan', 'DESC')->first();

        if($lastNoSj){
            $lastSuratJalan = $lastNoSj->no_surat_jalan;
            $lastSuratJalan = explode('/',   $lastSuratJalan);

            $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan)-1]) + 1);
            $prefixSuratJalan =  $noSuratJalan.$d.'/'.$lastSuratJalan;
        }else{
            $prefixSuratJalan = $noSuratJalan.$d.'/'.'0001';

        }

        $getNoSj = $prefixSuratJalan;

        $detailSj= DetailPengiriman::where('fid_penjualan', $dec)->first();
        $detailBarang= List_Item_Pengiriman::where('fid_surat_jalan', $detailSj->id)->get();
        $idx = Penjualan::where('id', $dec)->first();

        return view('dashboard.Delivery.UpdateSuratjalan',  compact(
            'getNoSj',
            'detailSj',
            'detailBarang',
            'product',
            'group',
            'jenis_barang',
            'aliasProduct',
            'idx'
        ));

    }
    
    
    public function listSuratJalanPembelian(Request $request, $id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);
        $sj = DetailTerimaPengiriman::where('fid_pembelian', $dec)->orderBy('updated_at', 'desc')->get();
        $idx = Pembelian::where('id', $dec)->first();

        return view('dashboard.Delivery.MemoPengiriman', compact('sj','idx'));
    }
    
    public function memoPengiriman($id){

        $dec = decrypt($id);
        // $sales = ::findOrFail($dec);
		$sj = DetailTerimaPengiriman::findOrFail($dec);
        $admin = $sj->created_by;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->logo_toko;
        if(isset($group->logo_toko_alter)){
            $alterLogo = $group->logo_toko_alter;
        }
        $detail = List_Item_Penerimaan::where('fid_surat_jalan', $sj->id)->get();
        // $barang = DetailPenjualan::where('fid_penjualan', $sales->id)->get();

        if(isset($alterLogo)){
            return view('dashboard.part-lain.memoPenerimaan', compact('kodeGroup','detail','sj', 'alterLogo'));
        }else{
            return view('dashboard.part-lain.memoPenerimaan', compact('kodeGroup','detail','sj'));
        }
    }
    
    public function createMemoPengiriman($id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        $date = Carbon::now();
        
        $idx = Pembelian::where('id', $dec)->first();
        
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noSuratJalan = 'TRIAL/PO/SJ/'.$kodeGroup.'/'.$y.'/'.$m.'/';

        $lastNoSj = DetailTerimaPengiriman::where('no_surat_jalan', 'LIKE', '%'.$noSuratJalan .'%')->OrderBy('no_surat_jalan', 'DESC')->first();

        if($lastNoSj){
            $lastSuratJalan = $lastNoSj->no_surat_jalan;
            $lastSuratJalan = explode('/',   $lastSuratJalan);

            $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan)-1]) + 1);
            $prefixSuratJalan =  $noSuratJalan.$d.'/'.$lastSuratJalan;
        }else{
            $prefixSuratJalan = $noSuratJalan.$d.'/'.'0001';

        }

        $getNoSj = $prefixSuratJalan;
    
        return view('dashboard.Delivery.createMemoPengiriman',  compact(
            'getNoSj',
            'product',
            'group',
            'jenis_barang',
            'aliasProduct',
            'idx'
        ));
    }
    
    public function editMemoPengiriman($id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        $date = Carbon::now();
       //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noSuratJalan = 'TRIAL/PO/SJ/'.$kodeGroup.'/'.$y.'/'.$m.'/';

        $lastNoSj = DetailTerimaPengiriman::where('no_surat_jalan', 'LIKE', '%'.$noSuratJalan .'%')->OrderBy('no_surat_jalan', 'DESC')->first();

        if($lastNoSj){
            $lastSuratJalan = $lastNoSj->no_surat_jalan;
            $lastSuratJalan = explode('/',   $lastSuratJalan);

            $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan)-1]) + 1);
            $prefixSuratJalan =  $noSuratJalan.$d.'/'.$lastSuratJalan;
        }else{
            $prefixSuratJalan = $noSuratJalan.$d.'/'.'0001';

        }

        $getNoSj = $prefixSuratJalan;

        
       // dd($idx);
        $detailSj= DetailTerimaPengiriman::where('id', $dec)->first();
        $detailBarang= List_Item_Penerimaan::where('fid_surat_jalan', $detailSj->id)->get();
        $idx = Pembelian::where('id', $detailSj->fid_pembelian)->first();
        
        //dd($detailSj);
        
        return view('dashboard.Delivery.edit-memoPengiriman',  compact(
            'getNoSj',
            'detailSj',
            'detailBarang',
            'product',
            'group',
            'jenis_barang',
            'aliasProduct',
            'idx'
        ));

        //return view('dashboard.Delivery.edit-memoPengiriman', compact('sj','detail','infoPembelian'));
    }
}
