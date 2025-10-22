<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Barang_Alias;
use App\Models\Barang_jenis;
use App\Models\Barang_Varian;
use App\Models\DetailPembayaranPembelian;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use App\Models\ContactPersonSupplier;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\User_Log;
use App\Models\User;
use App\Models\MetodePembayaranPembelian;
use App\Models\DetailTerimaPengiriman;
use App\Models\List_Item_Penerimaan;
use Session;
class PembelianController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('logincek');
    }


    public function pembelian(){
        $admin = Auth()->user()->id;
        $user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })
        ->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        // if($memberToko->fid_group == 2){
        //     // dd(Session);
        // }
		$metodeList = MetodePembayaranPembelian::orderBy('id', 'DESC')->get();
        if($memberToko){
			
			$role = Auth()->user()->role_admin->nama_role;
			
			if($role == "Finance"){
			    $listGroupFinance = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			    $Pembelian = Pembelian::whereIn('fid_group', $listGroupFinance)->where('approval', '1')->where('batal', '0')->orderBy('tanggal', 'desc')->get();
                $POCencel = Pembelian::whereIn('fid_group', $listGroupFinance)->where('batal', '1')->where('approval', '1')->orderBy('tanggal', 'desc')->get();
                $aprovPO = pembelian::whereIn('fid_group', $listGroupFinance)->where('approval', '0')->where('batal', '0')->orderBy('tanggal', 'desc')->get();
			}else{
			    $Pembelian = Pembelian::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0')->orderBy('tanggal', 'desc')->get();
                $POCencel = Pembelian::where('fid_group', $memberToko->fid_group)->where('batal', '1')->where('approval', '1')->orderBy('tanggal', 'desc')->get();
                $aprovPO = pembelian::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '0')->orderBy('tanggal', 'desc')->get();
			}
			
            
        }else{
            $Pembelian = Pembelian::where('approval', '1')->where('batal', '0')->orderBy('tanggal', 'desc')->get();
            $aprovPO = Pembelian::where('approval', '0')->orderBy('tanggal', 'desc')->get();
            $POCencel = Pembelian::where('batal', '1')->where('approval', '1')->orderBy('tanggal', 'desc')->get();
        }
        return view('dashboard.purchase.pembelian', compact('Pembelian', 'aprovPO', 'POCencel', 'metodeList'));
    }

    public function getLoadData(){
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $Pembelian = Pembelian::where('fid_group', $memberToko->fid_group)->orderBy('tanggal', 'desc')->paginate(2);

        return view('dashboard.part-lain.data-pembelian', compact('Pembelian'));
    }

    public function getDetailPenjualan(Request $request){
        $refSales = $request->refId;
        // dd($refSales);
        $Penjualan = Penjualan::where('id', $refSales)->first();
        $DetailPenjualan = DetailPenjualan::where('fid_penjualan', $Penjualan->id)->get();
        // dd(count($DetailPenjualan));

        foreach($DetailPenjualan as $k => $DetailPenjualan){
            $k < count($DetailPenjualan->toArray()) - 1;
		}


        return view('dashboard.part-lain.detail_penjualan', compact('Penjualan', 'DetailPenjualan'));

    }
    public function getDetailPenjualanRefPO(Request $request){
        $refSales = $request->refId;
        // dd($refSales);
        $Penjualan = Penjualan::where('id', $refSales)->first();
        $DetailPenjualan = DetailPenjualan::where('fid_penjualan', $Penjualan->id)->get();
        // dd(count($DetailPenjualan));

        return view('dashboard.part-lain.form_detail_penjulalan_refPO', compact('Penjualan', 'DetailPenjualan'));

    }

    public function create_purchase(){


        $admin = Auth()->user()->id;
		$user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();
		$supplier = Supplier::all();
		$product = Product::all();
		if($memberToko){
			$sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->get();
			$aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
		}else{
			$sales = Penjualan::all();
		}
		
        
        $getRelation = $memberToko->group()->first();
        $kode = $getRelation->kode_invoice;
        $date = Carbon::now(); //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');

        $invoiceKode = 'TRIAL/PO/'.$kode.'/'.$y.'/'.$m.'/';

        $NoPO = Pembelian::where('no_faktur', 'LIKE', '%'.$invoiceKode.'%')->OrderBy('no_faktur','DESC')->first();
        // dd($lastFaktur);
        if( $NoPO){
            $lastFakturs =  $NoPO->no_faktur;
            $lastFakturs = explode('/', $lastFakturs);
            $lastFakturs = sprintf("%04d", intval($lastFakturs[count($lastFakturs)-1]) + 1);
            $PrefixFaktur = $invoiceKode.$d.'/'.$lastFakturs;
            // dd($PrefixFaktur);

        }else{
            $PrefixFaktur = $invoiceKode.$d.'/'.'0001';
        }

        $getInvoice = $PrefixFaktur;
		
		
		
		foreach($aliasProduct as $ap){
			$tgtProduct = $product->firstWhere('id', $ap->fid_barang);
			$tgtProduct->nama_barang = $ap->alias;
			if($ap->harga > 0){
				$tgtProduct->harga = $ap->harga;
			}
			
		}
		
		//dd($product);
		
        return view('dashboard.purchase.create_purchase', compact(
        'supplier',
        'product',
        'aliasProduct',
        'getInvoice',
        'sales'
        ));
    }

    public function PostPemebelian(Request $request){
        $admin = Auth()->user()->id;
        $role_admin = Auth()->user()->role_admin->nama_role;

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        
        $getRelation = $memberToko->group()->first();
        $kode = $getRelation->kode_invoice;
        $date = Carbon::now(); //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');

        $invoiceKode = 'TRIAL/PO/'.$kode.'/'.$y.'/'.$m.'/';
        $randDelay = rand(1,20);
        $randDelay = $randDelay * 10000;

        usleep($randDelay);

        $NoPO = Pembelian::where('no_faktur', 'LIKE', '%'.$invoiceKode.'%')->OrderBy('no_faktur','DESC')->first();
        // dd($lastFaktur);
        if( $NoPO){
            $lastFakturs =  $NoPO->no_faktur;
            $lastFakturs = explode('/', $lastFakturs);
            $lastFakturs = sprintf("%04d", intval($lastFakturs[count($lastFakturs)-1]) + 1);
            $PrefixFaktur = $invoiceKode.$d.'/'.$lastFakturs;
            // dd($PrefixFaktur);

        }else{
            $PrefixFaktur = $invoiceKode.$d.'/'.'0001';
        }
        
        if($request->fid_supplier == 1){
            $noSuratJalan = 'TRIAL/PO/SJ/'.$kode.'/'.$y.'/'.$m.'/';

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
        }

        $getInvoice = $PrefixFaktur;
		
        //dd($request, $getInvoice);
        $activity = new User_Log();
        $activity->fid_user = $admin;
        $activity->log = "Membuat Purchase Order".$request->log;

        $pembelian = new Pembelian();
        $pembelian->no_faktur = $PrefixFaktur;
        $pembelian->fid_group = $memberToko->fid_group;
        $pembelian->fid_user = $admin;
        $pembelian->fid_supplier = $request->fid_supplier;
        $pembelian->tanggal = $request->tanggal;
        $pembelian->tanggal_kirim = $request->tanggal_kirim;
        $pembelian->alamat = $request->alamat;
        $pembelian->alamat_kirim = $request->alamat_kirim;
        $pembelian->tunggu_konfirmasi_supplier = 0;
        $pembelian->keterangan = $request->keterangan;
        $pembelian->sub_total = $request->sub_total;
        $pembelian->diskon_nominal = $request->diskon_nominal;
        $pembelian->biaya_lain_lain = $request->biaya_lain_lain;
        $pembelian->ppn = $request->ppn;
        $pembelian->grand_total = $request->grand_total;
        $pembelian->created_by =  $admin;
        $pembelian->updated_by = $admin;
        $pembelian->status = 'Belum Dibayar';
        $pembelian->batal = 0;
        $pembelian->approval = 1;
        $pembelian->fid_user_approval = $admin;
        $pembelian->alasan_pembatalan = 0;
        if($role_admin =='Finance'){
            $pembelian->finance_cek = true;
        }
        if($file = $request->hasFile('file_lembar_kerja')){

            $file =$request->file('file_lembar_kerja');

            $fileName = $file->getClientOriginalName();

            $destination = public_path().'/Assets/File_Kerja/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }



            $file->move($destination, $fileName);

            $pembelian->file_lembar_kerja = 'https://erp.gf-internasional.com/Assets/File_Kerja/'.$fileName.$pembelian->id;
        }
        // dd($pembelian);
    
        if($pembelian->save()){
            $activity->save();
            
            if($request->has('productPembelian')){
                $product = $request->productPembelian;
                // dd($product);
                foreach($product as $productPembelian){
                    // $alias = Barang_Alias::where('id',  $productPembelian['alias'])->first();
                    // $barang = $alias->barang()->first();
                    $barang = Product::where('id',  $productPembelian['alias'])->first();;

                    $detailPembelian = new DetailPembelian();
                    $detailPembelian->fid_pembelian = $pembelian->id;
                    $detailPembelian->fid_jenis_barang = $barang->fid_jenis_barang;
                    $detailPembelian->fid_barang = $productPembelian['alias'];
                    $detailPembelian->fid_varian = $productPembelian['variasi'];
                    $detailPembelian->jumlah = $productPembelian['jumlah'];
                    if(isset($productPembelian['harga_satuan'])){
                        $detailPembelian->harga_satuan = $productPembelian['harga_satuan'];
                    }else{
                        $detailPembelian->harga_satuan = 0;
                    }
                    if(isset($productPembelian['total'])){
                        $detailPembelian->total =  $productPembelian['total'];
                    }else{
                        $detailPembelian->total = 0;
                    }
                    $detailPembelian->keterangan =  $productPembelian['keterangan'];
                    if(!isset($productPembelian['keterangan'])){
						$detailPembelian-> keterangan = '';
					}
                    $detailPembelian->created_by = $admin;
                    $detailPembelian->updated_by = $admin;
                    //  dd($detailPembelian);
                    $detailPembelian->save();
                }
            }
            
            //buat sj penerimaan ( minta pabrik dsb)
            if($request->fid_supplier == 1){
                $detailPengiriman = new DetailTerimaPengiriman();
                $detailPengiriman-> fid_pembelian = $pembelian->id;
                $detailPengiriman-> no_surat_jalan = $getNoSj ;
                $detailPengiriman-> tanggal_sj = $request->tanggal;
                $detailPengiriman-> tanggal_kirim = $request->tanggal_kirim;
                $detailPengiriman-> alamat = $request->alamat_kirim;
                $detailPengiriman-> keterangan = $request->keterangan;
                $detailPengiriman-> supplier = $request->fid_supplier;
                
                $detailPengiriman->created_by = $admin;
                $detailPengiriman->updated_by = $admin;
                
                $detailPengiriman->save();
                
                $product = $request->productPembelian;
                // dd($product);
                foreach($product as $productPembelian){
                    $barang = Product::where('id',  $productPembelian['alias'])->first();;
                    
                    $listItemPengiriman = new List_Item_Penerimaan();
                    $listItemPengiriman->fid_surat_jalan = $detailPengiriman->id;
                    $listItemPengiriman->fid_jenis_barang = $barang->fid_jenis_barang;
                    $listItemPengiriman->fid_barang = $productPembelian['alias']; //alias barang
                    $listItemPengiriman->fid_varian = $productPembelian['variasi'];
                    $listItemPengiriman->jumlah = $productPembelian['jumlah'];
                    $listItemPengiriman->keterangan = $productPembelian['keterangan'];
                    $listItemPengiriman->created_by = $admin;
                    $listItemPengiriman->updated_by = $admin;
                    $listItemPengiriman->save();
                }
            }


            



            return redirect()->route('purchase')->with('Success', 'Berhasil menambahkan data baru');

        }else{
            return redirect()->back()->with('Faild', 'Gagal Menabahkan data baru');
        }

    }

    public function EditPO($id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);
        $pembelian = Pembelian::findOrFail($dec);
        $detailPembelian = DetailPembelian::where('fid_pembelian', $pembelian->id)->get();
        // dd($detailPembelian['fid_jenis_barang']);
        // $variasi = Barang_Varian::where('id', $detailPembelian->fid_jenis_barang)->get();

        $memberToko = GroupMember::where('fid_user', $admin)->first();
		
		if($memberToko){
			$aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
			$getRelation = $memberToko->group()->first();
			$sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->get();

			$supplier = Supplier::all();
			$product = Product::all();
			$group = GroupToko::all();
		  
			
			return view('dashboard.purchase.edit_purchase', compact(
				'pembelian',
				'detailPembelian',
				'memberToko',
				'supplier',
				'product',
				'group',
				'aliasProduct',
				'getRelation',
                'sales'
			));
		}else{
			$supplier = Supplier::all();
			$product = Product::all();
			$group = GroupToko::all();
            $sales = Penjualan::all();
			
			return view('dashboard.purchase.edit_purchase', compact(
				'pembelian',
				'detailPembelian',
				'memberToko',
				'supplier',
				'product',
				'group',
                'sales'
			));
		}
		
       

       
    }

    public function PostEdit(Request $request, $id){
        $admin = Auth()->user()->id;
        $role_admin = Auth()->user()->role_admin->nama_role;

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        $activity = new User_Log();
        $activity->fid_user = $admin;
        $activity->log = "Mengedit  Purchase Order".$request->log;
    
        $dec = decrypt($id);
        //dd($dec, $request);
        $pembelian = Pembelian::findOrFail($dec);
        $pembelian->no_faktur = $request->faktur;
        $pembelian->fid_group = $memberToko->fid_group;
        $pembelian->fid_user = $admin;
        $pembelian->fid_supplier = $request->fid_supplier;
        $pembelian->tanggal = $request->tanggal;
        $pembelian->tanggal_kirim = $request->tanggal_kirim;
        $pembelian->alamat = $request->alamat;
        $pembelian->alamat_kirim = $request->alamat_kirim;
        $pembelian->tunggu_konfirmasi_supplier = 0;
        $pembelian->keterangan = $request->keterangan;
        $pembelian->sub_total = $request->sub_total;
        $pembelian->diskon_nominal = $request->diskon_nominal;
        $pembelian->biaya_lain_lain = $request->biaya_lain_lain;
        $pembelian->ppn = $request->ppn;
        $pembelian->grand_total = $request->grand_total;
        $pembelian->created_by =  $admin;
        $pembelian->updated_by = $admin;
        $pembelian->batal = 0;
        $pembelian->approval = 1;
        $pembelian->fid_user_approval = $admin;
        //$pembelian->alasan_pembatalan = 'PO Di Edit';
        if($role_admin =='Finance'){
            $pembelian->finance_cek = true;
        }

        if($file = $request->hasFile('file_lembar_kerja')){

            $file =$request->file('file_lembar_kerja');

            $fileName = $file->getClientOriginalName();

            $destination = public_path().'/Assets/File_Kerja/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }

            $file->move($destination, $fileName);

            $pembelian->file_lembar_kerja = 'https://erp.gf-internasional.com/Assets/File_Kerja/'.$fileName.$pembelian->id;
        }
        // dd($pembelian);
        if($pembelian->save()){
            $activity->save();

            if($request->has('productPembelian')){
                $product = $request->productPembelian;
                // dd($product);
                foreach($product as $productPembelian){
                    // $alias = Product::where('id',  $productPembelian['alias'])->first();
                    $barang = Product::where('id',  $productPembelian['alias'])->first();

                    if(array_key_exists('id', $productPembelian)){

                        $detailPembelian =  DetailPembelian::where('id', $productPembelian['id'])->first();
                        $detailPembelian->fid_pembelian = $pembelian->id;
                        $detailPembelian->fid_jenis_barang = $barang->fid_jenis_barang;
                        $detailPembelian->fid_barang =  $productPembelian['alias'];
                        $detailPembelian->fid_varian = $productPembelian['variasi'];
                        $detailPembelian->jumlah = $productPembelian['jumlah'];
                        $detailPembelian->harga_satuan = $productPembelian['harga_satuan'];
                        $detailPembelian->total =  $productPembelian['total'];
                        $detailPembelian->keterangan =  $productPembelian['keterangan'];
                        $detailPembelian->created_by = $admin;
                        $detailPembelian->updated_by = $admin;
                        //  dd($detailPembelian);
                        $detailPembelian->save();
                    }else{
                        $detailPembelian = new DetailPembelian();
                        $detailPembelian->fid_pembelian = $pembelian->id;
                        $detailPembelian->fid_jenis_barang = $barang->fid_jenis_barang;
                        $detailPembelian->fid_barang =  $productPembelian['alias'];
                        $detailPembelian->fid_varian = $productPembelian['variasi'];
                        $detailPembelian->jumlah = $productPembelian['jumlah'];
                        $detailPembelian->harga_satuan = $productPembelian['harga_satuan'];
                        $detailPembelian->total =  $productPembelian['total'];
                        $detailPembelian->keterangan =  $productPembelian['keterangan'];
                        $detailPembelian->created_by = $admin;
                        $detailPembelian->updated_by = $admin;
                        //  dd($detailPembelian);
                        $detailPembelian->save();
                    }

                }
            }

            return redirect()->route('purchase')->with('Success', 'Data Berhasil diubah');

        }else{
            return redirect()->back()->with('Faild', 'Gagal Edit Data ');
        }

    }
    public function approvedEditPO(Request $request,$id){
        $user = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Melakukan Approval Edit Purchase Order".$request->log;

        $purchase = Pembelian::find($id);
        $purchase->approval = true;
        $purchase->fid_user_approval = $user;
        $purchase->updated_at = Carbon::now()->toDateTimeString();

        $purchase->save();
        $activity->save();
        return response()->json(['success' => 1, 'data' => $purchase]);
    }

    public function requestCencelPO(Request $request, $id){
        $user = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Melakukan Pembatalan Purchase Order".$request->log;

        $purchase = Pembelian::find($id);
        $purchase->batal = true;
        $purchase->approval= false;
        $purchase->alasan_pembatalan = $request->alasan_pembatalan;

        $purchase->save();
        $activity->save();

        return response()->json(['success' => 1, 'data' => $purchase]);
    }

    public function getPembayaranPembelian(Request $request){
        $admin = Auth()->user()->id;
        $pembelian = $request->pembelian;
        $pembayaran =  DetailPembayaranPembelian::where('fid_pembelian', $pembelian)->get();
        //    $adminName =  DetailPembayaran::where('fid_penjualan', $sales)->get();
		$tx = Pembelian::where('id', $pembelian)->first();
		$totalTx = $tx->grand_total;
		$totalBayar = 0;
		foreach($pembayaran as $bayar){
			$bayar->namaMetode = $bayar->namaPembayaran->nama_metode;
			$totalBayar = $totalBayar + $bayar->total_bayar;
		}
		
		$sisa = $totalTx - $totalBayar;
		
        return response()->json([
            'success' => 1,
            'message' => 'get data',
            'data' => $pembayaran,
            'admin'=>$admin,
			'total' => $totalTx,
			'bayar' => $totalBayar,
			'sisa' => $sisa
        ]);
    }

    public function postpembayaranPembelian(Request $request){
		//dd($request);
        $admin = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $admin;
        $activity->log = "Membuat Pembayaran Purchase Order".$request->log;
         // $sales = Penjualan::where('id', $request->id)->first();

        $pembayaran = new DetailPembayaranPembelian();
        $pembayaran->fid_pembelian =  $request->fid_pembelian;
        $pembayaran->tanggal = $request->tanggal;
        $pembayaran->type_pembayaran = $request->type_pembayaran;
        $pembayaran->total = join('',explode('.',$request->total));
        $pembayaran->total_ppn = join('',explode('.',$request->total_ppn));
        $pembayaran->total_bayar = join('',explode('.',$request->total_bayar));
        $pembayaran->keterangan = $request->keterangan;
        $pembayaran->diperiksa = $admin;
        $pembayaran-> created_by = $admin;
        $pembayaran-> updated_by = $admin;

        // dd($pembayaran);
        if($pembayaran->save()){
            //
            $activity->save();
            $Pembelian = Pembelian::where('id', $pembayaran->fid_pembelian)->first();
            $sumPembayaran  = DetailPembayaranPembelian::where('fid_pembelian', $pembayaran->fid_pembelian)->sum('total_bayar');
            if($sumPembayaran >= $Pembelian->grand_total){
                // $penjualan = Penjualan::where('id', $pembayaran->fid_penjualan)->first();
                $Pembelian->status = 'Lunas';
                // dd($penjualan);
                $Pembelian->update();
            }
            return redirect()->route('purchase')->with('Success', 'Berhasil menambahkan data baru');

        }else{
            return redirect()->back()->with('Failed', 'Gagal Menabahkan data baru');
        }
    }

    public function suratPO($id){
        $admin = Auth()->user()->id;
        $dec = decrypt($id);
        $purchase = Pembelian:: findOrFail($dec);
        $barang = DetailPembelian::where('fid_pembelian',$purchase->id)->get();
        $detail_sup = ContactPersonSupplier::where('fid_supplier', $purchase->fid_supplier)->first();

        return view('dashboard.part-lain.suratPO', compact('purchase','barang', 'detail_sup'));
    }
    public function suratPO_PT($id){
        $admin = Auth()->user()->id;
        $dec = decrypt($id);
        $purchase = Pembelian:: findOrFail($dec);
        $barang = DetailPembelian::where('fid_pembelian',$purchase->id)->get();
        $detail_sup = ContactPersonSupplier::where('fid_supplier', $purchase->fid_supplier)->first();
        $alamat_admin = GroupMember::where('fid_user', $admin)->first();
        return view('dashboard.part-lain.Surat_po_PT', compact('purchase','barang', 'detail_sup', 'alamat_admin'));
    }
	
	
	public function getAlamatSupplier(Request $request){
        $supplier = Supplier::where('id', $request->id)->first();
        return response()->json([
            'success' => 1,
            'message' => 'supplier Berhasil Diambil',
            'data' => $supplier
        ]);
    }
    
    public function retrialPembelian(){
        $pembelian = Pembelian::all();
        $listRepair = [];
        
        foreach($pembelian as $buy){
            if(str_contains($buy->no_faktur, 'TRIAL')){
                
            }else{
                $buy->no_faktur = 'TRIAL/'.$buy->no_faktur;
                $buy->save();
                
                array_push($listRepair, $buy);
            }
        }
        
        
        return response()->json([
            'success' => 1,
            'message' => 'retrial all pembelian',
            'data' => $listRepair
        ]);
    }


    /**
     * Display custom GFI purchases with filtering capabilities
     * Filters: group, no_faktur, date range, customer search
     * 
     * @param Request $request HTTP request with filter parameters
     * @return \Illuminate\View\View Purchase view with filtered custom products
     */
    public function PembelianCustomGFI(Request $request)
    {
        $listGroup = GroupToko::all();
        
        // Base query for custom products
        $product = DetailPembelian::with([
            'productInfo:id,nama_barang,harga_beli',
            'pembelian:id,no_faktur,fid_supplier,referensi_so,fid_group',
            'pembelian.referensiSO:id,no_faktur,tanggal,fid_customer',
            'pembelian.referensiSO.customer:id,nama_customer',
            'pembelian.groupToko:id,nama_toko',
            'jenis:id,nama_jenis'
        ])->whereHas('jenis', function($query) {
            $query->where('nama_jenis', 'like', '%Custom%');
        });

        // Apply filters
        $this->applyPurchaseFilters($product, $request);
        
        $product = $product->paginate(30)->withQueryString();

        return view('dashboard.purchase.Purchase_Customer', compact('product', 'listGroup'));
    }

    /**
     * Apply all filters to the purchase query
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applyPurchaseFilters($query, $request)
    {
        $this->applyGroupFilter($query, $request);
        $this->applyDateFilter($query, $request);
        $this->applyNoFakturFilter($query, $request);
        $this->applyCustomerFilter($query, $request);
    }

    /**
     * Filter by group/store
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applyGroupFilter($query, $request)
    {
        if ($request->has('group_toko') && $request->group_toko != '') {
            $query->whereHas('pembelian', function($q) use ($request) {
                $q->where('fid_group', $request->group_toko);
            });
        }
    }

    /**
     * Filter by date range
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applyDateFilter($query, $request)
    {
        if ($request->has('tanggal') && $request->tanggal != '') {
            $dates = explode(' / ', $request->tanggal);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
                
                $query->whereHas('pembelian.referensiSO', function($q) use ($startDate, $endDate) {
                    $q->where('tanggal', '>=', $startDate)
                      ->where('tanggal', '<=', $endDate);
                });
            }
        }
    }

    /**
     * Filter by invoice number (no_faktur)
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applyNoFakturFilter($query, $request)
    {
        if ($request->has('no_faktur') && $request->no_faktur != '') {
            $query->where(function($q) use ($request) {
                // Search in purchase no_faktur
                $q->whereHas('pembelian', function($subQ) use ($request) {
                    $subQ->where('no_faktur', 'LIKE', '%' . $request->no_faktur . '%');
                })
                // Or search in SO no_faktur
                ->orWhereHas('pembelian.referensiSO', function($subQ) use ($request) {
                    $subQ->where('no_faktur', 'LIKE', '%' . $request->no_faktur . '%');
                });
            });
        }
    }

    /**
     * Filter by customer name
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applyCustomerFilter($query, $request)
    {
        if ($request->has('customer') && $request->customer != '') {
            $query->whereHas('pembelian.referensiSO.customer', function($q) use ($request) {
                $q->where('nama_customer', 'LIKE', '%' . $request->customer . '%');
            });
        }
    }

    public function updateHargaPembelian(Request $request){
        $user = Auth()->user()->id;
        
	    $product = DetailPembelian::where('id', $request->id)->whereHas('jenis', function($query) {
            $query->where('nama_jenis', 'like', '%Custom%');
        })->first();

        // dd($request->nominal);

	    $product->harga_satuan = $request->nominal;
        $product->total = $request->nominal * $product->jumlah;

	    // dd($product->total);

	    if($product->save()){
	        $activity = new User_Log();
            $activity->fid_user = $user;
            $activity->log = "Mengupdate Harga beli ".$product->nama_barang;
	        
	        $activity->save();
            return response()->json([
                'status' => 200,
                'message' => 'harga satuan barang pembelian custom berhasil di update',
                'data' => $product
            ]);
        }else{
            return response()->json([
                'status' => 500,
                'message' => 'gagal update harga satuan barang pembelian custom',
            ]);
        }
    }
}
