<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faktur_Pajak;
use App\Models\User;
use App\Models\GroupMember;
use App\Models\GroupToko;
use App\Models\Penjualan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\DetailPenjualan;
use App\Models\DetailItemFaktur;
use Symfony\Component\HttpFoundation\Test\Constraint\ResponseHeaderSame;

class FakturPajakController extends Controller
{
    public function dataRequestFaktur(Request $request){

        $listGroup = GroupToko::all();
       

        $admin = Auth()->user()->id;

		$user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();

		if($memberToko){
           $requestFaktur = Faktur_pajak::where('fid_group', $memberToko->fid_group) 
            ->where('approval', 0)
            ->where('deleted', 0)
            ->whereNotIn('status', ['Revisi', 'Dibatalkan'])
            ->orderByDesc(DB::raw("status = 'Diproses'")) 
            ->latest()
            // ->paginate(15)
            ;

            // filter periode
            if($request->has('periode')){
                $periode = $request->periode;
                $periode = explode(" / ", $periode);
                $startDate = $periode[0];
			    $endDate = $periode[1];
            }else{
                $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
			    $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();
			    $request->periode = $startDate." / ".$endDate;
            }
			$requestFaktur = $requestFaktur->where('tanggal_permintaan', '>=', $startDate)->where('tanggal_permintaan', '<=', $endDate);

            // filter Status
            if($request->has('status')){
                if($request->status == 1){
                    $requestFaktur = $requestFaktur->where('status', 'Diproses');
                }
                if($request->status == 2){
                    $requestFaktur = $requestFaktur->where('status', 'Request Ditolak');
                }
                if($request->status == 3){
                    $requestFaktur = $requestFaktur->where('status', 'Selesai');
                }
                if($request->status == 4){
                    $requestFaktur = $requestFaktur->where('status', 'Dibatalkan');
                }
                if($request->status == 5){
                    $requestFaktur = $requestFaktur->where('status', 'Revisi');
                }
            }

            if($request->has('group_toko')){
                if($request->group_toko !== '0'){
                    $requestFaktur= $requestFaktur->where('fid_group', $request->group_toko);
                    
                    if($request->has('term')){
                        $inSearch = [];
                        $custList = Customer::where('fid_group', $request->group_toko)->where('nama_customer', 'LIKE', "%".$request->term."%")->get(['id']);
                        if(count($custList) > 0){
                            $FakturBasedOnCustomer = Faktur_Pajak::where('fid_group', $request->group_toko)->where('approval', '0')->where('deleted', '0')->whereIn('fid_customer', $custList)->get();
                            foreach($FakturBasedOnCustomer as $cus){
                                array_push($inSearch, $cus->id);
                            }
                        }

                        $fakturBaseOnNoFaktur = Faktur_Pajak::where('no_faktur', 'LIKE',"%".$request->no_faktur."%")
                        ->where('fid_group', $request->group_toko)
                        ->where('deleted', '0')
                        ->where('approval', 0)
                        ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                        foreach($fakturBaseOnNoFaktur as $list){
                            array_push($inSearch, $list->id);
                        }

                        $listPenjualan = Penjualan::where('fid_group', $request->group_roko)
                        ->where('no_faktur', 'LIKE',"%".$request->term."%")->get(['id']);
                        
                        if(count($listPenjualan) > 0){
                            $fakturBaseOnInvoice = Faktur_pajak::where('fid_penjualan', $listPenjualan)
                            ->where('fid_group', $request->group_toko)
                            ->where('deleted', '0')
                            ->where('approval', 0)
                            ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                            foreach($fakturBaseOnInvoice as $inv){
                                array_push($inSearch, $inv->id);
                            }
                        }

                        $inSearch = array_unique($inSearch);
                        $requestFaktur = $requestFaktur->whereIn('id', $inSearch);
                        
                    }
                }else{
                    if($request->has('term')){
                        $inSearch = [];
                        $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%".$request->term."%")->get(['id']);
                        if(count($custList) > 0){
                            $FakturBasedOnCustomer = Faktur_Pajak::whereNot('fid_group', 2)->where('approval', '0')->where('deleted', '0')->whereIn('fid_customer', $custList)->get();
                            foreach($FakturBasedOnCustomer as $cus){
                                array_push($inSearch, $cus->id);
                            }
                        }
                        $fakturBaseOnNoFaktur = Faktur_Pajak::where('no_faktur', 'LIKE',"%".$request->no_faktur."%")
                        ->where('fid_group', '2')
                        ->where('deleted', '0')
                        ->where('approval', 0)
                        ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                        foreach($fakturBaseOnNoFaktur as $list){
                            array_push($inSearch, $list->id);
                        }

                        $listPenjualan = Penjualan::where('fid_group', '2')
                        ->where('no_faktur', 'LIKE',"%".$request->term."%")->get(['id']);
                        
                        if(count($listPenjualan) > 0){
                            $fakturBaseOnInvoice = Faktur_pajak::where('fid_penjualan', $listPenjualan)
                            ->where('fid_group', '2')
                            ->where('deleted', '0')
                            ->where('approval', 0)
                            ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                            foreach($fakturBaseOnInvoice as $inv){
                                array_push($inSearch, $inv->id);
                            }
                        }

                        $inSearch = array_unique($inSearch);
                        $requestFaktur = $requestFaktur->whereIn('id', $inSearch);
                        
                    }
                   
                }
            }
            

            $fakturCencel = Faktur_pajak::where('fid_group', $memberToko->fid_group)->where('status', 'Dibatalkan')->where('deleted', 0)->paginate(15);
            $fakturRevisi = Faktur_pajak::where('fid_group', $memberToko->fid_group)->where('status', 'Revisi')->where('deleted', 0)->paginate(15);
            $sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->get();
        }else{
			$sales = Penjualan::all();
            $requestFaktur = Faktur_pajak::where('approval', 0)
            ->whereNotIn('status', ['Revisi', 'Dibatalkan'])
            ->orderByDesc(DB::raw("status = 'Diproses'"))
            ->where('deleted', 0)
            ->latest();

            if($request->has('periode')){
                $periode = $request->periode;
                $periode = explode(" / ", $periode);
                $startDate = $periode[0];
			    $endDate = $periode[1];
            }else{
                $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
			    $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();
			    $request->periode = $startDate." / ".$endDate;
            }

			$requestFaktur = $requestFaktur->where('tanggal_permintaan', '>=', $startDate)->where('tanggal_permintaan', '<=', $endDate);

            // filter Status
            if($request->has('status')){
                if($request->status == 1){
                    $requestFaktur = $requestFaktur->where('status', 'Diproses');
                }
                if($request->status == 2){
                    $requestFaktur = $requestFaktur->where('status', 'Request Ditolak');
                }
                if($request->status == 3){
                    $requestFaktur = $requestFaktur->where('status', 'Selesai');
                }
                if($request->status == 4){
                    $requestFaktur = $requestFaktur->where('status', 'Dibatalkan');
                }
                if($request->status == 5){
                    $requestFaktur = $requestFaktur->where('status', 'Revisi');
                }
            }

            if($request->has('group_toko')){
                if($request->group_toko !== '0'){
                    $requestFaktur= $requestFaktur->where('fid_group', $request->group_toko);
                    
                    if($request->has('term')){
                        $inSearch = [];
                        $custList = Customer::where('fid_group', $request->group_toko)->where('nama_customer', 'LIKE', "%".$request->term."%")->get(['id']);
                        if(count($custList) > 0){
                            $FakturBasedOnCustomer = Faktur_Pajak::where('fid_group', $request->group_toko)->where('approval', '0')->where('deleted', '0')->whereIn('fid_customer', $custList)->get();
                            foreach($FakturBasedOnCustomer as $cus){
                                array_push($inSearch, $cus->id);
                            }
                        }
                        $fakturBaseOnNoFaktur = Faktur_Pajak::where('no_faktur', 'LIKE',"%".$request->no_faktur."%")
                        ->where('fid_group', $request->group_toko)
                        ->where('deleted', '0')
                        ->where('approval', 0)
                        ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                        foreach($fakturBaseOnNoFaktur as $list){
                            array_push($inSearch, $list->id);
                        }

                        $listPenjualan = Penjualan::where('fid_group', $request->group_roko)
                        ->where('no_faktur', 'LIKE',"%".$request->term."%")->get(['id']);
                        
                        if(count($listPenjualan) > 0){
                            $fakturBaseOnInvoice = Faktur_pajak::where('fid_penjualan', $listPenjualan)
                            ->where('fid_group', $request->group_toko)
                            ->where('deleted', '0')
                            ->where('approval', 0)
                            ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                            foreach($fakturBaseOnInvoice as $inv){
                                array_push($inSearch, $inv->id);
                            }
                        }

                        $inSearch = array_unique($inSearch);
                        $requestFaktur = $requestFaktur->whereIn('id', $inSearch);
                        
                    }
                }else{
                    if($request->has('term')){
                        $inSearch = [];
                        $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%".$request->term."%")->get(['id']);
                        if(count($custList) > 0){
                            $FakturBasedOnCustomer = Faktur_Pajak::whereNot('fid_group', 2)->where('approval', '0')->where('deleted', '0')->whereIn('fid_customer', $custList)->get();
                            foreach($FakturBasedOnCustomer as $cus){
                                array_push($inSearch, $cus->id);
                            }
                        }
                        $fakturBaseOnNoFaktur = Faktur_Pajak::where('no_faktur', 'LIKE',"%".$request->no_faktur."%")
                        ->where('fid_group', '2')
                        ->where('deleted', '0')
                        ->where('approval', 0)
                        ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                        foreach($fakturBaseOnNoFaktur as $list){
                            array_push($inSearch, $list->id);
                        }

                        $listPenjualan = Penjualan::where('fid_group', '2')
                        ->where('no_faktur', 'LIKE',"%".$request->term."%")->get(['id']);
                        
                        if(count($listPenjualan) > 0){
                            $fakturBaseOnInvoice = Faktur_pajak::where('fid_penjualan', $listPenjualan)
                            ->where('fid_group', '2')
                            ->where('deleted', '0')
                            ->where('approval', 0)
                            ->whereNotIn('status', ['Revisi', 'Dibatalkan'])->get(['id']);

                            foreach($fakturBaseOnInvoice as $inv){
                                array_push($inSearch, $inv->id);
                            }
                        }

                        $inSearch = array_unique($inSearch);
                        $requestFaktur = $requestFaktur->whereIn('id', $inSearch);
                        
                    }
                   
                }
            }
            
            $fakturCencel = Faktur_pajak::where('status', 'Dibatalkan')->where('deleted', 0)->paginate(15);
            $fakturRevisi = Faktur_pajak::where('status', 'Revisi')->where('deleted', 0)->paginate(15);
		}
         $requestFaktur = $requestFaktur->paginate(15)->withQueryString();

        return view('dashboard.Faktur_pajak.data_permintaan', compact('listGroup','fakturCencel','requestFaktur','fakturRevisi','sales'));
    }

    public function createRequestFaktur(){
        $admin = Auth()->user()->id;
		$user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();

		if($memberToko){
			$sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->get();
		}else{
			$sales = Penjualan::all();
		}

        return view('dashboard.Faktur_pajak.createRequestFaktur',compact('sales'));
    }

    public function PostCreateFaktur(Request $request){

        $admin = Auth()->user()->id;

		$user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        DB::beginTransaction();

        try{

            $faktur = new Faktur_Pajak();
            $faktur->fid_penjualan = $request->no_faktur;
            $faktur->tanggal_permintaan = $request->date;
            $faktur->fid_group = $memberToko->fid_group;
            $faktur->fid_customer = $request->customer;
            $faktur->alamat = $request->alamat;
            $faktur->npwp = $request->npwp;
            $faktur->created_by = $admin;
            
            $faktur->save();

            if($faktur){

                $items = DetailPenjualan::where('fid_penjualan', $faktur->fid_penjualan)->get();

                foreach($items as $itm){

                    $item_faktur = new DetailItemFaktur();
                    $item_faktur->fid_item = $itm->id;
                    $item_faktur->fid_faktur_pajak = $faktur->id;
                    $item_faktur->qty = $itm->jumlah;
                    $item_faktur->created_by = $admin;
                    $item_faktur->save();
                    
                }
            }

            DB::commit();
            return response()->json([
                'message' => 'Request Faktur Berhasil Mohon menunggu',
                'data' => $faktur,
                'success' => 1
            ], 200);

        }catch(\Exception $e){
             
            DB::rollBack();

            return response()->json([
                'message' => 'Request Kamu gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);

        }
        
    }

    public function editItemFaktur($id){
        $dec = decrypt($id);
        $dtFaktur = Faktur_Pajak::where('id', $dec)->first();
        $item = DetailItemFaktur::where('fid_faktur_pajak', $dtFaktur->id)->get();

        return view('dashboard.Faktur_pajak.edit_item_faktur', compact('dtFaktur','item'));
    }

    public function postUpdateFakturItem(Request $request){
        $admin = Auth()->user()->id;

		$user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        DB::beginTransaction();
        
        try{
            $DataID = $request->id;
            $dtFaktur = Faktur_Pajak::where('id', $DataID)->first();
            $item = DetailItemFaktur::where('fid_faktur_pajak', $dtFaktur->id)->get();

            $dtFaktur->sub_total = $request->subtotal;
            $dtFaktur->total_dpp = $request->dpp_ppn;
            $dtFaktur->ppn = $request->ppn;
            $dtFaktur->total = $request->grandTotal;
            $dtFaktur->note = $request->note;

            $dtFaktur->save();

            if($dtFaktur){
                $dataItems = $request->Items;

                foreach($dataItems as $items){

                    $item = DetailItemFaktur::where('id', $items['Id'])->first();
                    $item->nominal = $items['nominal'];
                    $item->nominal_dpp = $items['nominal_dpp'];
                    $item->updated_by = $admin;
                    $item->save();

                }
            }

            DB::commit();
            return response()->json([
                'message' => 'Request Faktur Berhasil Mohon menunggu',
                'data' => [
                    'Faktur' => $dtFaktur,
                    'items' => $item
                ],
                'success' => 1
            ],200);


        }catch(\Exception $e){

            DB::rollBack();
            return response()->json([
                'message' => 'Request Kamu gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }
    }

    public function getDetail($id){
        
        $dtFaktur = Faktur_Pajak::where('id', $id)->first();

        return view('dashboard.Faktur_pajak.detailRequest', compact('dtFaktur'));
    }

    public function UploadFaktur(Request $request){
        $id = $request->dataId;
        $faktur = Faktur_Pajak::where('id', $id)->first();
        return view('dashboard.Faktur_pajak.updateFaktur', compact('faktur'));
    }

    public function PostUploadFaktur(Request $request){
        $admin = Auth()->user()->id;

		$user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
            $query->where('nama_role', 'Marketing');
        })->first();

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        $id = $request->dataId;

        DB::beginTransaction();
        try{
            $faktur = Faktur_Pajak::where('id', $id)->first();

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = 'faktur-'.$file->getClientOriginalName(); // Nama file asli

                $destination = public_path('Assets/faktur');

                if(!file_exists($destination)){
                    mkdir($destination, 0777, true);
                }
                $file->move($destination, $fileName);

                $path = 'Assets/faktur/'.$fileName;

                // Simpan data ke database
                // dd($path);
                $faktur->file_faktur =  $path;
                
            } else {
                return response()->json([
                    'message' => 'File tidak ditemukan!',
                    'success' => 0
                ], 400);
            }

            $faktur->no_faktur = $request->no_faktur;
            $faktur->status = 'Selesai';
            $faktur->updated_by = $admin;
            if($faktur->approval == 1){
                $faktur->approval = 0 ;
            }
            $faktur->save();

            DB::commit();
            return response()->json([
                'message' => 'Faktur Berhasil di upload',
                'data' => $faktur,
                'success' => 1
            ], 200);

        }catch(\Exception $e){                                                                       

            DB::rollBack();

            return response()->json([
                'message' => 'Faktur kamu gagal di upload',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }
        


    }

    public function RequestRevisi(Request $request){
        
        $admin = Auth()->user()->id;

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        if($memberToko){
			$sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', 0)->get();
		}else{
			$sales = Penjualan::all();
		}

        $id = $request->dataId;
        $faktur = Faktur_Pajak::where('id', $id)->first();
        return view('dashboard.Faktur_pajak.revisi_pajak', compact('faktur','sales'));
    }

    public function postRequestRevisi(Request $request){
        $admin = Auth()->user()->id;

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $id = $request->dataId;

        DB::beginTransaction();

        try{
            $faktur = Faktur_Pajak::where('id', $id)->first();
            $faktur->fid_penjualan = $request->invoice;
            $faktur->fid_customer = $request->customer;
            $faktur->alamat = $request->alamat;
            $faktur->npwp = $request->npwp;
            $faktur->tanggal_permintaan = $request->date;
            $faktur->note_pembatalan = $request->revisi_note;
            $faktur->status = 'Revisi';
            $faktur->created_by = $admin;
            $faktur->save();

            DB::commit();
            return response()->json([
                'message' => 'Request Revisi Faktur Berhasil Mohon menunggu',
                'data' => $faktur,
                'success' => 1
            ], 200);
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Request Revisi Faktur Anda gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }

    }

    public function Approved(Request $request){
        $admin = Auth()->user()->id;

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        

        $id = $request->dataId;

        DB::beginTransaction();

        try{
            $faktur = Faktur_Pajak::where('id', $id)->first();
            $faktur->approval = 1;
            $faktur->updated_by = $admin;
            $faktur->save();

            DB::commit();
            return response()->json([
                'message' => 'Approval Faktur Berhasil',
                'data' => $faktur,
                'success' => 1
            ], 200);
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Approval Faktur gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }
       

    }

    public function getviewDecline(Request $request){
        $admin = Auth()->user()->id;

        $id = $request->dataId;
        $faktur = Faktur_Pajak::where('id', $id)->first();
        return view('dashboard.Faktur_pajak.requestBatal', compact('faktur',));
    }
    
    public function RequestFakturDecline(Request $request){
        $admin = Auth()->user()->id;        

        $id = $request->dataId;
        $date = Carbon::now(); //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        DB::beginTransaction();

        try{
            $faktur = Faktur_Pajak::where('id', $id)->first();
            $faktur->approval = 0;
            $faktur->status = 'Dibatalkan';
            $faktur->note_pembatalan = $request->note;
            $faktur->tanggal_pembatalan = $y.'-'.$m.'-'.$d;
            $faktur->updated_by = $admin;
            $faktur->save();

            DB::commit();
            return response()->json([
                'message' => 'Pembatalan Faktur Berhasil',
                'data' => $faktur,
                'success' => 1
            ], 200);
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Pembatalan Faktur gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }
    }

    public function Decline(Request $request){
        $admin = Auth()->user()->id;        

        $id = $request->dataId;

        DB::beginTransaction();

        try{
            $faktur = Faktur_Pajak::where('id', $id)->first();
            $faktur->status = 'Request Ditolak';
            $faktur->updated_by = $admin;
            $faktur->save();

            DB::commit();
            return response()->json([
                'message' => 'Decline Faktur Berhasil',
                'data' => $faktur,
                'success' => 1
            ], 200);
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Decline Faktur gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }
    }

    public function viewformDelete(Request $request){
        $admin = Auth()->user()->id;

        $id = $request->dataId;
        $faktur = Faktur_Pajak::where('id', $id)->first();
        return view('dashboard.Faktur_pajak.Deleted', compact('faktur'));
    }

    public function Delete(Request $request){
         $admin = Auth()->user()->id;        

        $id = $request->dataId;

        DB::beginTransaction();

        try{
            $faktur = Faktur_Pajak::where('id', $id)->first();
            $faktur->deleted = 1;
            $faktur->alasan_delete = $request->note;
            $faktur->updated_by = $admin;
            $faktur->save();

            DB::commit();
            return response()->json([
                'message' => 'Hapus Faktur Berhasil',
                'data' => $faktur,
                'success' => 1
            ], 200);
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Hapus Faktur gagal dikirim',
                'data' => $request,
                'success' => 0,
                'error' => $e->getMessage()
            ],500);
        }
    }

    public function getDetailCustomer(Request $request){

        $dataID = $request->dataId;
        try{
            $penjualan = Penjualan::where('id', $dataID)->first();
            $customer = Customer::where('id',$penjualan->fid_customer)->first();

            return response()->json([
                'message' => "Data customer berhasil di ambil",
                'data' => $customer,
                'status' => 1
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                'message' => "Data customer gagal di ambil",
                'error' => $e->getMessage(),
                'status' => 0
            ], 200);
        }


    }

    
}
