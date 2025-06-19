<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Barang_Alias;
use App\Models\Barang_jenis;
use App\Models\Barang_Varian;
use App\Models\Brand_Barang;
use App\Models\GroupMember;
use App\Models\GroupToko;
use Illuminate\Support\Carbon;
use App\Models\User_Log;
use App\Models\PriceLog;
use App\Models\DetailPenjualan;
use App\Models\DetailPembelian;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportProduct;
use GuzzleHttp\Client ;
use App\Services\ZenzivaService;
use App\Models\DetailPengiriman;
use App\Models\List_Item_Pengiriman;
use Illuminate\Support\Facades\Log;


class ProductController extends Controller
{
    protected $client;
    protected $userKey;
    protected $passKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->userKey = env('ZENZIVA_USERKEY','98921a34664e');
        $this->passKey = env('ZENZIVA_PASSKEY','5d2ac9f0747cd1d5b3bbb06d');
        $this->middleware('logincek');
    }

    //product
    public function product(){

        $product = Product::where('approved', '1')->get();
        $product_not_approved = Product::where('approved','0')->get();
        $variasi = Barang_Varian::all();
        $jenis_barang = Barang_jenis::all();
        $daftarBrand = Brand_Barang::all();
        // $var = Barang_Varian::where('id', $variasi['id'])->first();
        // dd($var);
        $role = Auth()->user()->role_admin->nama_role;
        
        if($role == 'Developer' || $role == 'Director' || $role == 'Finance'){
            $productNonModal = Product::where('approved', '1')->whereNot('fid_jenis_barang', 6)->where('harga_beli', 0)->get();
            return view('dashboard.product.index-product', compact('product','variasi','jenis_barang','product_not_approved','daftarBrand', 'productNonModal'));
        }else{
            return view('dashboard.product.index-product', compact('product','variasi','jenis_barang','product_not_approved','daftarBrand'));
        }
        
    }

    public function create_product(){
        $jenis_barang = Barang_jenis::all();
        $brands = Brand_Barang::where('deleted', '0')->get();
        return view('dashboard.product.create-product', compact('jenis_barang', 'brands'));
    }


    public function CreateProduct(Request $request){
        $user = Auth()->user()->id;
        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Menambahkan data Master Barang ".$request->log;
    
        $request->validate([
            'nama_barang' => 'required',
            'fid_jenis_barang' => 'required',
            'fid_brand' => 'required',
            'harga' => 'required',
        ]);
    
        $barang = new Product();
    
        $brandInfo = Brand_Barang::where('id', $request->fid_brand)->first();
    
        // Mendapatkan produk terakhir untuk merek tertentu
        $lastBrandProduct = Product::where('kode','LIKE', '%'.$brandInfo->kode_brand.'%')->orderBy('kode', 'DESC')->first();
    
        // Inisialisasi nomor kode baru
        $newKodeNumber = 1;
    
        // Jika ada produk sebelumnya dengan merek yang sama
        if ($lastBrandProduct) {
            // Mendapatkan nomor kode terakhir
            $lastKode = explode($brandInfo->kode_brand.'-', $lastBrandProduct->kode);
            $lastKodeNumber = intval($lastKode[1]);
    
            // Menetapkan nomor kode baru dengan menambahkan 1 ke nomor kode terakhir
            $newKodeNumber = $lastKodeNumber + 1;
        }
    
        // Membuat kode baru dengan nomor kode yang telah ditentukan
        $newKode = $brandInfo->kode_brand.'-'.sprintf("%05d", $newKodeNumber);
    
        // Memeriksa apakah kode yang baru sudah ada di dalam basis data
        while (Product::where('kode', $newKode)->exists()) {
            // Jika kode sudah ada, tambahkan 1 lagi ke nomor kode dan buat kode baru
            $newKodeNumber++;
            $newKode = $brandInfo->kode_brand.'-'.sprintf("%05d", $newKodeNumber);
        }
    
        // Mengisi atribut-atribut barang dengan data dari request
        $barang->fid_brand = $request->fid_brand;
        $barang->kode = $newKode;
        $barang->nama_barang = $request->nama_barang;
        $barang->fid_jenis_barang = $request->fid_jenis_barang;
        $barang->harga = $request->harga;
        $barang->harga_jual_terendah = $request->harga_jual_terendah > 0 ? $request->harga_jual_terendah : $request->harga;
    
        // Memeriksa dan menetapkan atribut-atribut opsional barang jika tersedia
        if ($request->has('gambar')) {
            $barang->gambar = $request->gambar;
        }
        if ($request->has('harga_beli')) {
            $barang->harga_beli = $request->harga_beli;
        }
        if ($request->has('berat')) {
            $barang->berat = $request->berat;
        }
        if ($request->has('panjang_pack')) {
            $barang->panjang_pack = $request->panjang_pack;
        }
        if ($request->has('lebar_pack')) {
            $barang->lebar_pack = $request->lebar_pack;
        }
        if ($request->has('tinggi_pack')) {
            $barang->tinggi_pack = $request->tinggi_pack;
        }
        if ($request->has('panjang')) {
            $barang->panjang = $request->panjang;
        }
        if ($request->has('lebar')) {
            $barang->lebar = $request->lebar;
        }
        if ($request->has('tinggi')) {
            $barang->tinggi = $request->tinggi;
        }
    
        // Menetapkan atribut lainnya dari request
        $barang->produk_sendiri = $request->produk_sendiri;
        $barang->approved = false;
        $barang->created_by = $user;
        $barang->updated_by = $user;
    
        // Menyimpan data barang ke dalam basis data
        if ($barang->save()) {
            $activity->save();
            return redirect()->route('product')->with('Success', 'Berhasil menambahkan data baru');
        } else {
            return redirect()->back()->with('Failed', 'Gagal menambahkan data barang');
        }
    }

    public function CreateProductInSales(Request $request){
        // dd($request);
        $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        $activity->log = "Menambahkan data Product".$request->log;

        $barang = new Product();
        $barang->kode = $request->kode;
        $barang->nama_barang = $request->nama_barang;
        $barang->fid_jenis_barang = $request->fid_jenis_barang;
        $barang->harga = $request->harga;
		if($request->$harga_jual_terendah > 0 ){
			$barang->harga_jual_terendah = $request->harga_jual_terendah;
		}else{
			$barang->harga_jual_terendah = $request->harga;
		}
        $barang->produk_sendiri = $request->produk_sendiri;
        $barang->approved = false;
        $barang->created_by = $user;
        $barang->updated_by= $user;

        // dd($barang);
        $barang->save();
        $activity->save();
        return response()->json([
            'success'=> 1,
            'data' => $barang,
            'message' => 'data berhasil di tambahkan'
        ]);
    }

    public function sendMessage(Request $request)
    {
        try{

            $user = Auth()->user();
            $user_group = GroupMember::where('fid_user', $user->id)->first()->fid_group;

            $group = GroupToko::where('id', $user_group)->first();
            $to = $request->nomer;

            $message = "Permintaan Approval Product Baru ERP";
            $message .= "Nama Barang: {$request->name}\n";
            $message .= "Group : {$group->nama_toko} - {$user->nama}\n";

            // Debug pesan yang dikirim
            Log::info("Pesan yang dikirim: " . $message);

            Log::info("Payload ke Zenziva", [
                'userkey' => $this->userKey,
                'passkey' => $this->passKey,
                'to' => $to,
                'message' => $message
            ]);

            $payload = [
                'userkey' => $this->userKey,
                'passkey' => $this->passKey,
                'to' => $to,
                'message' => $message
            ];
                Log::info("Payload JSON ke Zenziva:", $payload);
            $response = $this->client->post('https://console.zenziva.net/wareguler/api/sendWA/', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'body' => json_encode($payload)
            ]);

            $result = json_decode($response->getBody(), true);

            // Debug response dari Zenziva
            Log::info("Response Zenziva: ", $result);

            return response()->json([
                'success' => 'Permintaan barang berhasil dibuat dan pesan terkirim.',
                'data' => $message,
                'response' => $result
            ], 200);
        }catch(\Exception $e){
            return response()->json(['error' => $e->getMessage()], 500);
        }

    }

    public function approvedProduct(Request $request,$id){
        $user = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Melakukan Approval Master Barang".$request->log;

        $product = Product::find($id);
        $product->approved = true;
        $product->user_approved = $user;
        $product->tanggal_approved = Carbon::now()->toDateTimeString();

        $product->save();
        $activity->save();
        return response()->json(['success' => 1, 'data' => $product]);
    }

    public function edit_product($id){
        $dec = decrypt($id);
        $barang = Product::findOrFail($dec);
        $jenis_barang = Barang_jenis::all();
        return view('dashboard.product.edit-product', compact('jenis_barang', 'barang'));
    }

    public function UpdateProduct(Request $request, $id){

        $user = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Mengubah data Master Barang".$request->log;

        $request->validate([
            'kode' => 'required',
            'nama_barang' => 'required',
            'fid_jenis_barang' => 'required',
            'harga' => 'required',

        ]);

        $dec = decrypt($id);
        $barang = Product::findOrFail($dec);
        $barang->kode = $request->kode;
        $barang->nama_barang = $request->nama_barang;
        $barang->fid_jenis_barang = $request->fid_jenis_barang;

		if($barang->harga !== $request->harga){
			$priceLog = new PriceLog();
			$priceLog->fid_barang = $barang->id;
			$priceLog->fid_user = $user;
			$priceLog->dari = $barang->harga;
			$priceLog->ke = $request->harga;
			$priceLog->keterangan = "perubahan harga barang ( price list ) ";
			$priceLog->tanggal = \Carbon\Carbon::now();
			$priceLog->save();
		}

		if($barang->harga_jual_terendah !== $request->harga_jual_terendah){
			$priceLog = new PriceLog();
			$priceLog->fid_barang = $barang->id;
			$priceLog->fid_user = $user;
			if(isset($barang->harga_jual_terendah)){

			}else{
				$barang->harga_jual_terendah = 0;
			}
			$priceLog->dari = $barang->harga_jual_terendah;
			$priceLog->ke = $request->harga_jual_terendah;
			$priceLog->keterangan = "perubahan harga jual terendah ";
			$priceLog->tanggal = \Carbon\Carbon::now();
			$priceLog->save();
		}


        $barang->harga = $request->harga;
		if($request->harga_jual_terendah > 0 ){
			$barang->harga_jual_terendah = $request->harga_jual_terendah;
		}else{
			$barang->harga_jual_terendah = $request->harga;
		}
		
		if($request->has('gambar')){
		    $barang->gambar = $request->gambar;
		}
		if($request->has('berat')){
		    $barang->berat = $request->berat;
		}
		if($request->has('panjang_pack')){
		    $barang->panjang_pack = $request->panjang_pack;
		}
		if($request->has('lebar_pack')){
		    $barang->lebar_pack = $request->lebar_pack;
		}
		if($request->has('tinggi_pack')){
		    $barang->tinggi_pack = $request->tinggi_pack;
		}
		if($request->has('panjang')){
		    $barang->panjang = $request->panjang;
		}
		if($request->has('lebar')){
		    $barang->lebar = $request->lebar;
		}
		if($request->has('tinggi')){
		    $barang->tinggi = $request->tinggi;
		}
		
        //$barang->produk_sendiri = true;
        $barang->created_by = $user;
        $barang->updated_by = $user;
        // dd($barang);


        if($barang->save()){
            $activity->save();
            return redirect()->route('product')->with('Berhasil', 'mengubah data');
        }else{
             return redirect()->back()->with('Faild', 'Gagal menambahkan data barang');
        }
    }

    public function DeleteProduct($id){
        $product = Product::where('id', $id)->first();
        $user = Auth()->user()->id;

		//checker ada di transaksi
        
		$existInJual = DetailPenjualan::where('fid_barang', $id)->get();
		$existInBeli = DetailPembelian::where('fid_barang', $id)->get();
        
        dd($existInJual, $id);

		if(count($existInJual) > 0){
			return redirect()->back()->with('fail', 'Produk tidak dapat dihapus karena ada di transaksi penjualan');
		}

		if(count($existInBeli) > 0){
			return redirect()->back()->with('fail', 'Produk tidak dapat dihapus karena ada di transaksi pembelian');
		}



        $activity = new User_Log();


        $activity->fid_user = $user;
        $activity->log = "Menghapus data master Product";

        $product->delete();
        $activity->save();

        return redirect()->back()->with('Success', 'Data Berhasil di hapus');

	}
	
	public function updateHargaBeli(Request $request){
	    $user = Auth()->user()->id;
        
	    $product = Product::where('id', $request->id)->first();
	    $product->harga_beli = $request->nominal;
	    
	    if($product->save()){
	        $activity = new User_Log();
            $activity->fid_user = $user;
            $activity->log = "Mengupdate Harga beli ".$product->nama_barang;
	        
	        $activity->save();
            return response()->json([
                'status' => 200,
                'message' => 'harga beli barang berhasil di update',
                'data' => $product
            ]);
        }else{
            return response()->json([
                'status' => 500,
                'message' => 'gagal update harga beli',
            ]);
        }
	}

    //Variasi Barang

    public function newVarian(Request $request){
        $user = Auth()->user()->id;

        $activity = new User_Log();

        $activity->fid_user = $user;
        $activity->log = "Menambahkan Data varian Barang";

        $varians = $request->varian;
        // dd($varians);
        foreach($varians as $varian){
            // dd($varian);
            $brangVarian = New Barang_Varian();
            $brangVarian-> fid_jenis_barang  =  $varian['fid_jenis_barang'];
            $brangVarian-> nama_varian = $varian['nama_varian'];
            $brangVarian-> created_by  = $user;
            $brangVarian-> updated_by  = $user;

            // dd($brangVarian);
            $brangVarian->save();
        }

        $activity->save();
        return redirect()->back()->with('Success', 'Berhasil menambahkan Varian');

    }

    public function varianNew(Request $request){

        $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        $activity->log = "Menambahkan Data varian Barang";

        $varians = $request->varian;
        // dd($varians);
        foreach($varians as $varian){
            // dd($varian);
            $brangVarian = New Barang_Varian();
            $brangVarian-> fid_jenis_barang  =  $varian['fid_jenis_barang'];
            $brangVarian-> nama_varian = $varian['nama_varian'];
            $brangVarian-> created_by  = $user;
            $brangVarian-> updated_by  = $user;

            // dd($brangVarian);
            $brangVarian->save();
        }

        if($brangVarian){
            $activity->save();

            return response()->json([
                'status' => 200,
                'message' => 'data berhasil varian berhasil di tambahkan',
                'data' => $brangVarian
            ]);
        }else{
            return response()->json([
                'status' => 500,
                'message' => 'faild',
            ]);
        }


    }

    public function update_Varian(Request $request){

        $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        $activity->log = "Menambahkan Data varian Barang";

        if($request->id){
            $Varian_barang = Barang_Varian::where('id', $request->id)->first();
            $activity = new User_Log();

            $activity->fid_user = $user;
            $activity->log = "Mengubah Data varian Barang";
        }else{
            $activity = new User_Log();

            $activity->fid_user = $user;
            $activity->log = "Menambahkan Data varian Barang";

            $Varian_barang = new Barang_Varian();

        }

        $Varian_barang -> fid_jenis_barang = $request->fid_jenis_barang;
        $Varian_barang -> nama_varian = $request->nama_varian ;
        $Varian_barang -> created_by = $user;
        $Varian_barang -> updated_by = $user;

        // dd($Varian_barang);

        $Varian_barang->save();
        $activity->save();
        return response()->json(['success' => 1, 'message' => 'varian Berhasil Diupdate']);
    }

    public function edit_varian(Request $request){
        $Varian_barang = Barang_Varian::where('id', $request->id)->first();
        $barang_jenis = Barang_jenis::where('id', $Varian_barang->fid_jenis_barang)->first();
        return response()->json(['success' => 1, 'message' => 'Varian Berhasil Diambil', 'data' => $Varian_barang, 'barangJenis' =>$barang_jenis]);
    }

    public function DeleteVarian($id){
        $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        $activity->log = "Menghapus Data varian Barang";

        $Varian_barang = Barang_Varian::where('id', $id)->first();

        $Varian_barang->delete();
        $activity->save();
        return redirect()->back();

    }
    
    public function update_Brand(Request $request){
        $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        
        
        if($request->id){
            $brand = Brand_Barang::where('id', $request->id_brand)->first();
            $activity->log = "Mengubah informasi data brand ". $brand->brand;
            $brand->updated_by = $user;
        }else{
            $activity->log = "Menambahkan Data Brand ".$request->brand;
            $brand = new Brand_Barang();
            $brand->created_by = $user;
            $brand->updated_by = $user;
        }
        
        $brand->brand = $request->brand;
        $brand->kode_brand = $request->kode_brand;
        
        $brand->save();
        return redirect()->back();

    }
    
    public function edit_brand(Request $request){
        $brand = Brand_Barang::where('id', $request->id)->first();
        return response()->json(['success' => 1, 'message' => 'Brand Berhasil Diambil', 'data' => $brand]);
    }
    
    
    public function deleteBrand($id){
         $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        $brand = Brand_Barang::where('id', $id)->first();
        $activity->log = "Menghapus Data brand -".$brand->brand;
        
        $brand->deleted = 1;
        $brand->save();
        $activity->save();
        return redirect()->back();

    }


    // alias barang
    public function aliasProduct(){

        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        if($memberToko){
            $alias = Barang_Alias::where('fid_group', $memberToko->fid_group)->get();
    		//dd($memberToko, $alias);
            $product = Product::where('approved',1)->get();
            $jenis_barang = Barang_jenis::all();
            
        }else{
            $alias = Barang_Alias::where('deleted', 0)->get();
        }
        
        
		if(Auth()->user()->role_admin->nama_role == "Developer" || Auth()->user()->role_admin->nama_role == "Director"){
			$group = GroupToko::all();
		}else{
			$group = GroupToko::where('id',$memberToko->fid_group)->get();
		}
        $product = Product::where('approved',1)->get();
        $jenis_barang = Barang_jenis::all();
        return view('dashboard.product.aliasProduct', compact('alias', 'product','jenis_barang','group'));
    }

    public function getMasterBarang(){
        return Product::where('approved','1')->get(['id','nama_barang']);
    }

    public function update_data_alias(Request $request){
        $user = Auth()->user()->id;

        if($request->id){
            $activity = new User_Log();

            $activity->fid_user = $user;
            $activity->log = "Mengubah Data alias Barang";
            $alias_barang = Barang_Alias::where('id', $request->id)->first();
        }else{
            $activity = new User_Log();

            $activity->fid_user = $user;
            $activity->log = "Menambahkan Data Alias Barang";

            $alias_barang = new Barang_Alias();
        }

        $alias_barang -> fid_barang = $request->fid_barang;
        $alias_barang -> fid_group = $request->fid_group;
        $alias_barang -> alias = $request->alias;
		if(isset($request->harga)){
			$alias_barang -> harga = $request->harga;
		}else{
			$alias_barang -> harga = 0;
		}

        $alias_barang -> created_by = $user;
        $alias_barang -> updated_by = $user;

        //dd($alias_barang);

        $alias_barang->save();
        $activity->save();
        return response()->json(['success' => 1, 'message' => 'jenis barang Berhasil Diupdate']);
    }

    public function edit_alias(Request $request){
        $alias_barang = Barang_Alias::where('id', $request->id)->first();
        $barang  =  Product::all();
        $group = GroupToko::where('id',  $alias_barang->fid_group)->first();
        return response()->json([
            'success' => 1,
            'message' => 'Alias Berhasil Diambil',
            'data' =>  $alias_barang,
            'barang' => $barang,
            'group'=>$group
        ]);
    }

    public function DeleteAlias($id){
        $user = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $user;
        $activity->log = "Menghapus Data Alias Barang";

        $alias_barang = Barang_Alias::where('id', $id)->first();

        $alias_barang->delete();
        $activity->save();
        return redirect()->back();

    }

    // jenis barang
    public function jenisProduct(){
        $jenis_barang = Barang_jenis::all();
        $product = Product::all();
        $group = GroupToko::all();
        return view('dashboard.product.jenisProduct', compact('jenis_barang','product','group'));
    }

    public function dataPost(Request $request){
        $user = Auth()->user()->id;

        if($request->id){
            $jenis_barang = Barang_jenis::where('id', $request->id)->first();
        }else{
            $jenis_barang = new Barang_jenis();
        }

        $jenis_barang -> nama_jenis = $request->nama_jenis;
        $jenis_barang -> created_by = $user;
        $jenis_barang -> updated_by = $user;

        $jenis_barang->save();
        return response()->json(['success' => 1, 'message' => 'jeis barang Berhasil Diupdate']);
    }

    public function editdata(Request $request){
        $jenis_update = Barang_jenis::where('id', $request->id)->first();
        return response()->json(['success' => 1, 'message' => 'Role Berhasil Diambil', 'data' => $jenis_update]);
    }

    public function DeleteJenis($id){

        $jenis_barang = Barang_jenis::where('id', $id)->first();
        $jenis_barang->delete();

        return redirect()->back();

    }


	public function priceLogView(Request $request){

		$priceLogs = PriceLog::all();

		return view('dashboard.product.priceLog', compact('priceLogs'));
	}


	public function readProductExcell(Request $request){
		try{
		 Excel::import(new ImportProduct,
            $request->file('product_document')->store('files'));
			return redirect()->back();
		}catch(\Illuminate\Database\QueryException $e){
            //dd($e);
			return redirect()->back()->with('fail', 'Ada entry yang duplikat '. $e->errorInfo[2]);
		}

	}
	
	public function swapProductPrice(){
	    $user = Auth()->user();
	    if($user->role == 1 || $user->role == 3){
	        $product = Product::where('kode','LIKE', '%SPRT-%')->get();
	      
	        foreach($product as $p){
	            $lower = $p->harga_jual_terendah;
	            $upper = $p->harga;
	            
	            if($lower > $upper){
	                
	                $p->harga_jual_terendah = $upper;
	                $p->harga = $lower;
	               
	                
	            }
	            
	            $p->save();
	        }
	        return response()->json(['success' => 'data sorted', 'data'=> $product]);
	    } 
	}
	
	public function rebrandProduct(){
	    $user = Auth()->user();
	    if($user->role == 1 || $user->role == 3){
	        $brandList = Brand_Barang::all();
	        forEach($brandList as $brand){
	            $productLikeBrand = Product::where('kode', 'LIKE', '%'.$brand->kode_brand.'%')->get();
	            foreach($productLikeBrand as $p){
	                $p->fid_brand = $brand->id;
	                $p->save();
	            }
	        }
	     
	        return response()->json(['success' => 'data sorted', 'data'=>  $brandList]);
	    } 
	}
	
	public function repairDeliveryItem(){
	    $user = Auth()->user();
	    if($user->role == 1 || $user->role == 3){
	        $product = List_Item_Pengiriman::where('id','>',0)->get();
	        
	        foreach($product as $p){
	            $productInfo = Product::where('id', $p->fid_barang)->first();
	            //echo($p->fid_barang.'-'.$productInfo->fid_jenis_barang);
	            $p->fid_jenis_barang = $productInfo->fid_jenis_barang;
	            $p->save();
	        }
	        return response()->json(['success' => 'data sorted', 'data'=> $product]);
	    } 
	}
	
	public function masterBarangJson(){
	    $product = [];
	    $allProduct = Product::all();
	    
	    foreach($allProduct as $p){
	        $productObj = new \stdClass();
	        $productObj->id = $p->id;
	        $productObj->kode = $p->kode;
	        $productObj->nama_barang = $p->nama_barang;
	        $productObj->jenis = $p->jenis->nama_jenis;
            if($p->fid_brand != 0){
                $productObj->nama_brand = $p->jenisBrand->brand;
            }else{
                $productObj->nama_brand = 'belum masuk brand';
            }
	        $productObj->harga = $p->harga;
	        $productObj->harga_jual_terendah = $p->harga_jual_terendah;
	        $productObj->harga_beli = $p->harga_beli;
	        array_push($product, $productObj);
	    }
	    
	    return response()->json([$product]);
	}
}
