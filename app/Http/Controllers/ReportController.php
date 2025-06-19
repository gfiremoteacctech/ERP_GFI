<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MetodePembayaran;
use App\Models\User;
use App\Models\User_Role;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\PotonganPenjualan;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use App\Models\User_log;
use App\Export\ExportPenjualan;
use App\Export\ExportPenjualanSummary;
use App\Export\ExportPenjualanSummaryPPN;
use App\Export\ExportPenjualanSummaryNonPPN;
use App\Export\ExportTagihanPenjualan;
use App\Models\AlurKas;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\DetailPenjualan;
use App\Models\DetailPembayaran;
use App\Models\Product;
use App\Models\Barang_Alias;
use App\Models\Customer;
use App\Models\Refund;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ReportController extends Controller
{
	//
	public function __construct()
	{
		$this->middleware('logincek');
	}

	public function reportPotonganTransaksi(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		if ($memberToko) {
			$metodeBayar = MetodePembayaran::where('fid_group', $memberToko->fid_group)->orWhere('fid_group', 0)->orderBy('id', 'DESC')->get();
		} else {
			$metodeBayar = MetodePembayaran::orderBy('id', 'DESC')->get();
		}

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		$listPotongan = PotonganPenjualan::where('created_at', '>=', $startDate)->where('created_at', '<=', $endDate);

		if ($request->has('jenis_pembayaran')) {
			$listPotongan->where('fid_jenis_pembayaran', 'like', $request->jenis_pembayaran);
			//dd($date, $request->jenis_pembayaran);
		}

		$listPotongan = $listPotongan->get();
		//dd($listPotongan);

		return view('dashboard.report.report-potongan-transaksi', compact('metodeBayar', 'listPotongan', 'startDate', 'endDate'));
	}

	public function reportPenjualan(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);

			if (count($multiGroup) > 1) {

				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;
				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereNot('fid_group', '2')->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
					}
				} else {
					if ($admin == 32) {
						//dd($multiGroup);
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					}
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
			} else {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan', compact('startDate', 'endDate', 'listPenjualan', 'status'));
			}
		} else {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPenjualan = $listPenjualan->where('status', 'Lunas');
				}
			}


			$listPenjualan = $listPenjualan->get();

			return view('dashboard.report.report-penjualan', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
		}
	}

	public function exportPenjualan(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		$group = 0;

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($request->has('status')) {
			$status = $request->status;
		}

		if ($request->has('group')) {
			$group = $request->group;
		}

		return Excel::download(new ExportPenjualan($startDate, $endDate, $status, $group), 'report-penjualan.xlsx');
	}

	public function reportPenjualanSummary(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			//dd($multiGroup, $admin);
			if (count($multiGroup) > 1) {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
					}
				} else {
					$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}


				$listPenjualan = $listPenjualan->get();
				// dd($listPenjualan);
				return view('dashboard.report.report-penjualan-summary', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
			} else {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan-summary', compact('startDate', 'endDate', 'listPenjualan', 'status', 'jenisTx'));
			}
		} else {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPenjualan = $listPenjualan->where('status', 'Lunas');
				}
			}

			$jenisTx = '';
			if ($request->has('jenis_tx')) {
				$jenisTx = $request->jenis_tx;
				if ($jenisTx == '1') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
				} else if ($jenisTx == '2') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
				} else if ($jenisTx == '3') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
				} else if ($jenisTx == '4') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
				} else {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
				}
			}


			$listPenjualan = $listPenjualan->get();

			return view('dashboard.report.report-penjualan-summary', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
		}
	}

	public function exportPenjualanSummary(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		$group = 0;
		$jenisTx = '0';

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($request->has('status')) {
			$status = $request->status;
		}

		if ($request->has('group')) {
			$group = $request->group;
		}

		if ($request->has('jenis_tx')) {
			$jenisTx = $request->jenis_tx;
		}

		return Excel::download(new ExportPenjualanSummary($startDate, $endDate, $status, $group, $jenisTx), 'report-penjualan-summary.xlsx');
	}

	public function reportPenjualanSummaryNonPPN(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			//dd($multiGroup, $admin);
			if (count($multiGroup) > 1) {
				$listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan1 =  $listPenjualan1->whereIn('fid_group', $multiGroup);
						$listPenjualan3 =  $listPenjualan3->whereIn('penjualan.fid_group', $multiGroup);
					} else {
						$listPenjualan1 =  $listPenjualan1->where('fid_group', $group);
						$listPenjualan3 =  $listPenjualan3->where('penjualan.fid_group', $group);
					}
				} else {
					$listPenjualan1 =  $listPenjualan1->whereIn('fid_group', $multiGroup);
					$listPenjualan3 =  $listPenjualan3->whereIn('penjualan.fid_group', $multiGroup);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', null);
					}
				}

				//$listPenjualan = ->get();
				$listPenjualanNonPPN = $listPenjualan1->where('ppn', '=', 0)->where('ppn_tercantum', 0)->get(['id'])->toArray();
				$listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan', 'LIKE', '%ppn%')->get(['penjualan.id'])->toArray();
				$listPenjualanNonPPN = collect($listPenjualanNonPPN)->pluck('id')->toArray();
				$listPenjualanPPNCustomBarang = collect($listPenjualanPPNCustomBarang)->pluck('id')->toArray();

				$listPenjualanValid = array_diff($listPenjualanNonPPN, $listPenjualanPPNCustomBarang);
				$listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->get();

				return view('dashboard.report.report-penjualan-summary-non-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
			} else {
				$listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				$listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0')->where('penjualan.fid_group', $memberToko->fid_group);

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
						$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', null);
					}
				}


				$listPenjualanNonPPN = $listPenjualan1->where('ppn', '=', 0)->where('ppn_tercantum', 0)->get(['id'])->toArray();
				$listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan', 'LIKE', '%ppn%')->get(['penjualan.id'])->toArray();
				$listPenjualanNonPPN = collect($listPenjualanNonPPN)->pluck('id')->toArray();
				$listPenjualanPPNCustomBarang = collect($listPenjualanPPNCustomBarang)->pluck('id')->toArray();

				$listPenjualanValid = array_diff($listPenjualanNonPPN, $listPenjualanPPNCustomBarang);
				$listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->get();

				return view('dashboard.report.report-penjualan-summary-non-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'jenisTx'));
			}
		} else {
			$listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan1 =  $listPenjualan1->whereNot('fid_group', '2');
					$listPenjualan3 =  $listPenjualan3->whereNot('penjualan.fid_group', '2');
				} else {
					$listPenjualan1 =  $listPenjualan1->where('fid_group', $group);
					$listPenjualan3 =  $listPenjualan3->where('penjualan.fid_group', $group);
				}
			} else {
				$listPenjualan1 =  $listPenjualan1->whereNot('fid_group', '2');
				$listPenjualan3 =  $listPenjualan3->whereNot('penjualan.fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
					$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
					$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
					$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
				}
			}

			$jenisTx = '';
			if ($request->has('jenis_tx')) {
				$jenisTx = $request->jenis_tx;
				if ($jenisTx == '1') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
					$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Marketplace');
				} else if ($jenisTx == '2') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
					$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Online Non-Marketplace');
				} else if ($jenisTx == '3') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
					$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Showroom');
				} else if ($jenisTx == '4') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
					$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', 'Proyek');
				} else {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
					$listPenjualan3 = $listPenjualan3->where('jenis_transaksi', null);
				}
			}

			$listPenjualanNonPPN = $listPenjualan1->where('ppn', '=', 0)->where('ppn_tercantum', 0)->get(['id'])->toArray();
			$listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan', 'LIKE', '%ppn%')->get(['penjualan.id'])->toArray();
			$listPenjualanNonPPN = collect($listPenjualanNonPPN)->pluck('id')->toArray();
			$listPenjualanPPNCustomBarang = collect($listPenjualanPPNCustomBarang)->pluck('id')->toArray();

			$listPenjualanValid = array_diff($listPenjualanNonPPN, $listPenjualanPPNCustomBarang);
			$listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->get();

			return view('dashboard.report.report-penjualan-summary-non-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
		}
	}

	public function exportPenjualanSummaryNonPPN(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		$group = 0;
		$jenisTx = '0';

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($request->has('status')) {
			$status = $request->status;
		}

		if ($request->has('group')) {
			$group = $request->group;
		}

		if ($reqiest->has('jenis_tx')) {
			$jenisTx = $request->jenis_tx;
		}

		return Excel::download(new ExportPenjualanSummaryNonPPN($startDate, $endDate, $status, $group, $jenisTx), 'report-penjualan-summary-non-ppn.xlsx');
	}

	public function reportPenjualanSummaryPPN(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			//dd($multiGroup, $admin);
			if (count($multiGroup) > 1) {
				$listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$listPenjualan2 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan1 =  $listPenjualan1->whereIn('fid_group', $multiGroup);
						$listPenjualan2 =  $listPenjualan2->whereIn('fid_group', $multiGroup);
						$listPenjualan3 =  $listPenjualan3->whereIn('penjualan.fid_group', $multiGroup);
					} else {
						$listPenjualan1 =  $listPenjualan1->where('fid_group', $group);
						$listPenjualan2 =  $listPenjualan2->where('fid_group', $group);
						$listPenjualan3 =  $listPenjualan3->where('penjualan.fid_group', $group);
					}
				} else {
					$listPenjualan1 =  $listPenjualan1->whereIn('fid_group', $multiGroup);
					$listPenjualan2 =  $listPenjualan2->whereIn('fid_group', $multiGroup);
					$listPenjualan3 =  $listPenjualan3->whereIn('penjualan.fid_group', $multiGroup);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
						$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Belum dibayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
						$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Kurang bayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
						$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Lunas');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Marketplace');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Online Non-Marketplace');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Showroom');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Proyek');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', null);
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', null);
					}
				}

				//$listPenjualan = ->get();
				$listPenjualanPPNField = $listPenjualan1->where('ppn', '>', 0)->get(['id']);
				$listPenjualanPPNTercantum = $listPenjualan2->where('ppn_tercantum', 1)->get(['id']);
				$listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan', 'LIKE', '%ppn%')->get(['penjualan.id']);

				$listPenjualanValid = [];
				foreach ($listPenjualanPPNField as $pfield) {
					array_push($listPenjualanValid, $pfield->id);
				}
				foreach ($listPenjualanPPNTercantum as $pcantum) {
					array_push($listPenjualanValid, $pcantum->id);
				}
				foreach ($listPenjualanPPNCustomBarang as $pbarang) {
					array_push($listPenjualanValid, $pbarang->id);
				}

				$listPenjualanValid = array_unique($listPenjualanValid);
				$listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->get();

				return view('dashboard.report.report-penjualan-summary-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
			} else {
				$listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				$listPenjualan2 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				$listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0')->where('penjualan.fid_group', $memberToko->fid_group);

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
						$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Belum dibayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
						$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Kurang bayar');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
						$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Lunas');
						$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Marketplace');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Online Non-Marketplace');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Showroom');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Proyek');
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
						$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', null);
						$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', null);
					}
				}


				$listPenjualanPPNField = $listPenjualan1->where('ppn', '>', 0)->get(['id']);
				$listPenjualanPPNTercantum = $listPenjualan2->where('ppn_tercantum', 1)->get(['id']);
				$listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan', 'LIKE', '%ppn%')->get(['penjualan.id']);

				$listPenjualanValid = [];
				foreach ($listPenjualanPPNField as $pfield) {
					array_push($listPenjualanValid, $pfield->id);
				}
				foreach ($listPenjualanPPNTercantum as $pcantum) {
					array_push($listPenjualanValid, $pcantum->id);
				}
				foreach ($listPenjualanPPNCustomBarang as $pbarang) {
					array_push($listPenjualanValid, $pbarang->id);
				}

				$listPenjualanValid = array_unique($listPenjualanValid);
				$listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->get();

				return view('dashboard.report.report-penjualan-summary-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'jenisTx'));
			}
		} else {
			$listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$listPenjualan2 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan1 =  $listPenjualan1->whereNot('fid_group', '2');
					$listPenjualan2 =  $listPenjualan2->whereNot('fid_group', '2');
					$listPenjualan3 =  $listPenjualan3->whereNot('penjualan.fid_group', '2');
				} else {
					$listPenjualan1 =  $listPenjualan1->where('fid_group', $group);
					$listPenjualan2 =  $listPenjualan2->where('fid_group', $group);
					$listPenjualan3 =  $listPenjualan3->where('penjualan.fid_group', $group);
				}
			} else {
				$listPenjualan1 =  $listPenjualan1->whereNot('fid_group', '2');
				$listPenjualan2 =  $listPenjualan2->whereNot('fid_group', '2');
				$listPenjualan3 =  $listPenjualan3->whereNot('penjualan.fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
					$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Belum dibayar');
					$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
					$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Kurang bayar');
					$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
					$listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Lunas');
					$listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
				}
			}

			$jenisTx = '';
			if ($request->has('jenis_tx')) {
				$jenisTx = $request->jenis_tx;
				if ($jenisTx == '1') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
					$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Marketplace');
					$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Marketplace');
				} else if ($jenisTx == '2') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
					$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Online Non-Marketplace');
					$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Online Non-Marketplace');
				} else if ($jenisTx == '3') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
					$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Showroom');
					$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Showroom');
				} else if ($jenisTx == '4') {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
					$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Proyek');
					$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Proyek');
				} else {
					$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
					$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', null);
					$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', null);
				}
			}


			$listPenjualanPPNField = $listPenjualan1->where('ppn', '>', 0)->get(['id']);
			$listPenjualanPPNTercantum = $listPenjualan2->where('ppn_tercantum', 1)->get(['id']);
			$listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan', 'LIKE', '%ppn%')->get(['penjualan.id']);

			$listPenjualanValid = [];
			foreach ($listPenjualanPPNField as $pfield) {
				array_push($listPenjualanValid, $pfield->id);
			}
			foreach ($listPenjualanPPNTercantum as $pcantum) {
				array_push($listPenjualanValid, $pcantum->id);
			}
			foreach ($listPenjualanPPNCustomBarang as $pbarang) {
				array_push($listPenjualanValid, $pbarang->id);
			}

			$listPenjualanValid = array_unique($listPenjualanValid);
			$listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->get();

			return view('dashboard.report.report-penjualan-summary-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
		}
	}

	public function exportPenjualanSummaryPPN(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		$group = 0;
		$jenisTx = '0';

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($request->has('status')) {
			$status = $request->status;
		}

		if ($request->has('group')) {
			$group = $request->group;
		}

		if ($reqiest->has('jenis_tx')) {
			$jenisTx = $request->jenis_tx;
		}

		return Excel::download(new ExportPenjualanSummaryPPN($startDate, $endDate, $status, $group, $jenisTx), 'report-penjualan-summary-ppn.xlsx');
	}

	public function reportPenjualanBatal(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			if (count($multiGroup) > 1) {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '1');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;
				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
					}
				} else {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan-batal', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
			} else {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '1')->where('fid_group', $memberToko->fid_group);
				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan-batal', compact('startDate', 'endDate', 'listPenjualan', 'status'));
			}
		} else {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '1');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPenjualan = $listPenjualan->where('status', 'Lunas');
				}
			}


			$listPenjualan = $listPenjualan->get();

			return view('dashboard.report.report-penjualan-batal', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
		}
	}

	public function reportPenjualanSummaryPerSales(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);

			if (count($multiGroup) > 1) {
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;
				if ($request->has('sales')) {
				} else {
					$listPenjualan = [];
					$group = 0;
					$sales = 0;
					$status = 0;
					$jenisTx = '';

					return view('dashboard.report.report-penjualan-summary-persales', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
				}

				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
					}
				} else {
					$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				if ($request->has('sales')) {
					$listPenjualan = $listPenjualan->where('fid_user', $request->sales);
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan-summary-persales', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
			} else {
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				if ($request->has('sales')) {
				} else {
					$listPenjualan = [];

					$group = 0;
					$sales = 0;
					$status = 0;
					$jenisTx = '';

					return view('dashboard.report.report-penjualan-summary-persales', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
				}

				$group = $memberToko->fid_group;

				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group)->where('fid_user', $admin);
				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPenjualan = $listPenjualan->where('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				if ($request->has('sales')) {
					$listPenjualan = $listPenjualan->where('fid_user', $request->sales);
				}



				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-penjualan-summary-persales', compact('startDate', 'endDate', 'listPenjualan', 'groupList', 'group', 'status', 'jenisTx'));
			}
		} else {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;

			if ($request->has('sales')) {
			} else {
				$listPenjualan = [];
				$sales = 0;
				$status = 0;
				$jenisTx = '';

				return view('dashboard.report.report-penjualan-summary-persales', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
			}


			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPenjualan = $listPenjualan->where('status', 'Lunas');
				}
			}

			$jenisTx = '';
			if ($request->has('jenis_tx')) {
				$jenisTx = $request->jenis_tx;
				if ($jenisTx == '1') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
				} else if ($jenisTx == '2') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
				} else if ($jenisTx == '3') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
				} else if ($jenisTx == '4') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
				} else {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
				}
			}

			if ($request->has('sales')) {
				$listPenjualan = $listPenjualan->where('fid_user', $request->sales);
			}

			$listPenjualan = $listPenjualan->get();

			return view('dashboard.report.report-penjualan-summary-persales', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group', 'jenisTx'));
		}
	}

	public function exportPenjualanPerSales(Request $request) {}

	public function reportPembelian(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			if (count($multiGroup) > 1) {
				$listPembelian = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;
					if ($request->group == 0) {
						$listPembelian =  $listPembelian->whereNot('fid_group', '2');
					} else {
						$listPembelian =  $listPembelian->where('fid_group', $group);
					}
				} else {
					$listPembelian =  $listPembelian->whereNot('fid_group', '2');
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPembelian = $listPembelian->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPembelian = $listPembelian->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPembelian = $listPembelian->where('status', 'Lunas');
					}
				}


				$listPembelian = $listPembelian->get();
				return view('dashboard.report.report-pembelian', compact('startDate', 'endDate', 'listPembelian', 'status', 'groupList', 'group'));
			} else {
				$listPembelian = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPembelian = $listPembelian->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPembelian = $listPembelian->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPembelian = $listPembelian->where('status', 'Lunas');
					}
				}


				$listPembelian = $listPembelian->get();
				return view('dashboard.report.report-pembelian', compact('startDate', 'endDate', 'listPembelian', 'status'));
			}
		} else {
			$listPembelian = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPembelian =  $listPembelian->whereNot('fid_group', '2');
				} else {
					$listPembelian =  $listPembelian->where('fid_group', $group);
				}
			} else {
				$listPembelian =  $listPembelian->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPembelian = $listPembelian->where('status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPembelian = $listPembelian->where('status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPembelian = $listPembelian->where('status', 'Lunas');
				}
			}


			$listPembelian = $listPembelian->get();

			return view('dashboard.report.report-pembelian', compact('startDate', 'endDate', 'listPembelian', 'status', 'groupList', 'group'));
		}
	}

	public function reportPembelianSummary(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			if (count($multiGroup) > 1) {
				$listPembelian = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;
					if ($request->group == 0) {
						$listPembelian =  $listPembelian->whereNot('fid_group', '2');
					} else {
						$listPembelian =  $listPembelian->where('fid_group', $group);
					}
				} else {
					$listPembelian =  $listPembelian->whereNot('fid_group', '2');
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPembelian = $listPembelian->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPembelian = $listPembelian->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPembelian = $listPembelian->where('status', 'Lunas');
					}
				}


				$listPembelian = $listPembelian->get();

				return view('dashboard.report.report-pembelian-summary', compact('startDate', 'endDate', 'listPembelian', 'status', 'groupList', 'group'));
			} else {
				$listPembelian = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPembelian = $listPembelian->where('status', 'Belum dibayar');
					} else if ($status == '2') {
						$listPembelian = $listPembelian->where('status', 'Kurang bayar');
					} else if ($status == '3') {
						$listPembelian = $listPembelian->where('status', 'Lunas');
					}
				}


				$listPembelian = $listPembelian->get();
				return view('dashboard.report.report-pembelian-summary', compact('startDate', 'endDate', 'listPembelian', 'status'));
			}
		} else {
			$listPembelian = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPembelian =  $listPembelian->whereNot('fid_group', '2');
				} else {
					$listPembelian =  $listPembelian->where('fid_group', $group);
				}
			} else {
				$listPembelian =  $listPembelian->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPembelian = $listPembelian->where('status', 'Belum dibayar');
				} else if ($status == '2') {
					$listPembelian = $listPembelian->where('status', 'Kurang bayar');
				} else if ($status == '3') {
					$listPembelian = $listPembelian->where('status', 'Lunas');
				}
			}


			$listPembelian = $listPembelian->get();

			return view('dashboard.report.report-pembelian-summary', compact('startDate', 'endDate', 'listPembelian', 'status', 'groupList', 'group'));
		}
	}

	public function reportLaporanPelunasan(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);

			if (count($multiGroup) > 1) {
				$listPenjualan = penjualan::whereBetween('tanggal', [$startDate, $endDate])
					->where('batal', '0')
					->whereNot('status', 'Belum dibayar')
					->whereNot('jenis_transaksi', 'Marketplace');
				// dd($listPenjualan->get());
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan = $listPenjualan->whereNot('fid_group', '2')->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan = $listPenjualan->where('fid_group', $group);
					}
				} else {
					$listPenjualan = $listPenjualan->whereIn('fid_group', $multiGroup);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Kurang bayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan = $listPenjualan->get();
				dd($listPenjualan);

				$resultData = [];

				foreach ($listPenjualan as $li => $list) {
					$data = new \stdClass();
					$data->inv = $list->no_faktur;
					$data->customer = $list->customer->nama_customer;

					$tglInv = Carbon::parse($list->tanggal);
					$pembayaran = DetailPembayaran::where('fid_penjualan', $list->id)
						->orderBy('tanggal', 'desc')->first();
					// dd($pembayaran->tanggal , $list->id, $list->tanggal);
					$lastPembayaran = Carbon::parse($pembayaran->tanggal);
					$rentanBayar = $tglInv->diffInDays($lastPembayaran);

					$data->tanggal_inv = $tglInv;
					$data->last_payment = $lastPembayaran;
					$data->ren_pay = $rentanBayar;
					$data->status = $list->status;

					$resultData[$li] = $data;
				}

				// dd($resultData);

				return view('dashboard.report.report-laporan-pelunasan', compact('startDate', 'endDate', 'resultData', 'group', 'status', 'groupList'));
			} else {
				$listPenjualan = penjualan::whereBetween('tanggal', [$startDate, $endDate])
					->where('batal', '0')
					->whereNot('status', 'Belum dibayar')
					->whereNot('jenis_transaksi', 'Marketplace')
					->where('fid_group', $memberToko->fid_group);
				// dd($listPenjualan->get());

				$groupList = GroupToko::where('id', $memberToko->fid_group)->get();
				$group = 0;

				if ($request->has('group')) {
					$group = $request->group;
					$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group);
				} else {
					$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Kurang bayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan = $listPenjualan->orderBy('tanggal', 'DESC')->get();
				// dd($listPenjualan);
				$resultData = [];

				foreach ($listPenjualan as $li => $list) {
					$data = new \stdClass();
					$data->inv = $list->no_faktur;
					$data->customer = $list->customer->nama_customer;

					$tglInv = Carbon::parse($list->tanggal);
					$pembayaran = DetailPembayaran::where('fid_penjualan', $list->id)
						->orderBy('tanggal', 'desc')->first();
					// dd($pembayaran->tanggal , $list->id, $list->tanggal);
					$lastPembayaran = Carbon::parse($pembayaran->tanggal);
					$rentanBayar = $tglInv->diffInDays($lastPembayaran);

					$data->tanggal_inv = $tglInv;
					$data->last_payment = $lastPembayaran;
					$data->ren_pay = $rentanBayar;
					$data->status = $list->status;

					$resultData[$li] = $data;
				}

				return view('dashboard.report.report-laporan-pelunasan', compact('startDate', 'endDate', 'listPenjualan', 'group', 'status', 'groupList','resultData'));
			}
		} else {

			$listPenjualan = penjualan::whereBetween('tanggal', [$startDate, $endDate])
				->where('batal', '0')
				->whereNot('status', 'Belum dibayar')
				->whereNot('jenis_transaksi', 'Marketplace');

			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				
				$listPenjualan =  $listPenjualan->where('fid_group', $group);
				
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
				} else if ($status == '2') {
					$listPenjualan = $listPenjualan->where('status', 'Lunas');
				}
			}

			$jenisTx = '';
			if ($request->has('jenis_tx')) {
				$jenisTx = $request->jenis_tx;
				if ($jenisTx == '1') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
				} else if ($jenisTx == '2') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
				} else if ($jenisTx == '3') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
				} else if ($jenisTx == '4') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
				}
			}


			$listPenjualan = $listPenjualan->get();
			$resultData = [];

			foreach ($listPenjualan as $li => $list) {
				$data = new \stdClass();
				$data->inv = $list->no_faktur;
				$data->customer = $list->customer->nama_customer;
				$tglInv = Carbon::parse($list->tanggal);
				$pembayaran = DetailPembayaran::where('fid_penjualan', $list->id)
					->orderBy('tanggal', 'desc')->first();
				// dd($pembayaran->tanggal , $list->id, $list->tanggal);
				$lastPembayaran = Carbon::parse($pembayaran->tanggal);
				$rentanBayar = $tglInv->diffInDays($lastPembayaran);
				$data->tanggal_inv = $tglInv;
				$data->last_payment = $lastPembayaran;
				$data->ren_pay = $rentanBayar;
				$data->status = $list->status;
				$resultData[$li] = $data;
			}

			return view('dashboard.report.report-laporan-pelunasan', compact('startDate', 'endDate', 'listPenjualan', 'group', 'status', 'groupList','resultData'));
		}
	}

	public function reportPenjualanCustomer(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';
		$group = 0;
		$customer = 0;
		$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
		$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();

		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);

			// dd($customerMulti);

			if (count($multiGroup) > 1) {
				$listPenjualan = Penjualan::where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();

				$recordPenjualan = Penjualan::pluck('fid_customer')->unique();
				$customerList = Customer::whereIn('fid_group', $multiGroup)->whereIn('id', $recordPenjualan)->first();



				$customerMulti = Customer::whereIn('fid_group', $multiGroup)->get();

				// dd($customerList);

				if ($request->has('startDate')) {
					$startDate = $request->startDate;
					$endDate = $request->endDate;
					$listPenjualan = $listPenjualan->whereBetween('tanggal', [$startDate, $endDate]);
				}

				if ($request->has('group')) {
					$group = $request->group;
					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
						$customerGroup = Customer::where('fid_group', '2')->first();
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
						$customerGroup = Customer::where('fid_group', $group)->first();
					}
				} else {
					$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
				}


				if ($request->has('customer')) {
					$customer = $request->customer;
					// dd($customer);
					if ($request->customer == 0) {
						$listPenjuala = $listPenjualan->where('fid_customer', $customerGroup->id);
					} else {
						$listPenjuala = $listPenjualan->where('fid_customer', $customer);
					}
				} else {
					$listPenjuala = $listPenjualan->where('fid_customer', $customerList);
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Kurang bayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan = $listPenjualan->get();
				// dd($listPenjualan);

				$resultData = [];
				$totalRenBayar = 0;
				$totalTransaksi = 0;
				foreach ($listPenjualan as $li => $list) {
					$data = new \stdClass();
					$data->inv = $list->no_faktur;
					$data->customer = $list->customer->nama_customer;

					$tglInv = Carbon::parse($list->tanggal);
					$pembayaran = DetailPembayaran::where('fid_penjualan', $list->id)
						->orderBy('tanggal', 'desc')->first();
					// dd($pembayaran->tanggal , $list->id, $list->tanggal);
					if ($pembayaran !== null) {
						$lastPembayaran = Carbon::parse($pembayaran->tanggal);
						$rentanBayar = $tglInv->diffInDays($lastPembayaran);
					} else {
						$rentanBayar = 0;
					}



					$data->tanggal_inv = $tglInv;
					$data->total = $list->grand_total;
					$data->ren_pay = $rentanBayar;
					$data->status = $list->status;

					$resultData[$li] = $data;

					$totalRenBayar += $rentanBayar;
					$totalTransaksi++;
				}

				$rataRataRentanBayar = $totalTransaksi > 0 ? $totalRenBayar / $totalTransaksi : 0;

				// dd($resultData);

				return view('dashboard.report.report-laporan-customer', compact(
					'startDate',
					'endDate',
					'resultData',
					'group',
					'status',
					'groupList',
					'customer',
					'customerList',
					'rataRataRentanBayar',
					'customerMulti'
				));
			} else {

				$listPenjualan = Penjualan::where('batal', '0')->where('fid_group', $memberToko->fid_group);
				$recordPenjualan = Penjualan::where('batal', '0')->where('fid_group', $memberToko->fid_group)->pluck('fid_customer')->unique();
				//dd($recordPenjualan);

				$customerList = Customer::where('fid_group', $memberToko->fid_group)->whereIn('id', $recordPenjualan)->first();

				$customerMulti = Customer::where('fid_group', $memberToko->fid_group)->get();
				$groupList = GroupToko::where('id', $memberToko->fid_group)->get();

				if ($request->has('startDate')) {
					$startDate = $request->startDate;
					$endDate = $request->endDate;
					$listPenjualan = $listPenjualan->whereBetween('tanggal', [$startDate, $endDate]);
				}

				if ($request->has('group')) {
					$group = $request->group;
					$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group);
				} else {
					$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group);
				}

				if ($request->has('customer')) {
					$customer = $request->customer;
					// dd($customer);
					if ($request->customer == 0) {
						$listPenjualan = $listPenjualan->where('fid_customer', $customerGroup->id);
					} else {
						$listPenjualan = $listPenjualan->where('fid_customer', $customer);
					}
				}

				if ($request->has('status')) {
					$status = $request->status;
					if ($status == '1') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Kurang bayar');
					} else if ($status == '2') {
						$listPenjualan = $listPenjualan->whereIn('status', 'Lunas');
					}
				}

				$jenisTx = '';
				if ($request->has('jenis_tx')) {
					$jenisTx = $request->jenis_tx;
					if ($jenisTx == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenisTx == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenisTx == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan = $listPenjualan->orderBy('tanggal', 'DESC')->get();
                //dd($listPenjualan);
				$resultData = [];
				$totalRenBayar = 0;
				$totalTransaksi = 0;
				foreach ($listPenjualan as $li => $list) {
					$data = new \stdClass();
					$data->inv = $list->no_faktur;
					$data->customer = $list->customer->nama_customer;

					$tglInv = Carbon::parse($list->tanggal);
					$pembayaran = DetailPembayaran::where('fid_penjualan', $list->id)
						->orderBy('tanggal', 'desc')->first();
					// dd($pembayaran->tanggal , $list->id, $list->tanggal);
					if ($pembayaran !== null) {
						$lastPembayaran = Carbon::parse($pembayaran->tanggal);
						$rentanBayar = $tglInv->diffInDays($lastPembayaran);
					} else {
						$rentanBayar = 0;
					}



					$data->tanggal_inv = $tglInv;
					$data->total = $list->grand_total;
					$data->ren_pay = $rentanBayar;
					$data->status = $list->status;

					$resultData[$li] = $data;

					$totalRenBayar += $rentanBayar;
					$totalTransaksi++;
				}

				$rataRataRentanBayar = $totalTransaksi > 0 ? $totalRenBayar / $totalTransaksi : 0;
				


				return view('dashboard.report.report-laporan-customer', compact(
					'startDate',
					'endDate',
					'resultData',
					'group',
					'status',
					'groupList',
					'customer',
					// 'customerList',
					'rataRataRentanBayar',
					// 'customerMulti'
				));
			}
		} else {
			$listPenjualan = Penjualan::where('batal', '0');
			$groupList = GroupToko::where('deleted', '0')->get();
			$recordPenjualan = Penjualan::pluck('fid_customer')->unique();
			$customerList = Customer::whereIn('id', $recordPenjualan)->first();

			if ($request->has('startDate')) {
				$startDate = $request->startDate;
				$endDate = $request->endDate;
				$listPenjualan = $listPenjualan->whereBetween('tanggal', [$startDate, $endDate]);
			}

			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
					$customerGroup = Customer::where('fid_group', '2')->first();
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
					$customerGroup = Customer::where('fid_group', $group)->first();
				}
			} else {
				$listPenjualan =  $listPenjualan->where('fid_group', '2');
			}

			if ($request->has('status')) {
				$status = $request->status;
				if ($status == '1') {
					$listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
				} else if ($status == '2') {
					$listPenjualan = $listPenjualan->where('status', 'Lunas');
				}
			}

			$jenisTx = '';
			if ($request->has('jenis_tx')) {
				$jenisTx = $request->jenis_tx;
				if ($jenisTx == '1') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
				} else if ($jenisTx == '2') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
				} else if ($jenisTx == '3') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
				} else if ($jenisTx == '4') {
					$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
				}
			}


			$listPenjualan = $listPenjualan->get();
			$resultData = [];
			$totalRenBayar = 0;
			$totalTransaksi = 0;

			foreach ($listPenjualan as $li => $list) {
				$data = new \stdClass();
				$data->inv = $list->no_faktur;
				$data->customer = $list->customer->nama_customer;
				$tglInv = Carbon::parse($list->tanggal);
				$pembayaran = DetailPembayaran::where('fid_penjualan', $list->id)
					->orderBy('tanggal', 'desc')->first();
				// dd($pembayaran->tanggal , $list->id, $list->tanggal);
				if ($pembayaran !== null) {
					$lastPembayaran = Carbon::parse($pembayaran->tanggal);
					$rentanBayar = $tglInv->diffInDays($lastPembayaran);
				} else {
					$rentanBayar = 0;
				}
				$data->tanggal_inv = $tglInv;
				$data->total = $list->grand_total;
				$data->ren_pay = $rentanBayar;
				$data->status = $list->status;
				$resultData[$li] = $data;
				$totalRenBayar += $rentanBayar;
				$totalTransaksi++;
			}

			$rataRataRentanBayar = $totalTransaksi > 0 ? $totalRenBayar / $totalTransaksi : 0;

			return view('dashboard.report.report-laporan-customer', compact(
				'startDate',
				'endDate',
				'resultData',
				'group',
				'status',
				'groupList',
				'customer',
				'customerList',
				'rataRataRentanBayar',
				// 'customerMulti'
			));
		}
	}

	public function getCustomer(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		try {
			$group = $request->fid_group;
			$recordPenjulan = Penjualan::pluck('fid_customer')->unique();
			$customer = Customer::where('fid_group', $group)->whereIn('id', $recordPenjulan)->get();

			return response()->json([
				'message' => "data customer berhasil di ambil",
				'data' => $customer

			], 200);
		} catch (\Exception $e) {
			return response()->json([
				'message' => "data customer gagal di ambil",
				'data' => $e->getMessage()
			], 500);
		}
	}

	public function reportKas(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$saldoPlusSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '1')->where('deleted', 0)->where('fid_group', $memberToko->fid_group)->sum('nominal');
			$saldoMinSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '0')->where('deleted', 0)->where('fid_group', $memberToko->fid_group)->sum('nominal');
			$saldoAwal = $saldoPlusSebelum - $saldoMinSebelum;

			$listAlurKas = AlurKas::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('fid_group', $memberToko->fid_group)->where('deleted', '0');

			if ($request->has('jenis')) {
				if ($request->jenis == 0) {
					$jenis = 0;
				} else if ($request->jenis == 1) {
					$listAlurKas = $listAlurKas->where('jenis', '0');
					$jenis = 1;
				} else {
					$listAlurKas = $listAlurKas->where('jenis', '1');
					$jenis = 2;
				}
			} else {
				$jenis = 0;
			}

			$listAlurKas = $listAlurKas->orderBy('tanggal', 'ASC')->get();
			//dd($memberToko);
			return view('dashboard.report.report-kas', compact('startDate', 'endDate', 'saldoAwal', 'listAlurKas', 'jenis'));
		} else {


			$groupList = GroupToko::where('deleted', '0')->get();

			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$saldoPlusSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '1')->where('deleted', '0')->sum('nominal');
					$saldoMinSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '0')->where('deleted', '0')->sum('nominal');
					$listAlurKas = AlurKas::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('deleted', '0');
				} else {
					$saldoPlusSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '1')->where('fid_group', $request->group)->where('deleted', '0')->sum('nominal');
					$saldoMinSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '0')->where('fid_group', $request->group)->where('deleted', '0')->sum('nominal');
					$listAlurKas = AlurKas::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('fid_group', $request->group)->where('deleted', '0');
				}
			} else {
				$group = 0;
				$saldoPlusSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '1')->where('deleted', '0')->sum('nominal');
				$saldoMinSebelum = AlurKas::where('tanggal', '<', $startDate)->where('jenis', '0')->where('deleted', '0')->sum('nominal');
				$listAlurKas = AlurKas::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('deleted', '0');
			}

			$saldoAwal = $saldoPlusSebelum - $saldoMinSebelum;



			if ($request->has('jenis')) {
				if ($request->jenis == 0) {
					$jenis = 0;
				} else if ($request->jenis == 1) {
					$listAlurKas = $listAlurKas->where('jenis', '0');
					$jenis = 1;
				} else {
					$listAlurKas = $listAlurKas->where('jenis', '1');
					$jenis = 2;
				}
			} else {
				$jenis = 0;
			}

			$listAlurKas = $listAlurKas->orderBy('tanggal', 'ASC')->get();

			return view('dashboard.report.report-kas', compact('startDate', 'endDate', 'saldoAwal', 'listAlurKas', 'jenis', 'groupList', 'group'));
		}
	}

	public function reportTagihanPenjualan(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			if (count($multiGroup) > 1) {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;
				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
					}
				} else {
					if ($admin == 32) {
						//dd($multiGroup);
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					}
				}


				$listPenjualan = $listPenjualan->get();
				return view('dashboard.report.report-tagihan-penjualan', compact('startDate', 'endDate', 'listPenjualan', 'groupList', 'group'));
			} else {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group)->orderBy('tanggal', 'DESC')->get();
				return view('dashboard.report.report-tagihan-penjualan', compact('startDate', 'endDate', 'listPenjualan'));
			}
		} else {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');

			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			$listPenjualan = $listPenjualan->orderBy('tanggal', 'DESC')->get();
			return view('dashboard.report.report-tagihan-penjualan', compact('startDate', 'endDate', 'groupList', 'group', 'listPenjualan'));
		}
	}

	public function exportTagihanPenjualan(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			if (count($multiGroup) > 1) {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
				$group = 0;
				if ($request->has('group')) {
					$group = $request->group;

					if ($request->group == 0) {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->where('fid_group', $group);
					}
				} else {
					if ($admin == 32) {
						//dd($multiGroup);
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					} else {
						$listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
					}
				}


				//$listPenjualan = $listPenjualan->whereNot('status', 'Lunas')->get();
				$listPenjualan = $listPenjualan->get();
				return Excel::download(new ExportTagihanPenjualan($listPenjualan), 'report-tagihan-penjualan.xlsx');
			} else {
				$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
				$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group)->orderBy('tanggal', 'DESC')->get();
				return Excel::download(new ExportTagihanPenjualan($listPenjualan), 'report-penjualan.xlsx');
			}
		} else {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');

			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			$listPenjualan = $listPenjualan->orderBy('tanggal', 'DESC')->get();
			return Excel::download(new ExportTagihanPenjualan($listPenjualan), 'report-tagihan-penjualan.xlsx');
		}
	}

	public function reportTagihanPembelian(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$listPenjualan = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group)->orderBy('tanggal', 'DESC')->get();
			return view('dashboard.report.report-tagihan-pembelian', compact('startDate', 'endDate', 'listPenjualan'));
		} else {
			$listPenjualan = Pembelian::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');

			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			$listPenjualan = $listPenjualan->orderBy('tanggal', 'DESC')->get();
			return view('dashboard.report.report-tagihan-pembelian', compact('startDate', 'endDate', 'groupList', 'group', 'listPenjualan'));
		}
	}

	public function reportPenjualanBarang(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}

		if ($memberToko) {
			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
			$listPenjualan = $listPenjualan->where('fid_group', $memberToko->fid_group)->leftJoin('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->orderBy('tanggal', 'ASC')->get();
			$listPenjualan = $listPenjualan->where('deleted', 0)->groupBy('fid_barang');

			$resultList = [];
			foreach ($listPenjualan as $itemCode => $list) {
				$productInfo = Product::where('id', $itemCode)->first();
				$hasAlias = Barang_Alias::where('fid_barang', $itemCode)->where('fid_group', $memberToko->fid_group)->first();
				$total = 0;
				$totalNominal = 0;
				foreach ($list as $k => $l) {
					if ($hasAlias !== null) {
						$l['nama'] = $hasAlias->alias;
					} else {

						if (isset($productInfo)) {
							$l['nama'] = $productInfo->nama_barang;
						} else {
							$l['nama'] = 'product tidak ada';
						}
					}
					$total = $total + $l->jumlah;
					$totalNominal = $totalNominal + $l->jumlah * $l->harga_barang;
				}
				$resObj = (object)[];
				if ($hasAlias !== null) {
					$resObj->itemName = $hasAlias->alias;
				} else {
					if (isset($productInfo)) {
						$resObj->itemName = $productInfo->nama_barang;
					} else {
						$resObj->itemName = 'product tidak ada';
					}
				}
				$resObj->total = $total;
				$resObj->total_nominal = $totalNominal;
				$resObj->entry = $list;

				array_push($resultList, $resObj);
			}

			$resultList = collect($resultList);
			if ($request->has('barang')) {
				if ($request->barang == "ASC") {
					$resultList = $resultList->sortBy('itemName');
				} else {
					$resultList = $resultList->sortByDesc('itemName');
				}
			}

			if ($request->has('jumlah')) {
				if ($request->jumlah == "ASC") {
					$resultList = $resultList->sortBy('total');
				} else {
					$resultList = $resultList->sortByDesc('total');
				}
			}

			if ($request->has('nominal')) {
				if ($request->nominal == "ASC") {
					$resultList = $resultList->sortBy('total_nominal');
				} else {
					$resultList = $resultList->sortByDesc('total_nominal');
				}
			}

			//dd($listPenjualan, $resultList);
			return view('dashboard.report.report-penjualan-barang', compact('startDate', 'endDate', 'listPenjualan', 'resultList'));
		} else {

			$listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');

			$groupList = GroupToko::where('deleted', '0')->get();
			$group = 0;
			if ($request->has('group')) {
				$group = $request->group;
				if ($request->group == 0) {
					$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
				} else {
					$listPenjualan =  $listPenjualan->where('fid_group', $group);
				}
			} else {
				$listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
			}

			$listPenjualan = $listPenjualan->leftJoin('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->orderBy('tanggal', 'ASC')->get();
			$listPenjualan = $listPenjualan->groupBy('fid_barang');
			$resultList = [];
			foreach ($listPenjualan as $itemCode => $list) {
				$productInfo = Product::where('id', $itemCode)->first();
				$total = 0;
				$totalNominal = 0;
				foreach ($list as $k => $l) {
					if (isset($productInfo)) {
						$l['nama'] = $productInfo->nama_barang;
					} else {
						$l['nama'] = $itemCode;
					}

					$totalNominal = $totalNominal + $l->jumlah * $l->harga_barang;
					$total = $total + $l->jumlah;
				}

				$resObj = (object)[];
				if (isset($productInfo)) {
					$resObj->itemName = $productInfo->nama_barang;
				} else {
					$resObj->itemName = $itemCode;
				}

				$resObj->total_nominal = $totalNominal;
				$resObj->total = $total;
				$resObj->entry = $list;

				array_push($resultList, $resObj);
			}

			$resultList = collect($resultList);

			if ($request->has('barang')) {
				if ($request->barang == "ASC") {
					$resultList = $resultList->sortBy('itemName');
				} else {
					$resultList = $resultList->sortByDesc('itemName');
				}
			}

			if ($request->has('jumlah')) {
				if ($request->jumlah == "ASC") {
					$resultList = $resultList->sortBy('total');
				} else {
					$resultList = $resultList->sortByDesc('total');
				}
			}

			if ($request->has('nominal')) {
				if ($request->nominal == "ASC") {
					$resultList = $resultList->sortBy('total_nominal');
				} else {
					$resultList = $resultList->sortByDesc('total_nominal');
				}
			}

			return view('dashboard.report.report-penjualan-barang', compact('startDate', 'endDate', 'groupList', 'group', 'listPenjualan',  'resultList'));
		}
	}

	public function reportPiutangBulanan(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$year = 0;
		if ($memberToko) {

			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
			
			if (count($groupList) == 1) {
				$group = $groupList[0]->id;
			} else {
				$group = 0;
			}

			if ($request->has('year')) {
				$year = $request->year;
			}
			if ($request->has('group')) {
				$group = $request->group;
			}

			$jenis = 0;
			if ($request->has('jenis_tx')) {
				$jenis = $request->jenis_tx;
			}


			$resultList = [];
			if ($year != 0) {
				$start = $year . '-01-01';
				$end = $year . '-12-31';
				$listPenjualan = Penjualan::selectRaw(
					'id,fid_group,YEAR(tanggal) tahun, MONTH(tanggal) bulan,jenis_transaksi,grand_total'
				)->where('tanggal', '>=', $start)->where('tanggal', '<=', $end)->where('batal', 0);

				if ($group != 0) {
					$listPenjualan = $listPenjualan->where('fid_group', $group);
				} else {
					$listPenjualan = $listPenjualan->whereIn('fid_group', $multiGroup);
				}

				if ($jenis !== 0) {
					if ($jenis == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenis == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenis == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenis == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan = $listPenjualan->get();
				$listPenjualan = $listPenjualan->groupBy('bulan');

				foreach ($listPenjualan as $m => $list) {
					$monthInfo = new \stdClass();
					$collection = collect($list);
					$total = $collection->sum('grand_total');
					$listId = $collection->pluck('id');
					$pembayaran = DetailPembayaran::whereIn('fid_penjualan', $listId)->sum('total_bayar');
					$sisa = $total - $pembayaran;
					$monthInfo->bulan = $m;
					$monthInfo->penjualan = $total;
					$monthInfo->uang_masuk = $pembayaran;
					$monthInfo->piutang = $sisa;
					$resultList[$m] = $monthInfo;
					//array_push($resultList, $monthInfo);
				}

				// Ambil daftar bulan dari $resultList
				$bulan = array_column($resultList, 'bulan');

				// Buat daftar bulan lengkap (1-12) dengan nama bulan
				$months = collect(range(1, 12))->mapWithKeys(fn($month) => [
					$month => Carbon::create(null, $month, 1)->translatedFormat('F')
				]);

				// Buat array default untuk data bulan lengkap (1-12) dengan nilai awal 0
				$penjualanData = array_fill(1, 12, 0);
				$uangMasukData = array_fill(1, 12, 0);
				$piutangData = array_fill(1, 12, 0);

				// Isi data sesuai dengan bulan yang ada di $resultList
				foreach ($resultList as $data) {
					$penjualanData[$data->bulan] = $data->penjualan;
					$uangMasukData[$data->bulan] = $data->uang_masuk;
					$piutangData[$data->bulan] = $data->piutang;
				}

				// Pastikan urutan bulan tetap benar
				ksort($penjualanData);
				ksort($uangMasukData);
				ksort($piutangData);

				// Konversi angka bulan ke nama bulan
				$bulanLabels = array_map(fn($num) => $months[$num] ?? '', array_keys($penjualanData));

				// Ambil nilai dataset dalam urutan yang benar
				$penjualanValues = array_values($penjualanData);
				$uangMasukValues = array_values($uangMasukData);
				$piutangValues = array_values($piutangData);

				// Struktur data untuk Chart.js
				$chartLaporan = [
					'labels' => $bulanLabels,
					'datasets' => [
						[
							'label' => 'Penjualan',
							'data' => $penjualanValues,
							'backgroundColor' => ['#81B5CF'],
							'borderWidth' => 1,
							'borderRadius' => 4
						],
						[
							'label' => 'Uang Masuk',
							'data' => $uangMasukValues,
							'backgroundColor' => ['#81CFA1'],
							'borderWidth' => 1,
							'borderRadius' => 4
						],
						[
							'label' => 'Piutang',
							'data' => $piutangValues,
							'backgroundColor' => ['#E9AF6D'],
							'borderWidth' => 1,
							'borderRadius' => 4
						],
					]
				];

				// dd($chartLaporan);
			}

			return view('dashboard.report.report-piutang-bulanan', compact('year', 'groupList', 'group',  'resultList', 'chartLaporan'));
		} else {
			$group = 0;
			$groupList = GroupToko::where('deleted', '0')->get();

			$resultList = [];
			return view('dashboard.report.report-piutang-bulanan', compact('year', 'groupList', 'group',  'resultList','chartLaporan'));
		}
	}

	public function reportPiutangMingguan(Request $request)
	{

		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$year = 0;
		$month = 0;
		$months = [];

		for ($i = 1; $i <= 12; $i++) {
			$months[$i] = Carbon::create(null, $i, 1)->translatedFormat('F');
		}


		if ($memberToko) {
			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
			if (count($groupList) == 1) {
				$group = $groupList[0]->id;
			} else {
				$group = 0;
			}

			if ($request->has('year')) {
				$year = $request->year;
			}
			if ($request->has('month')) {
				$month = $request->month;
			}
			if ($request->has('group')) {
				$group = $request->group;
			}

			$jenis = 0;
			if ($request->has('jenis_tx')) {
				$jenis = $request->jenis_tx;
			}


			$resultList = [];
			if ($year != 0 && $month != 0) {
				$periode = Carbon::create(null, $month, 1)->translatedFormat('F');

				$start = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
				$end = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();
				$listPenjualan = Penjualan::selectRaw(
					'id,
					fid_group,
					YEAR(tanggal) tahun, 
					MONTH(tanggal) bulan,
					WEEk(tanggal, 1) - WEEK(DATE_SUB(tanggal, INTERVAL DAYOFMONTH(tanggal)-1 DAY), 1) + 1 minggu,
					jenis_transaksi,
					grand_total'
				)->whereBetween('tanggal', [$start, $end])->where('batal', 0);

				if ($group != 0) {
					$listPenjualan = $listPenjualan->where('fid_group', $group);
				} else {
					$listPenjualan = $listPenjualan->whereIn('fid_group', $multiGroup);
				}

				if ($jenis !== 0) {
					if ($jenis == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenis == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenis == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenis == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan = $listPenjualan->get()->groupBy('minggu');

				foreach ($listPenjualan as $week => $list) {
					$weekInfo = new \stdClass();
					$collection = collect($list);
					$total = $collection->sum('grand_total');
					$listId = $collection->pluck('id');
					$pembayaran = DetailPembayaran::whereIn('fid_penjualan', $listId)->sum('total_bayar');
					$sisa = $total - $pembayaran;

					$weekInfo->minggu = $week;
					$weekInfo->penjualan = $total;
					$weekInfo->uang_masuk = $pembayaran;
					$weekInfo->piutang = $sisa;
					$resultList[$week] = $weekInfo;
				}

				// Ambil daftar minggu dari $resultList
				$minggu = array_column($resultList, 'minggu');

				// Buat daftar minggu (1-5) dengan label "Minggu ke-X"
				$weeks = collect(range(1, 5))->mapWithKeys(fn($week) => [
					$week => "Minggu ke-$week"
				]);

				// Buat array default untuk data minggu dengan nilai awal 0
				$penjualanData = array_fill(1, 5, 0);
				$uangMasukData = array_fill(1, 5, 0);
				$piutangData = array_fill(1, 5, 0);

				// Isi data sesuai dengan minggu yang ada di $resultList
				foreach ($resultList as $data) {
					$penjualanData[$data->minggu] = $data->penjualan;
					$uangMasukData[$data->minggu] = $data->uang_masuk;
					$piutangData[$data->minggu] = $data->piutang;
				}

				// Pastikan urutan minggu tetap benar
				ksort($penjualanData);
				ksort($uangMasukData);
				ksort($piutangData);

				// Konversi angka minggu ke label minggu
				$mingguLabels = array_map(fn($num) => $weeks[$num] ?? '', array_keys($penjualanData));

				// Ambil nilai dataset dalam urutan yang benar
				$penjualanValues = array_values($penjualanData);
				$uangMasukValues = array_values($uangMasukData);
				$piutangValues = array_values($piutangData);

				// Struktur data untuk Chart.js
				$WeekChart = [
					'labels' => $mingguLabels,
					'datasets' => [
						[
							'label' => 'Penjualan',
							'data' => $penjualanValues,
							'backgroundColor' => ['#81B5CF'],
							'borderWidth' => 1,
							'borderRadius' => 4
						],
						[
							'label' => 'Uang Masuk',
							'data' => $uangMasukValues,
							'backgroundColor' => ['#81CFA1'],
							'borderWidth' => 1,
							'borderRadius' => 4
						],
						[
							'label' => 'Piutang',
							'data' => $piutangValues,
							'backgroundColor' => ['#E9AF6D'],
							'borderWidth' => 1,
							'borderRadius' => 4
						],
					]
				];

				// dd($WeekChart);

				return view('dashboard.report.report-piutang-week', compact('year', 'month', 'group', 'resultList', 'WeekChart', 'groupList', 'periode', 'months'));
			}
		} else {
			$group = 0;
			$groupList = GroupToko::where('deleted', '0')->get();

			$resultList = [];
			return view('dashboard.report.report-piutang-week', compact('year', 'month', 'group', 'resultList', 'WeekChart', 'groupList', 'periode'));
		}
	}

	public function repairStampPenjualan(Request $request)
	{
		$user = Auth()->user();
		if ($user->role == 1 || $user->role == 3) {
			$listPenjualan = Penjualan::where('batal', '0')->get();

			foreach ($listPenjualan as $list) {
				$detail = DetailPenjualan::where('fid_penjualan', $list->id)->get();

				foreach ($detail as $dt) {
					$dt->created_at = $list->created_at;

					$dt->save();
				}
			}
			return response()->json(['success' => 'data sorted', 'data' => 'succesfully repaired']);
		}
	}

	public function reportRefund(Request $request)
	{
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();

		if ($request->has('startDate')) {
			$startDate = $request->startDate;
			$endDate = $request->endDate;
		} else {
			$startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
			$endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
		}
	}


	public function reportPiutangCustomer(Request $request){
		$admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$year = 0;
		if($memberToko){
			$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
			$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
			if (count($groupList) == 1) {
				$group = $groupList[0]->id;
			} else {
				$group = 0;
			}

			if ($request->has('year')) {
				$year = $request->year;
			}
			if ($request->has('group')) {
				$group = $request->group;
			}

			$jenis = 0;
			if ($request->has('jenis_tx')) {
				$jenis = $request->jenis_tx;
			}

			$resultData = [];

			if($year != 0){
				$start = $year . '-01-01';
				$end = $year . '-12-31';
				$listPenjualan = Penjualan::selectRaw(
					'id,
					fid_group,
					YEAR(tanggal) tahun, 
					MONTH(tanggal) bulan,
					jenis_transaksi,
					grand_total,
					(fid_customer) customer'
				)->whereBetween('tanggal', [$start, $end])->where('batal', 0);
				
				// dd($listPenjualan->get()->groupBy('customer'));

				if($group != 0){
					$listPenjualan = $listPenjualan::where('fid_group',$group);
				}else{
					$listPenjualan = $listPenjualan::whereIn('fid_group', $multiGroup);
				}

				if ($jenis !== 0) {
					if ($jenis == '1') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
					} else if ($jenis == '2') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
					} else if ($jenis == '3') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
					} else if ($jenis == '4') {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
					} else {
						$listPenjualan = $listPenjualan->where('jenis_transaksi', null);
					}
				}

				$listPenjualan =  $listPenjualan->get()->groupBy('customer');

				foreach($listPenjualan as $cus => $list){
					dd($list);
				}

			}
		}
	}
}
