<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\User_Role;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\PotonganPenjualan;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use App\Models\User_Log;
use App\Models\AlurKas;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\DetailPenjualan;
use App\Models\Product;
use App\Models\Barang_Alias;
use App\Models\DetailPembayaran;
use App\Models\MetodePembayaran;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;


class FinanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('logincek');
    }

    // public function daftarPelunasan(Request $request)
    // {
    //     $admin = Auth()->user()->id;
    //     $role = Auth()->user()->role_admin->nama_role;
    //     $user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
    //         $query->where('nama_role', 'Finance');
    //     })->first();

    //     $memberToko = GroupMember::where('fid_user', $admin)->first();


    //     if ($role == "Finance") {

    //         $listGroupFinance = GroupMember::where('fid_user', $admin)->get(['fid_group']);
    //         $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
    //         $metodeTerkait = MetodePembayaran::whereIn('fid_group', $listGroupFinance)->orWhere('fid_group', 0)->get(['id']);
    //         // dd($metodeTerkait);
    //         $listMetode = MetodePembayaran::whereIn('fid_group', $listGroupFinance)->get();
    //         $daftarPembayaran = DetailPembayaran::whereIn('type_pembayaran', $metodeTerkait)->where('diperiksa', 0)->where('deleted', 0);
    //         $memberToko = GroupMember::where('fid_user', $admin)->first();

    //          if ($request->has('metode')) {
    //             if ($request->metode != '0') {
    //                 $daftarPembayaran = DetailPembayaran::where('type_pembayaran', $request->motode)->where('diperiksa', 0)->where('deleted', 0);
    //             }else{
    //                 $daftarPembayaran= $daftarPembayaran;
    //             }
    //         }



    //         if ($request->has('periode')) {
    //             $periode = $request->periode;
    //             $periode = explode(" / ", $periode);
    //             $startDate = $periode[0];
    //             $endDate = $periode[1];
    //         } else {
    //             $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
    //             $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();
    //             $request->periode = $startDate . " / " . $endDate;
    //         }
    //         //dd($listGroup);

    //         $daftarPembayaran = $daftarPembayaran->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);



    //         if ($request->has('group_toko')) {
    //             if ($request->group_toko !== '0') {

    //                $daftarPembayaran = DetailPembayaran::whereHas('penjualan', function($query) use($request){
    //                     $query->where('fid_group', $request->group_toko);
    //                });

    //                 if ($request->has('term')) {
    //                     $inCriteria = [];

    //                     $pembayaranBasedOnKeterangan = DetailPembayaran::whereHas('penjualan', function($query) use($request){
    //                         $query->where('fid_group', $request->group_toko);
    //                     })->where('diperiksa', '0')->where('deleted', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($pembayaranBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $pembayaranBasedOnNoFak = DetailPembayaran::whereHas('penjualan', function($query) use($request){
    //                         $query->where('fid_group', $request->group_toko)->where('no_faktur', 'LIKE', "%" . $request->term . "%");
    //                     })->where('diperiksa', '0')->where('deleted', '0')->get(['id']);

    //                     foreach ($pembayaranBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }



    //                     $inCriteria = array_unique($inCriteria);

    //                     $daftarPembayaran = $daftarPembayaran->whereIn('id', $inCriteria);
    //                 }
    //             } 
    //         } else {
    //              if ($request->has('term')) {
    //                     $inCriteria = [];

    //                     $pembayaranBasedOnKeterangan = DetailPembayaran::whereHas('penjualan', function($query) use($listGroupFinance){
    //                         $query->whereIn('fid_group', $listGroupFinance);
    //                     })->where('diperiksa', '0')->where('deleted', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($pembayaranBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $pembayaranBasedOnNoFak = DetailPembayaran::whereHas('penjualan', function($query) use($request,$listGroupFinance){
    //                         $query->whereIn('fid_group', $listGroupFinance)->where('no_faktur', 'LIKE', "%" . $request->term . "%");
    //                     })->where('diperiksa', '0')->where('deleted', '0')->get(['id']);

    //                     foreach ($pembayaranBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }



    //                     $inCriteria = array_unique($inCriteria);

    //                     $daftarPembayaran = $daftarPembayaran->whereIn('id', $inCriteria);
    //                 }
    //         }

    //         $daftarPembayaran = $daftarPembayaran->orderBy('tanggal', 'desc')->get();

    //         return view('dashboard.finance_panel.daftar_pelunasan', compact('listGroup', 'listMetode', 'daftarPembayaran', 'memberToko'));
    //     } else {
    //         //berarti developer / direktur
    //     }
    // }

    public function daftarPelunasan(Request $request)
    {
        $admin = auth()->id();
        $role = auth()->user()->role_admin->nama_role;

        if ($role !== 'Finance') {
            // Jika bukan finance, bisa diarahkan ke view lain / abort.
            abort(403, 'Akses ditolak');
        }

        // Data group dan metode
        $listGroupFinance = GroupMember::where('fid_user', $admin)->pluck('fid_group');
        $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
        $listMetode = MetodePembayaran::whereIn('fid_group', $listGroupFinance)->get();
        $metodeTerkait = MetodePembayaran::whereIn('fid_group', $listGroupFinance)
            ->orWhere('fid_group', 0)
            ->pluck('id');

        // Periode
        if ($request->filled('periode')) {
            [$startDate, $endDate] = explode(" / ", $request->periode);
        } else {
            $startDate = now()->startOfYear()->toDateString();
            $endDate = now()->endOfYear()->toDateString();
            $request->merge(['periode' => "$startDate / $endDate"]);
        }

        // Query dasar pembayaran
        $daftarPembayaran = DetailPembayaran::with('penjualan')
            ->whereIn('type_pembayaran', $metodeTerkait)
            ->where('diperiksa', 0)
            ->where('deleted', 0)
            ->whereBetween('tanggal', [$startDate, $endDate]);

        // Filter metode pembayaran
        if ($request->filled('metode') && $request->metode != '0') {
            $daftarPembayaran->where('type_pembayaran', $request->metode);
        }

        // Filter berdasarkan group toko
        if ($request->filled('group_toko') && $request->group_toko !== '0') {
            $daftarPembayaran->whereHas('penjualan', function ($q) use ($request) {
                $q->where('fid_group', $request->group_toko);
            });
        } else {
            // jika tidak spesifik group_toko, batasi dengan group finance
            $daftarPembayaran->whereHas('penjualan', function ($q) use ($listGroupFinance) {
                $q->whereIn('fid_group', $listGroupFinance);
            });
        }

        // Filter berdasarkan kata kunci
        if ($request->filled('term')) {
            $term = $request->term;
            $daftarPembayaran->where(function ($q) use ($term) {
                $q->where('keterangan', 'LIKE', "%$term%")
                    ->orWhereHas('penjualan', function ($query) use ($term) {
                        $query->where('no_faktur', 'LIKE', "%$term%");
                    });
            });
        }

        // Ambil data akhir
        $daftarPembayaran = $daftarPembayaran->orderBy('tanggal', 'desc')->get();
        $memberToko = GroupMember::where('fid_user', $admin)->first();

        return view('dashboard.finance_panel.daftar_pelunasan', compact(
            'listGroup',
            'listMetode',
            'daftarPembayaran',
            'memberToko'
        ));
    }


    public function getDataPembayaran(Request $request)
    {
        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;
        if ($role == "Finance") {
            $pembayaran = DetailPembayaran::where('id', $request->id)->first();

            $infoPenjualan = $pembayaran->penjualan;
            $listMetode = MetodePembayaran::where('fid_group', $infoPenjualan->fid_group)->where('deleted', 0)->orWhere('fid_group', 0)->get();

            return response()->json(['success' => 1, 'infoPembayaran' => $pembayaran, 'infoPenjualan' => $infoPenjualan, 'listMetode' => $listMetode]);
        }
    }

    public function updateAndVerifikasi(Request $request)
    {
        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;

        $activity = new User_Log();
        $activity->fid_user =  $admin;

        if ($role == "Finance") {
            $pembayaran = DetailPembayaran::where('id', $request->id)->first();

            $metode = MetodePembayaran::where('id', $request->type_pembayaran)->first();

            $pembayaran->tanggal = $request->tanggal;
            $pembayaran->type_pembayaran = $request->type_pembayaran;
            $pembayaran->total = join('', explode('.', $request->total));
            $pembayaran->total_ppn = join('', explode('.', $request->total_ppn));
            $pembayaran->total_bayar = join('', explode('.', $request->total_bayar));
            $pembayaran->keterangan = $request->keterangan;
            $pembayaran->updated_by = $admin;

            $penjualan = Penjualan::where('id', $pembayaran->fid_penjualan)->first();

            if ($pembayaran->save()) {
                $oldLogPotongan = PotonganPenjualan::where('fid_pembayaran', $pembayaran->id)->where('id', '>', 0)->delete();

                $activity->log = "Koreksi pembayaran penjualan dengan invoice -" . $penjualan->no_faktur;

                if ($metode->potongan_nominal > 0 && $metode->potongan_persen > 0) {
                    $totalPotongan = 0;
                    $logPotongan = new PotonganPenjualan();
                    $logPotongan->fid_pembayaran = $pembayaran->id;
                    $logPotongan->fid_jenis_pembayaran = $request->type_pembayaran;
                    $logPotongan->created_by = $admin;
                    $logPotongan->updated_by = $admin;
                    $totalPotongan = join('', explode('.', $request->total)) * $metode->potongan_persen / 100;
                    $totalPotongan = $totalPotongan + $metode->potongan_nominal;
                    $logPotongan->keterangan = "Potongan pembayaran transaksi - " . $penjualan->no_faktur;
                    $logPotongan->nominal = $totalPotongan;
                    $logPotongan->save();
                } else {
                    if ($metode->potongan_nominal > 0) {
                        $totalPotongan = 0;
                        $logPotongan = new PotonganPenjualan();
                        $logPotongan->fid_pembayaran = $pembayaran->id;
                        $logPotongan->fid_jenis_pembayaran = $request->type_pembayaran;
                        $logPotongan->created_by = $admin;
                        $logPotongan->updated_by = $admin;
                        $totalPotongan = $metode->potongan_nominal;
                        $logPotongan->keterangan = "Potongan pembayaran transaksi - " . $penjualan->no_faktur;
                        $logPotongan->nominal = $totalPotongan;
                        $logPotongan->save();
                    } else if ($metode->potongan_persen > 0) {
                        $totalPotongan = 0;
                        $logPotongan = new PotonganPenjualan();
                        $logPotongan->fid_pembayaran = $pembayaran->id;
                        $logPotongan->fid_jenis_pembayaran = $request->type_pembayaran;
                        $logPotongan->created_by = $admin;
                        $logPotongan->updated_by = $admin;
                        $totalPotongan = join('', explode('.', $request->total)) * $metode->potongan_persen / 100;
                        $logPotongan->keterangan = "Potongan pembayaran transaksi - " . $penjualan->no_faktur;
                        $logPotongan->nominal = $totalPotongan;
                        $logPotongan->save();
                    }
                }

                $activity->save();

                $sumPembayaran  = DetailPembayaran::where('fid_penjualan', $pembayaran->fid_penjualan)->sum('total_bayar');

                $penjualan->update();
            }
        }
    }

    public function recheckPayment()
    {
        $penjualan = Penjualan::all();
        $listChanged = [];
        foreach ($penjualan as $jual) {
            $payment = DetailPembayaran::where('fid_penjualan', $jual->id)->get();
            if (count($payment) > 0) {
            }
        }
    }

    public function confirmPembayaran(Request $request)
    {
        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;

        $activity = new User_Log();
        $activity->fid_user =  $admin;


        $pembayaran = DetailPembayaran::where('id', $request->id)->first();
        $penjualan = Penjualan::where('id', $pembayaran->fid_penjualan)->first();
        $sumPembayaran  = DetailPembayaran::where('fid_penjualan', $pembayaran->fid_penjualan)->sum('total_bayar');

        if ($sumPembayaran >= $penjualan->grand_total) {
            $penjualan->status = 'Lunas';
            $penjualan->update();
        } else {
            $penjualan->status = 'Kurang bayar';
            $penjualan->update();
        }
    }


    public function DeletedPembayaran(Request $request)
    {
        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;
        DB::beginTransaction();
        try{
            $activity = new User_Log();
            $activity->fid_user =  $admin;

            if ($role == "Finance") {
                $pembayaran = DetailPembayaran::where('id', $request->id_payment)->first();
                $penjualan = Penjualan::where('id', $pembayaran->fid_penjualan)->first();
                $pembayaran->deleted = 1;
                $pembayaran->alasan_delete = $request->alasan_pembatalan;
                $pembayaran->save();

                $activity->log = "Menghapus pembayaran penjualan dengan invoice -" . $penjualan->no_faktur;
                $activity->save();
            }

            DB::commit();
            return response()->json([
                'success' => 1,
                'msg' => 'Pembayaran berhasil dihapus'
            ],200);
        }catch(\Exception $e){
            return response()->json(['success' => 0, 'msg' => $e->getMessage()],500);
        }
       
    }
}
