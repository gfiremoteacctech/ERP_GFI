<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Refund;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\PenjualanPembayaran;
use App\Models\Barang_Alias;
use App\Models\Customer;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\Product;
use App\Models\DetailPembayaran;
use App\Models\Status_log_refund;
use Illuminate\Support\Carbon;
use App\Models\User_Log;
use App\Models\User;



class RefundController extends Controller
{
    public function __construct()
    {
        $this->middleware('logincek');
    }

    public function Refund(Request $request){
        $admin = Auth()->user()->id;
        
        $memberToko = GroupMember::where('fid_user', $admin)->first();
       
        $role = Auth()->user()->role_admin->nama_role;
		
		if($memberToko){
		    if($role == "Finance"){
			    $listGroupFinance = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			    $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();

			    $refund = Refund::whereIn('fid_group', $listGroupFinance)->where('approval_refund','0')->where('deleted', '0');
                $approval_refund = Refund::whereIn('fid_group', $listGroupFinance)->where('approval_refund', '1')->orderBy('tanggal', 'desc')->get();
                $cancel_refund = Refund::whereIn('fid_group', $listGroupFinance)->where('deleted', '1')->where('approval_refund','0')->orderBy('tanggal', 'desc')->get();

                $refund = $refund->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

                if($request->has('status_refund')){
                    if($request->status_refund == 0){
                        $refund = $refund->where('status','Menunggu');
                    }
                    if($request->status_refund == 1){
                        $refund = $refund->where('status','Disetujui');
                    }
                    if($request->status_refund == 2){
                        $refund = $refund->where('status','Ditolak');
                    }
                }

                return view('dashboard.Refund.index-refund', compact('listGroup','refund','approval_refund','cancel_refund'));

    		}else{
    			$refund = Refund::where('approval_refund','0')->where('deleted','0');
                $approval_refund = Refund::where('approval_refund','0')->whereNot('fid_group', '2')->orderBy('tanggal', 'desc')->get();
                $cancel_refund = Refund::where('deleted', '1')->whereNot('fid_group', '2')->where('approval_refund', '1')->orderBy('tanggal','desc')->get();  
                
                $refund = $refund->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

                if($request->has('status_refund')){
                    if($request->status_refund == 0){
                        $refund = $refund->where('status','Menunggu');
                    }
                    if($request->status_refund == 1){
                        $refund = $refund->where('status','Disetujui');
                    }
                    if($request->status_refund == 2){
                        $refund = $refund->where('status','Ditolak');
                    }
                }
                
                return view('dashboard.Refund.index-refund', compact('refund', 'approval_refund','cancel_refund'));
            }
		}else{
	        $refund = Refund::whereNot('fid_group', '2')->orderBy('tanggal','desc')->get();
            $approval_refund = Refund::where('approval_refund','0')->whereNot('fid_group', '2')->orderBy('tanggal', 'desc')->get();
            $cancel_refund = Refund::where('deleted', '1')->whereNot('fid_group', '2')->where('approval_refund', '1')->orderBy('tanggal','desc')->get();
            
            return view('dashboard.Refund.index-refund', compact('memberToko', 'admin', 'refund', 'approval_refund', 'cancel_refund'));
		}	
        
    }

    public function Refund_Create(){
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $customer = Customer::all();
        $product = Product::all();
        $group = GroupToko::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $penjualan = Penjualan::where('fid_group',  $memberToko->fid_group )->where('batal', '0')->whereNot('status', 'Belum dibayar')->get();
        //$penjualanPembayaran = DetailPembayaran::where('fid_penjualan', $admin)->first();

        return view('dashboard.Refund.create-refund', compact(
            'admin',
            'memberToko',
            'customer',
            'product',
            'group',
            'aliasProduct',
            'penjualan'
        ));
    }

    public function Refund_Create_Data(Request $request){
        $admin = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Membuat refund ";

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        if($memberToko->fid_group == 2){
            //dd($request);
        }

        $group = $memberToko->group()->first();
        $kodeGroup = $group->kode_invoice;
        $date = Carbon::parse();
        //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noRefund = 'TRIAL/REF/'.$kodeGroup.'/'.$y.'/'.$m.'/';

        $lastRefund = Refund::where('kode_refund', 'LIKE', '%'.$noRefund.'%')->orderBy('kode_refund','DESC')->first();

        if($lastRefund){
            $lastRefund = $lastRefund->no_faktur;
            $lastRefund = explode('/', $lastRefund);

            $lastRefund = sprintf("%04d", intval($lastRefund[count($lastRefund)-1]) + 1);
            $PrefixNoRefund = $noRefund.$d.'/'.$lastRefund;
        }else{
            $PrefixNoRefund = $noRefund.$d.'/'.'0001';
        }

        $refund  = new Refund();
        $refund-> kode_refund = $PrefixNoRefund;
        $refund-> tanggal = $request->tanggal;
        $refund-> keterangan = $request->keterangan;
        $refund-> nominal = $request->nominal;
        $refund-> fid_group = $memberToko->fid_group;
        $refund-> jenis_refund = $request->jenis_refund;
        $refund-> fid_penjualan = $request->fid_penjualan;
        $refund-> deleted = 0;
        $refund-> alasan_pembatalan_refund = 0;
        $refund-> approval_refund = 0;
        $refund-> status = 0;
        $refund-> nama_bank = $request->nama_bank;
        $refund-> kantor_cabang_bank = $request->cabang_bank;
        $refund-> no_rek = $request->no_rek;
        $refund-> nama_no_rek = $request->nama_no_rek;
        $refund-> created_by = $admin;
        $refund-> updated_by = $admin;
        
        //dd($request);
        $refund->save();
        $activity->save();

        return response()->json([
            'success' => 1,
            'message' => 'Data Refund berhasil dibuat',
            'data' => $refund,
        ]);

    }

    public function EditRefund(Request $request, $id){
        $admin = Auth()->user()->id;

        $dec = decrypt($id);

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $customer = Customer::all();
        $product = Product::all();
        $group = GroupToko::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $penjualan = Penjualan::where('fid_group',  $memberToko->fid_group )->where('batal', '0')->whereNot('status', 'Belum dibayar')->first();
        $refund = Refund::where('id', $dec)->first();

        return view('dashboard.Refund.edit-refund', compact(
            'memberToko',
            'customer',
            'product',
            'group',
            'aliasProduct',
            'penjualan',
            'refund'
        ));
    }

    public function getDataPenjualan(Request $request){
        $penjualan = Penjualan::where('id', $request->id)->first();
        $sisa = $penjualan->sisaPembayaran();
        $terbayar = DetailPembayaran::where('fid_penjualan', $request->id)->sum('total_bayar');
        $penjualan->sisa = $sisa;
        $penjualan->terbayar = $terbayar;
        
        return response()->json([
            'success' => 1,
            'message' => 'Data Penjualan Berhasil diambil',
            'data' => $penjualan
        ]);
    }

    public function getDataPenjualanPembayaran(Request $request){
        $penjualanPembayaran = PenjualanPembayaran::where('fid_penjualan',$request->id)->first();
        $sisa = $penjualanPembayaran->sisaPembayaran();
        $terbayar = PenjualanPembayaran::where('fid_penjualan', $request->id)->sum('total_bayar');
        $penjualanPembayaran->sisa = $sisa;
        $penjualanPembayaran->terbayar = $terbayar;
        
        return response()->json([
            'success'   => 1,
            'message' => "Data Penjualan Pembayaran Berhasil Diambil",
            'data' => $penjualanPembayaran
        ]);
    }

    public function Refund_Results($id){
        $dec = decrypt($id);
        $refund = Refund::findOrFail($dec);
        $admin = $refund->created_by;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->logo_toko;
        if(isset($group->logo_toko_alter)){
            $alterLogo = $group->logo_toko_alter;
        }

        $salesInfo = User::where('id', $admin)->first();

        if(isset($alterLogo)){
            return view('dashboard.part-lain.Refund', compact('refund', 'kodeGroup', 'salesInfo', 'alterLogo','memberToko'));
        }else{
            return view('dashboard.part-lain.Refund', compact('refund', 'kodeGroup', 'salesInfo','memberToko'));
        }
    }
    
    public function requestCancelRefund(Request $request, $id){
        $user = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;
        
        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Melakukan Pembatalan Refund".$request->log;

        $refund = Refund::find($id);
        
        if($role == "Finance"){
            $refund->approval_refund = false;
            $refund->status = 2;
        }else{
            $refund->deleted = true;
            $refund->approval_refund = false;
            $refund->status = 3;
        }
        $refund->alasan_pembatalan_refund = $request->alasan_pembatalan_refund;
    
        
        $refund->save();
        $activity->save();

        return response()->json(['success' => 1, 'data' => $refund]);
        //dd($refund, $request);
        
    }

    public function postStatusRefund(Request $request){
        $admin = Auth()->user()->id;
        $refund = Refund::where('id', $request->id)->first();

        $status_print = Status_log_refund::where('fid_refund', $refund->id)->latest()->first();

        $status = new Status_log_refund();
        $status->fid_refund = $refund->id;
        $status->tanggal_cetak = Carbon::now()->format('d-m-y');
        $status->user_cetak = $admin;
        if($status_print == null){
            $status->cetak_ke = 1;
        }else{
            $status->cetak_ke = $status_print->cetak_ke + 1;
        }

        $status->status = "Sudah Di Print";

        $status->save();

        return response()->json([
            'status' => 1,
            'message' => 'berhasil',
        ]);
    }

    public function approveRefund(Request $request){
        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;
        
        $refundObj = Refund::where('id', $request->id)->first();
        $refundObj->approval_refund = 1;
        $refundObj->status = 1;
        $refundObj->updated_by = $admin;
        
        $refundObj->save();
        
        return response()->json([
            'status' => 1,
            'message' => 'refund berhasil di approve',
        ]);
    }
    
    public function rejectRefund(Request $request){
        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;
        
        $refundObj = Refund::where('id', $request->id)->first();
        $refundObj->status = 2;
        $refundObj->alasan_pembatalan_refund = $request->alasan;
        $refundObj->updated_by = $admin;
        
        $refundObj->save();
        
        return response()->json([
            'status' => 1,
            'message' => 'refund berhasil di tolak',
        ]);
    }

    public function CreateRefundWord($id){
        $templateDoc = new TemplateProcessot('Assets/file/refund.docx');
    }
}
