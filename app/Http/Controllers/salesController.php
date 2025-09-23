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
use App\Models\MetodePembayaran;
use App\Models\PotonganPenjualan;
use App\Models\DetailPembelian;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User_Log;
use App\Models\User;
use App\Models\List_Item_Pengiriman;
use App\Models\Supplier;
use App\Models\Termin_penjualan;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Format;
use PDF;
use PhpParser\Node\Expr\List_;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendTerminReminderJob;
use App\Models\PengajuanKoreksiPenjualan;
use App\Models\PengajuanKoreksiPenjualanDetail;
use App\Models\PenjualanDikoreksi;
use App\Models\PenjualanDikoreksiDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use PhpParser\Node\Stmt\Foreach_;

class salesController extends Controller
{
    protected $client;
    protected $userKey;
    protected $passKey;
    public function __construct()
    {
        $this->client = new Client();
        $this->userKey = env('ZENZIVA_USERKEY');
        $this->passKey = env('ZENZIVA_PASSKEY');
        $this->middleware('logincek');
    }

    

       /**
     * Main sales data handler - displays sales transactions based on user role and group membership
     * 
     * This method determines the appropriate data scope based on:
     * - User's group membership (single/multiple groups)
     * - User role (Finance users get broader access)
     * - Whether user belongs to any group at all
     * 
     * @param Request $request HTTP request containing filters (date, payment type, search terms, etc.)
     * @return \Illuminate\View\View Sales dashboard view with filtered data
     */
    public function Sales(Request $request)
    {
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();

        // Handle users not assigned to any group (admin/super users)
        if (!$memberToko) {
            return $this->handleNoMemberToko($request);
        }

        // Get payment methods available to user's group
        $metodeList = MetodePembayaran::where('fid_group', $memberToko->fid_group)
            ->where('deleted', 0)
            ->orWhere('fid_group', 0)  // Include global payment methods
            ->orderBy('id', 'DESC')
            ->get();

        $multiGroupList = GroupMember::where('fid_user', $admin)->get();
        $role = Auth()->user()->role_admin->nama_role;

        // Finance users or users with multiple group access get broader data scope
        if ($role == "Finance" || count($multiGroupList) > 1) {
            return $this->handleMultiGroup($request, $admin, $metodeList);
        }

        // Regular users see only their single group's data
        return $this->handleSingleGroup($request, $memberToko, $metodeList);
    }

    /**
     * Handle users without group membership (admin/super users)
     * These users can see all data across all groups with full filtering capabilities
     * 
     * @param Request $request HTTP request with filters
     * @return \Illuminate\View\View Sales view with all groups data
     */
    private function handleNoMemberToko($request)
    {
        // Get all payment methods and groups for admin users
        $metodeList = MetodePembayaran::where('deleted', 0)->orderBy('id', 'DESC')->get();
        $listGroup = GroupToko::all();

        [$startDate, $endDate] = $this->getDateRange($request);

        // Initialize queries for different sales statuses
        $sales = Penjualan::where('approval', '1')->where('batal', '0');        // Approved, not cancelled
        $aprovSO = Penjualan::where('approval', '0')->where('batal', '1');      // Pending approval
        $SOCencel = Penjualan::where('batal', '1')->where('approval', '1');     // Cancelled orders
        $RevisiSO = PengajuanKoreksiPenjualan::query();                         // Revision requests

        // Apply all filters to the queries
        $this->applyDateFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $startDate, $endDate);
        $this->applyPaymentFilter([$sales, $aprovSO, $SOCencel], $request);
        $this->applyGroupFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $request);
        $this->applySearchFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $request);
        $this->applySorting($sales, $request);

        return $this->buildResponse($sales, $aprovSO, $SOCencel, $RevisiSO, $metodeList, $listGroup);
    }

    /**
     * Handle Finance users or users with multiple group memberships
     * These users can see data from all their assigned groups
     * 
     * @param Request $request HTTP request with filters
     * @param int $admin User ID
     * @param Collection $metodeList Available payment methods
     * @return \Illuminate\View\View Sales view with multi-group data
     */
    private function handleMultiGroup($request, $admin, $metodeList)
    {
        // Get all groups this user belongs to
        $listGroupFinance = GroupMember::where('fid_user', $admin)->pluck('fid_group');
        $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();

        // Initialize queries scoped to user's groups
        $sales = Penjualan::whereIn('fid_group', $listGroupFinance)->where('approval', '1')->where('batal', '0');
        $aprovSO = Penjualan::whereIn('fid_group', $listGroupFinance)->where('approval', '0')->where('batal', '1');
        $SOCencel = Penjualan::whereIn('fid_group', $listGroupFinance)->where('batal', '1')->where('approval', '1');
        $RevisiSO = PengajuanKoreksiPenjualan::whereIn('fid_group', $listGroupFinance);

        [$startDate, $endDate] = $this->getDateRange($request);

        // Apply filters with group context
        $this->applyDateFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $startDate, $endDate);
        $this->applyPaymentFilter([$sales, $aprovSO, $SOCencel], $request);
        $this->applyGroupFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $request, $listGroupFinance);
        $this->applySearchFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $request, $listGroupFinance);
        $this->applySorting($sales, $request);

        return $this->buildResponse($sales, $aprovSO, $SOCencel, $RevisiSO, $metodeList, $listGroup);
    }

    /**
     * Handle regular users with single group membership
     * These users can only see data from their assigned group
     * 
     * @param Request $request HTTP request with filters
     * @param GroupMember $memberToko User's group membership record
     * @param Collection $metodeList Available payment methods
     * @return \Illuminate\View\View Sales view with single group data
     */
    private function handleSingleGroup($request, $memberToko, $metodeList)
    {
        // Initialize queries scoped to user's single group
        $sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0');
        $aprovSO = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '1');
        $SOCencel = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', '1')->where('approval', '1');
        $RevisiSO = PengajuanKoreksiPenjualan::where('fid_group', $memberToko->fid_group);

        [$startDate, $endDate] = $this->getDateRange($request);

        // Apply filters (note: uses single group search filter)
        $this->applyDateFilter([$sales, $aprovSO, $SOCencel, $RevisiSO], $startDate, $endDate);
        $this->applyPaymentFilter([$sales], $request);  // Only apply to main sales query
        $this->applySearchFilterSingle([$sales, $aprovSO, $SOCencel, $RevisiSO], $request, $memberToko->fid_group);
        $this->applySorting($sales, $request);

        return $this->buildResponse($sales, $aprovSO, $SOCencel, $RevisiSO, $metodeList);
    }

    /**
     * Extract date range from request parameters
     * Checks multiple possible date field names and returns start/end dates
     * 
     * @param Request $request HTTP request
     * @return array [startDate, endDate] - defaults to current year if no dates provided
     */
    private function getDateRange($request)
    {
        // Check for various date period parameters
        $periodeFields = ['periode', 'periode_appSo', 'periode_so_cencle', 'periode_so_revisi'];

        foreach ($periodeFields as $field) {
            if ($request->has($field)) {
                // Expected format: "YYYY-MM-DD / YYYY-MM-DD"
                $periode = explode(" / ", $request->$field);
                return [$periode[0], $periode[1]];
            }
        }

        // Default to current year if no date filter provided
        $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
        $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();

        return [$startDate, $endDate];
    }

    /**
     * Apply date range filter to multiple query builders
     * 
     * @param array $queries Array of Eloquent query builders
     * @param string $startDate Start date (YYYY-MM-DD)
     * @param string $endDate End date (YYYY-MM-DD)
     */
    private function applyDateFilter($queries, $startDate, $endDate)
    {
        foreach ($queries as $query) {
            $query->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
        }
    }

    /**
     * Apply payment status filter to queries
     * Maps numeric payment type to status strings
     * 
     * @param array $queries Array of query builders [sales, aprovSO, SOCancel]
     * @param Request $request HTTP request containing jenis_pembayaran parameter
     */
    private function applyPaymentFilter($queries, $request)
    {
        if (!$request->has('jenis_pembayaran')) return;

        // Map payment type numbers to status strings
        $statusMap = [
            1 => 'Belum dibayar',                    // Unpaid
            2 => 'Kurang bayar',                     // Partially paid
            3 => 'Lunas ( Menunggu Verifikasi )',    // Paid (awaiting verification)
            4 => 'Lunas'                             // Fully paid
        ];

        if (isset($statusMap[$request->jenis_pembayaran])) {
            // Apply selected status to main sales query
            $queries[0]->where('status', $statusMap[$request->jenis_pembayaran]);
            
            // For pending/cancelled orders, default to unpaid status
            if (count($queries) > 1) {
                $queries[1]->where('status', 'Belum dibayar');  // Pending approvals
                $queries[2]->where('status', 'Belum dibayar');  // Cancelled orders
            }
        }
    }

    /**
     * Apply group/store filter to queries
     * Allows filtering by specific group or excluding certain groups
     * 
     * @param array $queries Array of query builders
     * @param Request $request HTTP request containing group_toko parameter
     * @param array|null $listGroupFinance Optional list of allowed groups for user
     */
    private function applyGroupFilter($queries, $request, $listGroupFinance = null)
    {
        if (!$request->has('group_toko')) return;

        if ($request->group_toko !== '0') {
            // Filter by specific group
            foreach ($queries as $query) {
                $query->where('fid_group', $request->group_toko);
            }
        } else {
            // Exclude group 2 (possibly internal/test group)
            foreach ($queries as $query) {
                $query->whereNot('fid_group', 2);
            }
        }
    }

    private function applySearchFilter($queries, $request, $listGroupFinance = null)
    {
        $searchTerms = ['term', 'term_app_So', 'term_cencle', 'term_revisi'];

        if (!collect($searchTerms)->some(fn($term) => $request->has($term))) return;

        $inCriteria = $this->buildSearchCriteria($request, $listGroupFinance);

        if (!empty($inCriteria)) {
            foreach ($queries as $query) {
                $query->whereIn('id', $inCriteria);
            }
        } else {
            // Jika tidak ada hasil search, tampilkan data kosong
            foreach ($queries as $query) {
                $query->where('id', 0);
            }
        }
    }

    private function buildSearchCriteria($request, $listGroupFinance = null)
    {
        $inCriteria = [];

        // Customer searches
        $this->addCustomerCriteria($inCriteria, $request, $listGroupFinance);

        // Field searches (keterangan, no_faktur, jenis_transaksi)
        $this->addFieldCriteria($inCriteria, $request, $listGroupFinance);

        // Product searches
        $this->addProductCriteria($inCriteria, $request, $listGroupFinance);

        // Revision searches
        $this->addRevisionCriteria($inCriteria, $request, $listGroupFinance);

        // Debug: Log search results
        \Log::info('Search Debug', [
            'request_params' => $request->only(['term', 'term_app_So', 'term_cencle', 'term_revisi']),
            'listGroupFinance' => $listGroupFinance,
            'criteria_count' => count($inCriteria),
            'criteria_sample' => array_slice($inCriteria, 0, 5)
        ]);

        return array_unique($inCriteria);
    }

    private function addCustomerCriteria(&$inCriteria, $request, $listGroupFinance)
    {
        $customerQueries = [
            'term' => ['approval' => '1', 'batal' => '0'],
            'term_app_So' => ['approval' => '0', 'batal' => '1'],
            'term_cencle' => ['approval' => '1', 'batal' => '1']
        ];

        foreach ($customerQueries as $term => $conditions) {
            if (!$request->has($term)) continue;

            $customerQuery = Customer::where('nama_customer', 'LIKE', "%{$request->$term}%");

            if ($listGroupFinance) {
                $customerQuery->whereIn('fid_group', $listGroupFinance);
            } else {
                $customerQuery->whereNot('fid_group', 2);
            }

            $customerIds = $customerQuery->pluck('id');

            if ($customerIds->isNotEmpty()) {
                $salesQuery = Penjualan::whereIn('fid_customer', $customerIds)
                    ->where($conditions);
                    
                if ($listGroupFinance) {
                    $salesQuery->whereIn('fid_group', $listGroupFinance);
                } else {
                    $salesQuery->whereNot('fid_group', 2);
                }
                
                $salesIds = $salesQuery->pluck('id');
                $inCriteria = array_merge($inCriteria, $salesIds->toArray());
            }
        }
    }

    private function applySearchFilterSingle($queries, $request, $groupId)
    {
        $searchTerms = ['term', 'term_app_So', 'term_cencle', 'term_revisi'];

        if (!collect($searchTerms)->some(fn($term) => $request->has($term))) return;

        $inCriteria = $this->buildSearchCriteriaSingle($request, $groupId);

        if (!empty($inCriteria)) {
            foreach ($queries as $query) {
                $query->whereIn('id', $inCriteria);
            }
        } else {
            // Jika tidak ada hasil search, tampilkan data kosong
            foreach ($queries as $query) {
                $query->where('id', 0);
            }
        }
    }

    private function buildSearchCriteriaSingle($request, $groupId)
    {
        $inCriteria = [];

        $customerQueries = [
            'term' => ['approval' => '1', 'batal' => '0'],
            'term_app_So' => ['approval' => '0', 'batal' => '1'],
            'term_cencle' => ['approval' => '1', 'batal' => '1']
        ];

        foreach ($customerQueries as $term => $conditions) {
            if (!$request->has($term)) continue;

            $customerIds = Customer::where('fid_group', $groupId)
                ->where('nama_customer', 'LIKE', "%{$request->$term}%")
                ->pluck('id');

            $addressIds = Customer::where('fid_group', $groupId)
                ->where('alamat', 'LIKE', "%{$request->$term}%")
                ->pluck('id');

            $allCustomerIds = $customerIds->merge($addressIds)->unique();

            if ($allCustomerIds->isNotEmpty()) {
                $salesIds = Penjualan::where('fid_group', $groupId)
                    ->whereIn('fid_customer', $allCustomerIds)
                    ->where($conditions)
                    ->pluck('id');
                $inCriteria = array_merge($inCriteria, $salesIds->toArray());
            }

            $fields = ['keterangan', 'no_faktur', 'jenis_transaksi'];
            foreach ($fields as $field) {
                $ids = Penjualan::where('fid_group', $groupId)
                    ->where($field, 'LIKE', "%{$request->$term}%")
                    ->where($conditions)
                    ->pluck('id');
                $inCriteria = array_merge($inCriteria, $ids->toArray());
            }
        }

        if ($request->has('term')) {
            $productIds = Product::where('nama_barang', 'LIKE', "%{$request->term}%")->pluck('id');
            $aliasIds = Barang_Alias::where('alias', 'LIKE', "%{$request->term}%")
                ->where('fid_group', $groupId)
                ->pluck('fid_barang');

            $allProductIds = $productIds->merge($aliasIds)->unique();

            if ($allProductIds->isNotEmpty()) {
                $salesIds = DB::table('penjualan_detail')
                    ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
                    ->where('penjualan.fid_group', $groupId)
                    ->whereIn('penjualan_detail.fid_barang', $allProductIds)
                    ->pluck('penjualan_detail.fid_penjualan');
                $inCriteria = array_merge($inCriteria, $salesIds->toArray());
            }
        }

        if ($request->has('term_revisi')) {
            $ids = PengajuanKoreksiPenjualan::where('fid_group', $groupId)
                ->where('no_faktur', 'LIKE', "%{$request->term_revisi}%")
                ->pluck('id');
            $inCriteria = array_merge($inCriteria, $ids->toArray());
        }

        return array_unique($inCriteria);
    }


    private function addFieldCriteria(&$inCriteria, $request, $listGroupFinance)
    {
        $fieldQueries = [
            'term' => ['approval' => '1', 'batal' => '0'],
            'term_app_So' => ['approval' => '0', 'batal' => '1'],
            'term_cencle' => ['approval' => '1', 'batal' => '1']
        ];

        $fields = ['keterangan', 'no_faktur', 'jenis_transaksi'];

        foreach ($fieldQueries as $term => $conditions) {
            if (!$request->has($term)) continue;

            foreach ($fields as $field) {
                $query = Penjualan::where($field, 'LIKE', "%{$request->$term}%")
                    ->where($conditions);

                if ($listGroupFinance) {
                    $query->whereIn('fid_group', $listGroupFinance);
                } else {
                    $query->whereNot('fid_group', 2);
                }

                $ids = $query->pluck('id');
                $inCriteria = array_merge($inCriteria, $ids->toArray());
            }
        }
    }

    private function addProductCriteria(&$inCriteria, $request, $listGroupFinance)
    {
        if (!$request->has('term')) return;

        $productIds = Product::where('nama_barang', 'LIKE', "%{$request->term}%")->pluck('id');

        $aliasQuery = Barang_Alias::where('alias', 'LIKE', "%{$request->term}%");
        if ($listGroupFinance) {
            $aliasQuery->whereIn('fid_group', $listGroupFinance);
        }
        $aliasIds = $aliasQuery->pluck('fid_barang');

        $allProductIds = $productIds->merge($aliasIds)->unique();

        if ($allProductIds->isNotEmpty()) {
            $query = DB::table('penjualan_detail')
                ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
                ->whereIn('penjualan_detail.fid_barang', $allProductIds);

            if ($listGroupFinance) {
                $query->whereIn('penjualan.fid_group', $listGroupFinance);
            } else {
                $query->whereNot('penjualan.fid_group', 2);
            }

            $salesIds = $query->pluck('penjualan_detail.fid_penjualan');
            $inCriteria = array_merge($inCriteria, $salesIds->toArray());
        }
    }

    private function addRevisionCriteria(&$inCriteria, $request, $listGroupFinance)
    {
        if (!$request->has('term_revisi')) return;

        $query = PengajuanKoreksiPenjualan::where('no_faktur', 'LIKE', "%{$request->term_revisi}%");

        if ($listGroupFinance) {
            $query->whereIn('fid_group', $listGroupFinance);
        } else {
            $query->whereNot('fid_group', 2);
        }

        $ids = $query->pluck('id');
        $inCriteria = array_merge($inCriteria, $ids->toArray());
    }

    private function applySorting($sales, $request)
    {
        $sortFields = [
            'sInv' => 'no_faktur',
            'sTanggal' => 'tanggal',
            'sNominal' => 'grand_total'
        ];

        $hasSort = false;
        foreach ($sortFields as $param => $field) {
            if ($request->has($param) && $request->$param !== 'none') {
                $direction = $request->$param === 'ASC' ? 'ASC' : 'DESC';
                $sales->orderBy($field, $direction);
                $hasSort = true;
            }
        }

        if (!$hasSort) {
            $sales->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
        }
    }

    private function buildResponse($sales, $aprovSO, $SOCencel, $RevisiSO, $metodeList, $listGroup = null)
    {
        $aprovSO = $aprovSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
        $SOCencel = $SOCencel->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
        $RevisiSO = $RevisiSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

        $totalQuery = $sales->sum('grand_total');
        $sales = $sales->paginate(100)->withQueryString();

        $data = compact('sales', 'aprovSO', 'SOCencel', 'metodeList', 'totalQuery', 'RevisiSO');

        if ($listGroup) {
            $data['listGroup'] = $listGroup;
        }

        return view('dashboard.salse.index-sales', $data);
    }

    public function getDataSales()
    {
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $sales = Penjualan::where('fid_group', $memberToko->fid_group)->orderBy('updated_at', 'desc')->paginate(2);

        return view('dashboard.part-lain.data-sales', compact('sales'));
    }

    public function create_Sales()
    {

        $admin = Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $customer = Customer::where('fid_group', $memberToko->fid_group)->where('deleted', '0')->get();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();

        if (isset($memberToko)) {
            $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        }

        $getRelation = $memberToko->group()->first();
        $kode = $getRelation->kode_invoice;
        $date = Carbon::now(); //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $invoiceKode = $kode . '/' . $y . '/' . $m . '/';
        $randDelay = rand(1, 20);
        $randDelay = $randDelay * 100000;

        usleep($randDelay);

        $lastFaktur = Penjualan::where('no_faktur', 'LIKE', '%' . $invoiceKode . '%')->OrderBy('no_faktur', 'DESC')->first();
        // dd($lastFaktur);
        if ($lastFaktur) {
            $lastFakturs = $lastFaktur->no_faktur;
            $lastFakturs = explode('/', $lastFakturs);

            $lastFakturs = sprintf("%04d", intval($lastFakturs[count($lastFakturs) - 1]) + 1);
            $PrefixFaktur = $invoiceKode . $d . '/' . $lastFakturs;
            // dd($PrefixFaktur);

        } else {
            $PrefixFaktur = $invoiceKode . $d . '/' . '0001';
        }

        $getInvoice = $PrefixFaktur;

        foreach ($aliasProduct as $ap) {
            $tgtProduct = $product->firstWhere('id', $ap->fid_barang);
            $tgtProduct->nama_barang = $ap->alias;
            if ($ap->harga > 0) {
                $tgtProduct->harga = $ap->harga;
            }
        }

        // dd($getInvoice);

        if ($role == "Finance") {
            $memberToko = GroupMember::where('fid_user', $admin)->get(['fid_group']);
            $group = GroupToko::whereIn('id', $memberToko)->get();

            return view('dashboard.salse.createSalesFinance', compact(
                'customer',
                'product',
                'group',
                'aliasProduct',
                'getInvoice',
                'jenis_barang',
                'memberToko'
            ));
        } else if ($role == "Developer" || $role == "Director") {
            return view('dashboard.salse.createSales', compact(
                'customer',
                'product',
                'group',
                'aliasProduct',
                'getInvoice',
                'jenis_barang',
                'memberToko'
            ));
        } else {
            $gMember = GroupMember::where('fid_group', $memberToko->fid_group)->get();
            $sId = [];
            foreach ($gMember as $g) {
                $gRole = $g->user->role;
                if ($gRole == 2 || $gRole == 5 || $gRole == 4) {
                    array_push($sId, $g->fid_user);
                }
            }
            $salesList = User::whereIn('id', $sId)->get();

            return view('dashboard.salse.createSales', compact(
                'customer',
                'product',
                'group',
                'aliasProduct',
                'getInvoice',
                'jenis_barang',
                'memberToko',
                'salesList'
            ));
        }
    }

    public function PostCreateData(Request $request)
    {
        //dd($request);
        $admin = Auth()->user()->id;
        $role_admin = Auth()->user()->role_admin->nama_role;


        $activity = new User_Log();
        $activity->fid_user =  $admin;
        $activity->log = "Membuat Sales Order ";

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        if ($memberToko->fid_group == 2) {
            //dd($request);
        }
        if ($request->has('fid_group')) {
            $group = GroupToko::where('id', $request->fid_group)->first();
        } else {
            $group = $memberToko->group()->first();
        }

        $kodeGroup = $group->kode_invoice;
        $date = Carbon::parse();
        //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $noSuratJalan = 'SJ/' . $kodeGroup . '/' . $y . '/' . $m . '/';

        $lastNoSj = DetailPengiriman::where('no_surat_jalan', 'LIKE', '%' . $noSuratJalan . '%')->OrderBy('no_surat_jalan', 'DESC')->first();

        if ($lastNoSj) {
            $lastSuratJalan = $lastNoSj->no_surat_jalan;
            $lastSuratJalan = explode('/',   $lastSuratJalan);

            $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan) - 1]) + 1);
            $prefixSuratJalan =  $noSuratJalan . $d . '/' . $lastSuratJalan;
        } else {
            $prefixSuratJalan = $noSuratJalan . $d . '/' . '0001';
        }

        $getNoSj = $prefixSuratJalan;

        $invoiceKode = $kodeGroup . '/' . $y . '/' . $m . '/';

        $lastFaktur = Penjualan::where('no_faktur', 'LIKE', '%' . $invoiceKode . '%')->OrderBy('no_faktur', 'DESC')->first();
        // dd($lastFaktur);
        if ($lastFaktur) {
            $lastFakturs = $lastFaktur->no_faktur;
            $lastFakturs = explode('/', $lastFakturs);

            $lastFakturs = sprintf("%04d", intval($lastFakturs[count($lastFakturs) - 1]) + 1);
            $PrefixFaktur = $invoiceKode . $d . '/' . $lastFakturs;
            // dd($PrefixFaktur);

        } else {
            $PrefixFaktur = $invoiceKode . $d . '/' . '0001';
        }

        $listItem = $request->productSales;
        if (count($listItem) == 0) {
            return redirect()->back()->with('Failed', 'Sesi anda berakhir, harap refresh halaman dan coba input kembali');
        }
        $getInvoice = $PrefixFaktur;


        // no Po
        $noPembelian = 'TRIAL/PO/' . $kodeGroup . '/' . $y . '/' . $m . '/';
        $NoPO = Pembelian::where('no_faktur', 'LIKE', '%' . $noPembelian . '%')->OrderBy('no_faktur', 'DESC')->first();

        if ($NoPO) {
            $lastFaktursPO =  $NoPO->no_faktur;
            $lastFaktursPO = explode('/', $lastFaktursPO);
            $lastFaktursPO = sprintf("%04d", intval($lastFaktursPO[count($lastFaktursPO) - 1]) + 1);
            $PrefixFakturPO = $noPembelian . $d . '/' . $lastFaktursPO;
            // dd($PrefixFaktur);

        } else {
            $PrefixFakturPO = $noPembelian . $d . '/' . '0001';
        }

        $getInvoicePO = $PrefixFakturPO;
        // end no po



        $penjualan = new Penjualan();
        $penjualan->no_faktur = $getInvoice;
        $penjualan->fid_group =  $memberToko->fid_group;
        if ($request->has('fid_user')) {
            if (isset($request->fid_user)) {
                $penjualan->fid_user = $request->fid_user;
            } else {
                $penjualan->fid_user = $admin;
            }
        } else {
            $penjualan->fid_user = $admin;
        }

        $penjualan->fid_customer = $request->fid_customer;
        $penjualan->tanggal = $request->tanggal;
        $penjualan->tanggal_kirim = $request->tanggal_kirim;
        $penjualan->tunggu_konfirmasi_customer = 0;
        $penjualan->jenis_pengiriman = $request->jenis_pengiriman;
        $penjualan->jenis_transaksi = $request->jenis_tx;
        $penjualan->keterangan = $request->keterangan;
        if (!isset($request->keterangan)) {
            $penjualan->keterangan = '';
        }
        $penjualan->sub_total = $request->sub_total;
        $penjualan->diskon_nominal = $request->diskon_nominal;
        $penjualan->biaya_lain_lain = $request->biaya_lain_lain;
        if ($request->has('ppn_tercantum')) {
            if ($request->ppn_tercantum == 1) {
                $penjualan->ppn_tercantum = $request->ppn_tercantum;
            } else {
                $penjualan->ppn_tercantum = 0;
            }
        } else {
            $penjualan->ppn_tercantum = 0;
        }
        $penjualan->ppn = $request->ppn;
        $penjualan->ppn_persen = $request->ppn_persen;
        $penjualan->pph_nominal = $request->pph;
        $penjualan->pph_persen = $request->pph_persen;
        $penjualan->grand_total = $request->grand_total;
        $penjualan->status = "Belum dibayar";
        $penjualan->alasan_pembatalan = 0;
        $penjualan->batal = 0;
        $penjualan->approval = 1;
        $penjualan->fid_user_approval = $admin;
        $penjualan->created_by = $admin;
        $penjualan->updated_by = $admin;
        //  dd( $penjualan);

        if ($admin == 32) {
            dd($request, $penjualan);
        }

        if ($penjualan->save()) {
            $activity->save();
            if ($request->has('productSales')) {
                // dd($request->has('productSales'));
                $products = $request->productSales;

                // dd(  $products  );
                foreach ($products as $productSales) {


                    $barang = Product::where('id',  $productSales['alias'])->first();

                    $penjualanDetail = new DetailPenjualan();
                    $penjualanDetail->fid_penjualan =  $penjualan->id;
                    $penjualanDetail->fid_jenis_barang = $barang->fid_jenis_barang;
                    $penjualanDetail->fid_barang =  $productSales['alias']; //alias barang
                    $penjualanDetail->fid_varian =  $productSales['variasi'];
                    $penjualanDetail->jumlah =  $productSales['jumlah'];
                    $penjualanDetail->harga_satuan =  $productSales['harga_satuan'];
                    if ($request->has('ppn_tercantum')) {
                        if ($request->ppn_tercantum == 1) {
                            $penjualanDetail->harga_barang = $productSales['harga_barang'];
                            $penjualanDetail->ppn = $productSales['ppn_barang'];
                        } else {
                            $penjualanDetail->harga_barang = $productSales['harga_satuan'];
                            $penjualanDetail->ppn = 0;
                        }
                    } else {
                        $penjualanDetail->harga_barang = $productSales['harga_satuan'];
                        $penjualanDetail->ppn = 0;
                    }


                    $penjualanDetail->total =   $productSales['total'];
                    $penjualanDetail->keterangan =  $productSales['keterangan'];
                    if (!isset($productSales['keterangan'])) {
                        $penjualanDetail->keterangan = '';
                    }
                    $penjualanDetail->created_by = $admin;
                    $penjualanDetail->updated_by = $admin;
                    // dd($penjualanDetail);
                    $penjualanDetail->save();
                }
            }

            if ($penjualan->jenis_pengiriman == 'Ambil Sendiri' || $penjualan->jenis_pengiriman == 'Kirim dari toko') {
                $jenis = 'Normal';
            } elseif ($penjualan->jenis_pengiriman == 'Kirim Dari Pabrik') {
                $jenis = 'Pabrik';
            } else {
                $jenis = 'Khusus';
            }
            //create po
            $supplier = Supplier::where('id', 1)->first();

            $pembelian = new Pembelian();
            $pembelian->no_faktur = $getInvoicePO;
            $pembelian->fid_group = $memberToko->fid_group;
            $pembelian->fid_user = $admin;
            $pembelian->referensi_so = $penjualan->id;
            $pembelian->fid_supplier = $supplier->id;
            $pembelian->tanggal = $request->tanggal;
            $pembelian->tanggal_kirim = $request->tanggal_kirim;
            $pembelian->alamat = $supplier->alamat;
            $pembelian->tunggu_konfirmasi_supplier = 0;
            $pembelian->keterangan = $penjualan->keterangan;
            $pembelian->sub_total = $penjualan->sub_total;
            $pembelian->diskon_nominal = $penjualan->diskon_nominal;
            $pembelian->biaya_lain_lain = $penjualan->biaya_lain_lain;
            $pembelian->ppn = $penjualan->ppn;
            $pembelian->grand_total = $penjualan->grand_total;
            $pembelian->created_by =  $admin;
            $pembelian->updated_by = $admin;
            $pembelian->status = 'Belum Dibayar';
            $pembelian->batal = 0;
            $pembelian->approval = 1;
            $pembelian->fid_user_approval = 0;
            $pembelian->alasan_pembatalan = 0;
            if ($role_admin === 'Finance') {
                $pembelian->finance_cek = true;
            } else {
                $pembelian->finance_cek = false;
            }


            if ($pembelian->save()) {
                if ($request->has('productSales')) {

                    $products = $request->productSales;


                    foreach ($products as $productSales) {


                        $barang = Product::where('id',  $productSales['alias'])->first();

                        $pembelianDetail = new DetailPembelian();
                        $pembelianDetail->fid_pembelian =  $pembelian->id;
                        $pembelianDetail->fid_jenis_barang = $barang->fid_jenis_barang;
                        $pembelianDetail->fid_barang =  $productSales['alias']; //alias barang
                        $pembelianDetail->fid_varian =  $productSales['variasi'];
                        $pembelianDetail->jumlah =  $productSales['jumlah'];
                        $pembelianDetail->harga_satuan =  $productSales['harga_satuan'];

                        $pembelianDetail->total =   $productSales['total'];
                        $pembelianDetail->keterangan =  $productSales['keterangan'];
                        if (!isset($productSales['keterangan'])) {
                            $pembelianDetail->keterangan = '';
                        }
                        $pembelianDetail->created_by = $admin;
                        $pembelianDetail->updated_by = $admin;
                        // dd($penjualanDetail);
                        $pembelianDetail->save();
                    }
                }
            }


            // end create po

            // detail pengiriman
            $detailPengiriman = new DetailPengiriman();
            $detailPengiriman->fid_penjualan = $penjualan->id;
            $detailPengiriman->no_surat_jalan = $getNoSj;
            $detailPengiriman->tanggal_sj = $request->tanggal;
            $detailPengiriman->tanggal_kirim = $request->tanggal_kirim;
            $detailPengiriman->tipe = $request->jenis_pengiriman;
            $detailPengiriman->alamat = $request->alamat;
            $detailPengiriman->keterangan = $request->keterangan;
            $detailPengiriman->customer = $request->customer;
            $detailPengiriman->pengiriman = $request->pengiriman;
            $detailPengiriman->jenis_surat_jalan = $jenis;

            if ($request->pengiriman == "Dropshipper") {
                //dd($request);
                $detailPengiriman->pengirim_dropshipper = $request->nama_pengirim;
            }
            if ($request->info_ekspedisi !== "") {
                $detailPengiriman->info_ekspedisi = $request->info_ekspedisi;
            }

            $detailPengiriman->created_by = $admin;
            $detailPengiriman->updated_by = $admin;

            //dd($request);
            if ($detailPengiriman->save()) {

                if ($request->has('productSales')) {
                    $daftarKirim = $request->productSales;

                    foreach ($daftarKirim as $itemPengiriman) {
                        $barang = Product::where('id',  $itemPengiriman['alias'])->first();
                        $listItem = new List_Item_Pengiriman();
                        $listItem->fid_surat_jalan = $detailPengiriman->id;
                        $listItem->fid_jenis_barang = $barang->fid_jenis_barang;
                        $listItem->fid_barang = $itemPengiriman['alias']; //alias barang
                        $listItem->fid_varian = $itemPengiriman['variasi'];
                        $listItem->jumlah = $itemPengiriman['jumlah'];
                        $listItem->keterangan = $itemPengiriman['keterangan'];
                        $listItem->created_by = $admin;
                        $listItem->updated_by = $admin;
                        $listItem->save();
                    }
                }
            }



            return redirect()->route('sales')->with([
                'new_id' => $penjualan->id,
                'no_faktur' => $penjualan->no_faktur

            ]);
        } else {
            return redirect()->back()->with('Failed', 'Gagal Menabahkan data baru');
        }
    }

    public function EditSales($id)
    {

        $admin = Auth()->user()->id;

        $dec = decrypt($id);
        $Penjualan = Penjualan::where('id', $dec)->first();
        //dd($Penjualan);
        $detailPenjualan = DetailPenjualan::where('fid_penjualan', $Penjualan->id)->get();
        $pengiriman = DetailPengiriman::where('fid_penjualan', $Penjualan->id)->first();
        if ($pengiriman) {
            $detailPengiriman = List_Item_Pengiriman::where('fid_surat_jalan', $pengiriman->id)->get();
        } else {
            $detailPengiriman = [];
        }

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        $allowEdit = false;
        $sysDate = Carbon::parse()->toDateString();
        $dataDate = Carbon::parse($Penjualan->created_at)->toDateString();
        if ($sysDate == $dataDate) {
            $allowEdit = true;
        }


        $customer = Customer::where('fid_group', $Penjualan->fid_group)->get();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();

        if ($memberToko) {
            $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
            $getRelation = $memberToko->group()->first();
            return view('dashboard.salse.editSales', compact(
                'Penjualan',
                'detailPenjualan',
                'detailPengiriman',
                'customer',
                'product',
                'group',
                'aliasProduct',
                'jenis_barang',
                'memberToko',
                'pengiriman',
                'allowEdit'
            ));
        } else {

            return view('dashboard.salse.editSales', compact(
                'Penjualan',
                'detailPenjualan',
                'detailPengiriman',
                'customer',
                'product',
                'group',
                'jenis_barang',
                'memberToko',
                'pengiriman',
                'allowEdit'
            ));
        }
    }

    public function PostEdit(Request $request, $id)
    {
        $admin = Auth()->user()->id;
        $activity = new User_Log();
        $activity->fid_user =  $admin;
        $activity->log = "Edit Sales Order ";

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $group = $memberToko->group()->first();
        $dec = decrypt($id);


        $penjualan = Penjualan::findOrFail($dec);

        $allowEdit = false;
        $sysDate = Carbon::parse()->toDateString();
        $dataDate = Carbon::parse($penjualan->created_at)->toDateString();
        //dd($sysDate, $dataDate);
        if ($sysDate == $dataDate) {
            $allowEdit = true;
        }

        if ($memberToko->fid_group == 2) {
            //dd($request);
        }

        if ($allowEdit) {
            $penjualan->sub_total = $request->sub_total;
            $penjualan->diskon_nominal = $request->diskon_nominal;
            $penjualan->ppn = $request->ppn;
            $penjualan->ppn_persen = $request->ppn_persen;
            $penjualan->pph_nominal = $request->pph;
            $penjualan->pph_persen = $request->pph_persen;
            $penjualan->biaya_lain_lain = $request->biaya_lain_lain;
            $penjualan->grand_total = $request->grand_total;


            if ($memberToko->fid_group == 2) {
                //dd($request->diskon_nominal, $penjualan);
            }
        }

        $penjualan->jenis_transaksi = $request->jenis_tx;
        $penjualan->tanggal_kirim = $request->tanggal_kirim;
        $penjualan->jenis_pengiriman = $request->jenis_pengiriman;
        $penjualan->keterangan = $request->keterangan;

        $penjualan->updated_by = $admin;
        //dd($penjualan, $request);

        if ($penjualan->save()) {
            $activity->save();

            $detailPengiriman = DetailPengiriman::where('fid_penjualan', $penjualan->id)->first();
            if (isset($detailPengiriman)) {
                $detailPengiriman->tanggal_kirim = $penjualan->tanggal_kirim;
                $detailPengiriman->tipe = $request->jenis_pengiriman;
                $detailPengiriman->alamat = $request->alamat;
                $detailPengiriman->keterangan = $request->keterangan;
                $detailPengiriman->updated_by = $admin;

                if ($request->pengiriman == "Dropshipper") {
                    $detailPengiriman->pengirim_dropshipper = $request->nama_pengirim;
                }
                if ($request->info_ekspedisi !== "") {
                    $detailPengiriman->info_ekspedisi = $request->info_ekspedisi;
                }

                $detailPengiriman->save();


                if ($allowEdit) {
                    $listProduk = $request->productSales;
                    $listPengiriman = List_Item_Pengiriman::where('fid_surat_jalan', $detailPengiriman->id)->delete();

                    foreach ($listProduk as $k => $prd) {
                        if (isset($prd['id'])) {
                            $penjualanDetail = DetailPenjualan::where('id', $prd['id'])->first();
                            if ($prd['alias'] == '0') {
                                $penjualanDetail->deleted = 1;
                                $penjualanDetail->updated_by = $admin;
                                $penjualanDetail->save();
                            } else {
                                $barang = Product::where('id',  $prd['alias'])->first();
                                $penjualanDetail->fid_penjualan =  $penjualan->id;
                                $penjualanDetail->fid_jenis_barang = $barang->fid_jenis_barang;
                                $penjualanDetail->fid_barang =  $prd['alias']; //alias barang
                                $penjualanDetail->fid_varian =  $prd['variasi'];
                                $penjualanDetail->jumlah =  $prd['jumlah'];
                                $penjualanDetail->harga_satuan =  $prd['harga_satuan'];
                                if ($request->has('ppn_tercantum')) {
                                    if ($request->ppn_tercantum == 1) {
                                        $penjualanDetail->harga_barang = $prd['harga_barang'];
                                        $penjualanDetail->ppn = $prd['ppn_barang'];
                                    } else {
                                        $penjualanDetail->harga_barang = $prd['harga_satuan'];
                                        $penjualanDetail->ppn = 0;
                                    }
                                } else {
                                    $penjualanDetail->harga_barang = $prd['harga_satuan'];
                                    $penjualanDetail->ppn = 0;
                                }


                                $penjualanDetail->total = $prd['total'];
                                $penjualanDetail->keterangan = $prd['keterangan'];
                                if (!isset($prd['keterangan'])) {
                                    $penjualanDetail->keterangan = '';
                                }

                                $penjualanDetail->updated_by = $admin;

                                $penjualanDetail->save();
                            }
                        } else {
                            $barang = Product::where('id',  $prd['alias'])->first();
                            $penjualanDetail = new DetailPenjualan();
                            $penjualanDetail->fid_penjualan =  $penjualan->id;
                            $penjualanDetail->fid_jenis_barang = $barang->fid_jenis_barang;
                            $penjualanDetail->fid_barang =  $prd['alias']; //alias barang
                            $penjualanDetail->fid_varian =  $prd['variasi'];
                            $penjualanDetail->jumlah =  $prd['jumlah'];
                            $penjualanDetail->harga_satuan =  $prd['harga_satuan'];
                            if ($request->has('ppn_tercantum')) {
                                if ($request->ppn_tercantum == 1) {
                                    $penjualanDetail->harga_barang = $prd['harga_barang'];
                                    $penjualanDetail->ppn = $prd['ppn_barang'];
                                } else {
                                    $penjualanDetail->harga_barang = $prd['harga_satuan'];
                                    $penjualanDetail->ppn = 0;
                                }
                            } else {
                                $penjualanDetail->harga_barang = $prd['harga_satuan'];
                                $penjualanDetail->ppn = 0;
                            }


                            $penjualanDetail->total =   $prd['total'];
                            $penjualanDetail->keterangan =  $prd['keterangan'];
                            if (!isset($prd['keterangan'])) {
                                $penjualanDetail->keterangan = '';
                            }
                            $penjualanDetail->created_by = $admin;
                            $penjualanDetail->updated_by = $admin;
                            // dd($penjualanDetail);
                            $penjualanDetail->save();
                        }
                    }

                    if ($memberToko->fid_group == 2) {
                        //dd($listProduk, $detailPengiriman);

                    }
                    foreach ($listProduk as $itemPengiriman) {

                        if ($itemPengiriman['alias'] !== '0') {
                            if ($itemPengiriman['jumlah'] !== '0') {
                                $barang = Product::where('id',  $itemPengiriman['alias'])->first();
                                $listItem = new List_Item_Pengiriman();
                                $listItem->fid_surat_jalan = $detailPengiriman->id;
                                $listItem->fid_jenis_barang = $barang->fid_jenis_barang;
                                $listItem->fid_barang = $itemPengiriman['alias']; //alias barang
                                $listItem->fid_varian = $itemPengiriman['variasi'];
                                $listItem->jumlah = $itemPengiriman['jumlah'];
                                $listItem->keterangan = $itemPengiriman['keterangan'];
                                $listItem->created_by = $admin;
                                $listItem->updated_by = $admin;
                                $listItem->save();
                                if ($memberToko->fid_group == 5) {
                                    //dd($listItem, $detailPengiriman);
                                }
                            }
                        }
                    }
                }
            } else {
                if ($request->has('fid_group')) {
                    $group = GroupToko::where('id', $request->fid_group)->first();
                } else {
                    $group = $memberToko->group()->first();
                }

                $kodeGroup = $group->kode_invoice;
                $date = Carbon::parse();
                //->Format('y/m/d');
                $y = $date->format('y');
                $m = $date->format('m');
                $d = $date->format('d');
                $noSuratJalan = 'SJ/' . $kodeGroup . '/' . $y . '/' . $m . '/';

                $lastNoSj = DetailPengiriman::where('no_surat_jalan', 'LIKE', '%' . $noSuratJalan . '%')->OrderBy('no_surat_jalan', 'DESC')->first();

                if ($lastNoSj) {
                    $lastSuratJalan = $lastNoSj->no_surat_jalan;
                    $lastSuratJalan = explode('/',   $lastSuratJalan);

                    $lastSuratJalan = sprintf("%04d", intval($lastSuratJalan[count($lastSuratJalan) - 1]) + 1);
                    $prefixSuratJalan =  $noSuratJalan . $d . '/' . $lastSuratJalan;
                } else {
                    $prefixSuratJalan = $noSuratJalan . $d . '/' . '0001';
                }

                $getNoSj = $prefixSuratJalan;


                if ($request->jenis_pengiriman == 'Ambil Sendiri' || $request->jenis_pengiriman == 'Kirim dari toko') {
                    $jenis = 'Normal';
                } elseif ($request->jenis_pengiriman == 'Kirim Dari Pabrik') {
                    $jenis = 'Pabrik';
                } else {
                    $jenis = 'Khusus';
                }

                $detailPengiriman = new DetailPengiriman();
                $detailPengiriman->fid_penjualan = $penjualan->id;
                $detailPengiriman->no_surat_jalan = $getNoSj;
                $detailPengiriman->tanggal_sj = $penjualan->tanggal;
                $detailPengiriman->tanggal_kirim = $request->tanggal_kirim;
                $detailPengiriman->tipe = $request->jenis_pengiriman;
                $detailPengiriman->alamat = $request->alamat;
                $detailPengiriman->keterangan = $request->keterangan;
                $detailPengiriman->customer = $penjualan->fid_customer;
                $detailPengiriman->pengiriman = $request->jenis_pengiriman;
                $detailPengiriman->jenis_surat_jalan = $jenis;

                if ($request->pengiriman == "Dropshipper") {
                    //dd($request);
                    $detailPengiriman->pengirim_dropshipper = $request->nama_pengirim;
                }
                if ($request->info_ekspedisi !== "") {
                    $detailPengiriman->info_ekspedisi = $request->info_ekspedisi;
                }

                $detailPengiriman->created_by = $admin;
                $detailPengiriman->updated_by = $admin;

                //dd($request);
                if ($detailPengiriman->save()) {

                    if ($request->has('productSales')) {
                        $daftarKirim = $request->productSales;

                        foreach ($daftarKirim as $itemPengiriman) {
                            $barang = Product::where('id',  $itemPengiriman['alias'])->first();
                            $listItem = new List_Item_Pengiriman();
                            $listItem->fid_surat_jalan = $detailPengiriman->id;
                            $listItem->fid_jenis_barang = $barang->fid_jenis_barang;
                            $listItem->fid_barang = $itemPengiriman['alias']; //alias barang
                            $listItem->fid_varian = $itemPengiriman['variasi'];
                            $listItem->jumlah = $itemPengiriman['jumlah'];
                            $listItem->keterangan = $itemPengiriman['keterangan'];
                            $listItem->created_by = $admin;
                            $listItem->updated_by = $admin;
                            $listItem->save();
                        }
                    }
                }
            }


            return redirect()->route('sales')->with('Success', 'Berhasil Edit data');
        } else {
            return redirect()->back()->with('Failed', 'Gagal Edit data ');
        }
    }
    public function approvedEdit(Request $request, $id)
    {
        $user = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Melakukan Approval Edit Sales Order" . $request->log;

        $Sales = Penjualan::find($id);
        $Sales->approval = true;
        $Sales->fid_user_approval = $user;
        $Sales->updated_at = Carbon::now()->toDateTimeString();

        $Sales->save();
        $activity->save();
        return response()->json(['success' => 1, 'data' => $Sales]);
    }

    public function requestCencelSO(Request $request, $id)
    {
        $user = Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user = $user;
        $activity->log = "Melakukan Pembatalan Sales Order" . $request->log;

        $Sales = Penjualan::find($id);
        $Sales->batal = true;
        $Sales->approval = false;
        $Sales->alasan_pembatalan = $request->alasan_pembatalan;

        $Sales->save();
        $activity->save();

        return response()->json(['success' => 1, 'data' => $Sales]);
    }

    public function getAlamatCustomer(Request $request)
    {
        $customer = Customer::where('id', $request->id)->first();
        return response()->json([
            'success' => 1,
            'message' => 'customer Berhasil Diambil',
            'data' => $customer
        ]);
    }

    public function getDataToko(Request $request)
    {
        $groupToko = GroupToko::where('id', $request->id)->first();

        return response()->json([
            'success' => 1,
            'message' => 'Data Toko Berhasil Diambil',
            'data' => $groupToko
        ]);
    }

    public function getVariasi(Request $request)
    {
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();

        $barang = Product::where('id', $request->barang)->first();
        $query = $request->input('query');
        $options = Barang_Varian::where('fid_jenis_barang', $barang->fid_jenis_barang)->where('nama_varian', 'LIKE', '%' . $query . '%')->get();

        return response()->json($options);
        // return Barang_Varian::where('fid_jenis_barang', $barang->fid_jenis_barang)->get()->pluck('id','nama_varian');
    }

    public function searchProduct(Request $request)
    {
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        if ($request->fid_group) {
            $memberToko = GroupMember::where('fid_user', $admin)->where('fid_group', $request->fid_group)->first();
        }

        if ($memberToko) {
            $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->where('deleted', 0)->where('alias', 'LIKE', '%' . $request->keyword . '%')->get();
        }
        $products = Product::where('deleted', 0)->where('nama_barang', 'LIKE', '%' . $request->keyword . '%')->get(['id', 'nama_barang', 'kode']);
        $productList = [];

        foreach ($aliasProduct as $alias) {
            $product = Product::where('id', $alias->fid_barang)->first(['id', 'nama_barang', 'kode']);
            $product->nama_barang = $alias->alias;
            array_push($productList, $product);
        }

        foreach ($products as $prd) {
            array_push($productList, $prd);
        }

        $productList = collect($productList)->sortBy('nama_barang');
        $productList = $productList->unique('id');

        return response()->json(['success' => 'result data', 'data' => $productList->values()->all(), 'alias' => $aliasProduct]);
    }

    public function getProduct(Request $request)
    {
        $admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        if ($request->has('fid_group')) {
            $memberToko = GroupMember::where('fid_user', $admin)->where('fid_group', $request->fid_group)->first();
        }

        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->where('fid_barang', $request->id)->first();

        $product = Product::where('id', $request->id)->first();
        if (isset($aliasProduct)) {
            $product->nama_barang = $aliasProduct->alias;
            if ($aliasProduct->harga > 0) {
                $product->harga = $aliasProduct->harga;
            }
        }

        return response()->json([
            'success' => 1,
            'message' => 'info product Berhasil Diambil',
            'data' => $product
        ]);
    }


    public function getPembayaran(Request $request)
    {
        $admin = Auth()->user()->id;
        $sales = $request->sales;
        $penjualan = Penjualan::where('id', $sales)->first();
        $pembayaran =  DetailPembayaran::where('fid_penjualan', $sales)->where('deleted', 0)->get();
        //$adminName =  DetailPembayaran::where('fid_penjualan', $sales)->get();
        $tx = Penjualan::where('id', $sales)->first();
        $totalTx = $tx->grand_total;
        $totalBayar = 0;
        foreach ($pembayaran as $bayar) {
            $bayar->namaMetode = $bayar->namaPembayaran->nama_metode;
            if ($bayar->diperiksa != 0) {
                $userInfo = User::where('id', $bayar->diperiksa)->first();
                $bayar->diperiksa = $userInfo->nama;
            } else {
                $bayar->diperiksa = 'Belum diperiksa';
            }
            $totalBayar = $totalBayar + $bayar->total_bayar;
        }

        if (is_null($penjualan->pph_persen)) $penjualan->pph_persen = 0;
        if (is_null($penjualan->pph_nominal)) $penjualan->pph_nominal = 0;
        if (is_null($penjualan->ppn_persen)) $penjualan->pph_persen = 0;
        if (is_null($penjualan->pph)) $penjualan->pph = 0;
        if (is_null($penjualan->diskon_persen)) $penjualan->diskon_persen = 0;
        if (is_null($penjualan->diskon_nominal)) $penjualan->diskon_nominal = 0;
        if (is_null($penjualan->biaya_lain_lain)) $penjualan->biaya_lain_lain = 0;

        $sisa = $totalTx - $totalBayar;

        return response()->json([
            'success' => 1,
            'message' => 'get data',
            'data' => $pembayaran,
            'admin' => $admin,
            'sub' => $penjualan->sub_total,
            'total' => $totalTx,
            'bayar' => $totalBayar,
            'ppn_persen' => $penjualan->ppn_persen,
            'ppn' => $penjualan->ppn,
            'pph_persen' => $penjualan->pph_persen,
            'pph' => $penjualan->pph_nominal,
            'diskon_persen' => $penjualan->diskon_persen,
            'diskon_nominal' => $penjualan->diskon_nominal,
            'biaya_lain' => $penjualan->biaya_lain_lain,
            'sisa' => $sisa,
            'no_invoice' => $penjualan->no_faktur
        ]);
    }

    public function postpembayaran(Request $request)
    {
        $admin = Auth()->user()->id;
        $user = Auth()->user();
        $activity = new User_Log();
        $activity->fid_user = $admin;
        $activity->log = "Membuat pembayaran Sales Order ";

        $penjualan = Penjualan::where('id', $request->fid_penjualan)->first();
        $pembayaran = new DetailPembayaran();
        $pembayaran->fid_penjualan =  $request->fid_penjualan;
        $pembayaran->tanggal = $request->tanggal;
        $pembayaran->type_pembayaran = $request->type_pembayaran;
        $pembayaran->total = join('', explode('.', $request->total));
        $pembayaran->total_ppn = join('', explode('.', $request->total_ppn));
        $pembayaran->total_bayar = join('', explode('.', $request->total_bayar));
        $pembayaran->keterangan = $request->keterangan;
        if ($user->role == 7) {
            $pembayaran->diperiksa = $admin;
        } else {
            $pembayaran->diperiksa = 0;
        }
        $pembayaran->created_by = $admin;
        $pembayaran->updated_by = $admin;

        $metode = MetodePembayaran::where('id', $request->type_pembayaran)->first();

        if ($pembayaran->save()) {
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
            // dd($sumPembayaran);

            if ($sumPembayaran >= $penjualan->grand_total) {
                // $penjualan = Penjualan::where('id', $pembayaran->fid_penjualan)->first();
                if ($user->role == 7) {
                    $penjualan->status = 'Lunas';
                } else {
                    $penjualan->status = 'Lunas ( Menunggu Verifikasi )';
                }

                // dd($penjualan);
                $penjualan->update();
            } else {
                $penjualan->status = 'Kurang bayar';
                $penjualan->update();
            }

            return redirect()->back()->with('Success', 'Berhasil menambahkan data baru');
        } else {
            return redirect()->back()->with('Failed', 'Gagal Menambahkan data baru');
        }
    }

    public function updateStatus(Request $request)
    {
        $idx = $request->penjualan;
    }

    public function konfirmasiPembayaran(Request $request)
    {
        $admin = Auth()->user()->id;
        $user = Auth()->user();
        $activity = new User_Log();
        $activity->fid_user =  $admin;
        $activity->log = "Konfirmasi pembayaran ";

        $payment = DetailPembayaran::where('id', $request->id)->first();

        $payment->diperiksa = $admin;
        $payment->updated_by = $admin;
        $payment->save();

        $infoPenjualan = Penjualan::where('id', $payment->fid_penjualan)->first();
        $activity->log = $activity->log . 'sebesar ' . $payment->total . ' untuk invoice ' . $infoPenjualan->no_faktur;
        $activity->save();

        $sumPembayaran  = DetailPembayaran::where('fid_penjualan', $infoPenjualan->id)->sum('total_bayar');
        if ($sumPembayaran == $infoPenjualan->grand_total) {
            $cekVerifikasi = $infoPenjualan->cekKonfirmasiPembayaran();
            if ($cekVerifikasi) {
                $infoPenjualan->status = "Lunas";
                $infoPenjualan->save();
            }
        }



        return response()->json([
            'success' => 1,
            'message' => 'konfirmasi sukses',
            'pemeriksa' => $user->nama,
        ]);
    }

    public function invoice($id)
    {
        $dec = decrypt($id);
        $sales = Penjualan::findOrFail($dec);
        $admin = $sales->created_by;

        $memberToko = GroupMember::where('fid_user', $admin)->first();
        //dd($memberToko);
        $group = $memberToko->group()->first();
        $kodeGroup = $group->logo_toko;
        if (isset($group->logo_toko_alter)) {
            $alterLogo = $group->logo_toko_alter;
        }
        $detail = DetailPengiriman::where('fid_penjualan', $sales->id)->first();
        $barang = DetailPenjualan::where('fid_penjualan', $sales->id)->get();
        $pembayaran = DetailPembayaran::where('fid_penjualan', $sales->id)->get();
        $Total_Bayar = DetailPembayaran::where('fid_penjualan', $sales->id)->sum('total_bayar');
        $salesInfo = User::where('id', $admin)->first();
        //dd($pembayaran);
        if (isset($alterLogo)) {
            return view('dashboard.part-lain.invoice', compact('sales', 'kodeGroup', 'detail', 'barang', 'pembayaran', 'Total_Bayar', 'salesInfo', 'alterLogo', 'memberToko'));
        } else {
            return view('dashboard.part-lain.invoice', compact('sales', 'kodeGroup', 'detail', 'barang', 'pembayaran', 'Total_Bayar', 'salesInfo', 'memberToko'));
        }
    }

    public function suratJalan($id)
    {

        $dec = decrypt($id);
        // $sales = ::findOrFail($dec);
        $sj = DetailPengiriman::findOrFail($dec);
        $admin = $sj->created_by;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $group = $memberToko->group()->first();
        $kodeGroup = $group->logo_toko;
        if (isset($group->logo_toko_alter)) {
            $alterLogo = $group->logo_toko_alter;
        }
        $detail = List_Item_Pengiriman::where('fid_surat_jalan', $sj->id)->get();
        // $barang = DetailPenjualan::where('fid_penjualan', $sales->id)->get();

        if (isset($alterLogo)) {
            return view('dashboard.part-lain.suratJalan', compact('kodeGroup', 'detail', 'sj', 'alterLogo'));
        } else {
            return view('dashboard.part-lain.suratJalan', compact('kodeGroup', 'detail', 'sj'));
        }
    }

    public function Kwitansi($id)
    {
        // $dec = decrypt($id);
        $pembayaran = DetailPembayaran::where('id', $id)->first();
        $penjualan = Penjualan::where('id', $pembayaran->fid_penjualan)->first();

        // dd($penjualan);
        $customer = Customer::where('id', $penjualan->fid_customer)->first();
        $group = GroupToko::where('id', $penjualan->fid_group)->first();
        // dd($customer);
        return view('dashboard.part-lain.kwitansi', compact('pembayaran', 'customer', 'penjualan', 'group'));
    }

    public function getDataTokped(Request $request)
    {
        $order = [
            [
                'id' => '22597',
                'invoice' => "INV/20230904/MPL/3438991000",
                'customer' => 'Agus gunawan Tara Salvia',
                'tanggal' => '2023-09-04',
                'status' => 'ood',
                'item' =>
                [
                    0 =>
                    [
                        'nama' => 'Meja Kerja Meja Kantor Meja Staff Minimalis Kony KD 1260 PL',
                        'jml' => '2',
                        'harga' => '755000.00'
                    ]
                ]
            ],
            [
                'id' => '22715',
                'invoice' => "INV/20230906/MPL/3443925797",
                'customer' => 'Ryan',
                'tanggal' => '2023-09-07',
                'status' => 'ood',
                'item' =>
                [
                    0 =>
                    [
                        'nama' => 'Kursi Kerja Kantor Staff KK 4005 E',
                        'jml' => '6',
                        'harga' => '317000.00'
                    ]
                ],
            ]

        ];

        return response()->json([
            'success' => 1,
            'message' => 'Data tokopedia berhasil di ambil',
            'data' => $order,
        ]);
    }

    public function konfirmDataTokped($id)
    {
        //dummy data

        $order = [
            [
                'id' => '22597',
                'invoice' => "INV/20230904/MPL/3438991000",
                'customer' => 'Agus gunawan Tara Salvia',
                'tanggal' => '2023-09-04',
                'status' => 'ood',
                'item' =>
                [
                    0 =>
                    [
                        'nama' => 'Meja Kerja Meja Kantor Meja Staff Minimalis Kony KD 1260 PL',
                        'jml' => '2',
                        'harga' => '755000.00'
                    ],
                ]
            ],
            [
                'id' => '22715',
                'invoice' => "INV/20230906/MPL/3443925797",
                'customer' => 'Ryan',
                'tanggal' => '2023-09-07',
                'status' => 'ood',
                'item' =>
                [
                    0 =>
                    [
                        'nama' => 'Kursi Kerja Kantor Staff KK 4005 E',
                        'jml' => '6',
                        'harga' => '317000.00'
                    ],
                    1 =>
                    [
                        'nama' => 'Meja Kerja Meja Kantor Meja Staff Minimalis Kony KD 1260 PL',
                        'jml' => '2',
                        'harga' => '755000.00'
                    ],
                ],
            ]

        ];

        $order = collect($order);
        $admin = Auth()->user()->id;

        $order = $order->where('id', $id);
        $order = $order[1];
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $customer = Customer::all();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();
        $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
        $getRelation = $memberToko->group()->first();
        $kode = $getRelation->kode_invoice;
        $date = Carbon::now(); //->Format('y/m/d');
        $y = $date->format('y');
        $m = $date->format('m');
        $d = $date->format('d');
        $invoiceKode = $kode . '/' . $y . '/' . $m . '/';

        $lastFaktur = Penjualan::where('no_faktur', 'LIKE', '%' . $invoiceKode . '%')->OrderBy('no_faktur', 'DESC')->first();
        // dd($lastFaktur);
        if ($lastFaktur) {
            $lastFakturs = $lastFaktur->no_faktur;
            $lastFakturs = explode('/', $lastFakturs);

            $lastFakturs = sprintf("%04d", intval($lastFakturs[count($lastFakturs) - 1]) + 1);
            $PrefixFaktur = $invoiceKode . $d . '/' . $lastFakturs;
            // dd($PrefixFaktur);

        } else {
            $PrefixFaktur = $invoiceKode . $d . '/' . '0001';
        }

        $getInvoice = $PrefixFaktur;

        foreach ($aliasProduct as $ap) {
            $tgtProduct = $product->firstWhere('id', $ap->fid_barang);
            $tgtProduct->nama_barang = $ap->alias;
            if ($ap->harga > 0) {
                $tgtProduct->harga = $ap->harga;
            }
        }
        //dd($order);

        return view('dashboard.salse.konfirmData', compact(
            'customer',
            'product',
            'group',
            'aliasProduct',
            'getInvoice',
            'jenis_barang',
            'order'
        ));
    }

    public function koreksiDataPenjualan()
    {
        //$admin = Auth()->user()->id;
        //$user = Auth()->user();
        //if($user->role == 3 ){
        //perbaikan harga dsb 
        /*
            $penjualan = Penjualan::where('fid_group','!=', 2)->where('batal', '0')->get();

            $dataCorrupt = [];
            foreach($penjualan as $pj){
                $pj->Detailpenjualan;
                $totalSeharusnya = 0;
                foreach($pj->Detailpenjualan as $item){
                    if($item->deleted !== '1'){
                        $totalSeharusnya = $totalSeharusnya + $item->total;
                    }
                    //$totalSeharusnya = $totalSeharusnya + $item->total;
                }
                if(isset($pj->diskon_nominal)){
                    $totalSeharusnya = $totalSeharusnya - $pj->diskon_nominal;
                }
                if(isset($pj->ppn)){
                    $totalSeharusnya = $totalSeharusnya + $pj->ppn;
                }
                if(isset($pj->pph_nominal)){
                    $totalSeharusnya = $totalSeharusnya - $pj->pph_nominal;
                }
                if(isset($pj->biaya_lain_lain)){
                    $totalSeharusnya = $totalSeharusnya + $pj->biaya_lain_lain;
                }
                $gt = $pj->grand_total;
                $pj->seharusnya = $totalSeharusnya;

                if($gt != $totalSeharusnya){
                    array_push($dataCorrupt, $pj);
                }
            }
        */

        //perbaikan jenis transaksi yang jadi pasar 
        $penjualan = Penjualan::where('jenis_transaksi', 'LIKE', '%Pasar%')->where('batal', '0')->get();

        $dataCorrupt = [];
        foreach ($penjualan as $pj) {
            $pj->jenis_transaksi = "Marketplace";
            $pj->save();

            array_push($dataCorrupt, $pj);
        }
        return response()->json([
            'success' => 1,
            'message' => 'Data penjualan berhasil di perbaiki',
            'data' => $dataCorrupt,
        ]);
        //}
    }

    public function ambilPenjualanJson(Request $request)
    {
        if ($request->has('startDate')) {
            $startDate = $request->startDate;
            $endDate = $request->endDate;
        } else {
            $startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
            $endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
        }

        if ($request->has('email')) {
            $user = User::where('email', $request->email)->first();
            if (isset($user)) {
                $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->whereIn('fid_group', [3, 4])->where('fid_user', $user->id)->get();
            } else {
                return response()->json([
                    'success' => 0,
                    'message' => 'User dengan email tersebut tidak ada',
                    'data' => null
                ]);
            }
        } else {
            $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->whereIn('fid_group', [3, 4])->get();
        }

        $exportedList = [];
        foreach ($listPenjualan as $jual) {
            $paymentList = [];
            $productList = [];
            $objPenjualan = (object)[];
            $objPenjualan->id_penjualan = $jual->id;
            if (isset($jual->customer->nama_customer)) {
                $objPenjualan->customer = $jual->customer->nama_customer;
                $objPenjualan->infoLengkapCustomer = $jual->customer;
            } else {
                $objPenjualan->customer = "data customer terhapus";
            }
            $objPenjualan->tanggal_penjualan = $jual->tanggal;
            $objPenjualan->status = $jual->status;
            $objPenjualan->nama_sales = $jual->admin->nama;
            $objPenjualan->email_sales = $jual->admin->email;
            $objPenjualan->keterangan = strip_tags($jual->keterangan);
            $objPenjualan->sumber_transaksi = $jual->jenis_transaksi;
            $objPenjualan->sub_total = $jual->sub_total;
            $objPenjualan->ppn = $jual->ppn;
            $objPenjualan->ppn_persen = $jual->ppn_persen;
            $objPenjualan->pph_persen = $jual->pph_persen;
            $objPenjualan->pph_nominal = $jual->pph_nominal;
            $objPenjualan->harga_barang_termasuk_ppn = $jual->ppn_tercantum;
            $objPenjualan->diskon_nominal = $jual->diskon_nominal;
            $objPenjualan->diskon_persen = $jual->diskon_persen;
            $objPenjualan->biaya_lain_lain = $jual->biaya_lain_lain;
            $objPenjualan->kode_penjualan = $jual->no_faktur;
            $objPenjualan->toko = $jual->groupToko->nama_toko;
            $objPenjualan->grand_total = $jual->grand_total;

            foreach ($jual->Detailpenjualan as $dtl) {
                $objProduk = (object)[];
                $objProduk->nama = $dtl->productInfo->nama_barang;
                $objProduk->coa = null;
                if (isset($dtl->productInfo->jenis->fid_indukan)) {
                    $objProduk->coa = $dtl->productInfo->jenis->induk_kategori->coa;
                } else {
                    $objProduk->coa = "410124";
                }
                $objProduk->harga_satuan = $dtl->harga_satuan;
                $objProduk->harga_barang = $dtl->harga_barang;
                $objProduk->ppn = $dtl->ppn;
                $objProduk->jumlah = $dtl->jumlah;
                $objProduk->total = $dtl->total;
                if ($dtl->deleted !== '1') {
                    array_push($productList, $objProduk);
                }
            }

            foreach ($jual->listPembayaran as $bayar) {
                $objBayar = (object)[];
                $objBayar->nama_pembayaran = $bayar->namaPembayaran->nama_metode;
                $objBayar->tanggal = $bayar->tanggal;
                $objBayar->total = $bayar->total;
                $objBayar->total_ppn = $bayar->total_ppn;
                $objBayar->total_bayar = $bayar->total_bayar;
                $objBayar->keterangan = $bayar->keterangan;
                if ($bayar->type_pembayaran == 1) {
                    $objBayar->coa = "110200";
                } else {
                    $objBayar->coa = $bayar->namaPembayaran->coa;
                }

                if ($bayar->diperiksa == 0) {
                    $objBayar->diperiksa = "Belum diperiksa";
                } else {
                    $objBayar->diperiksa = $bayar->pemeriksa->nama;
                }
                array_push($paymentList, $objBayar);
            }

            $objPenjualan->pembayaran = $paymentList;
            $objPenjualan->produk = $productList;
            array_push($exportedList, $objPenjualan);
        }

        return response()->json([
            'success' => 1,
            'message' => 'Data penjualan berhasil di ambil',
            'data' => $exportedList,
        ]);
    }

    public function ambilInfoPenjualanSo(Request $request)
    {
        if ($request->has('kode_penjualan')) {
            $listPenjualan = Penjualan::where('no_faktur', $request->kode_penjualan)->get();
            //dd($request->kode_penjualan,$listPenjualan);
            $exportedList = [];
            foreach ($listPenjualan as $jual) {
                $paymentList = [];
                $productList = [];
                $objPenjualan = (object)[];
                $objPenjualan->id_penjualan = $jual->id;
                if (isset($jual->customer->nama_customer)) {
                    $objPenjualan->customer = (object)[];
                    $objPenjualan->customer->id = $jual->customer->id;
                    $objPenjualan->customer->nama_customer = $jual->customer->nama_customer;
                    $objPenjualan->customer->alamat = $jual->customer->alamat;
                    $objPenjualan->customer->npwp = $jual->customer->npwp;
                    $objPenjualan->customer->email = $jual->customer->email;
                    $objPenjualan->customer->no_hp = $jual->customer->no_hp;
                } else {
                    $objPenjualan->customer = "data customer terhapus";
                }
                $objPenjualan->subtotal = $jual->sub_total;
                $objPenjualan->tanggal_penjualan = $jual->tanggal;
                $objPenjualan->status = $jual->status;
                $objPenjualan->nama_sales = $jual->admin->nama;
                $objPenjualan->email_sales = $jual->admin->email;
                $objPenjualan->keterangan = strip_tags($jual->keterangan);
                $objPenjualan->sumber_transaksi = $jual->jenis_transaksi;
                $objPenjualan->ppn = $jual->ppn;
                $objPenjualan->ppn_persen = $jual->ppn_persen;
                $objPenjualan->harga_barang_termasuk_ppn = $jual->ppn_tercantum;
                $objPenjualan->pph_persen = $jual->pph_persen;
                $objPenjualan->pph_nominal = $jual->pph_nominal;
                $objPenjualan->diskon_nominal = $jual->diskon_nominal;
                $objPenjualan->diskon_persen = $jual->diskon_persen;
                $objPenjualan->biaya_lain_lain = $jual->biaya_lain_lain;
                $objPenjualan->kode_penjualan = $jual->no_faktur;
                $objPenjualan->toko = $jual->groupToko->nama_toko;
                $objPenjualan->grand_total = $jual->grand_total;
                $objPenjualan->dibatalkan = $jual->batal;
                $objPenjualan->diapprove = $jual->approval;
                $objPenjualan->alasan_batal = $jual->alasan_pembatalan;

                foreach ($jual->Detailpenjualan as $dtl) {
                    $objProduk = (object)[];
                    $objProduk->nama = $dtl->productInfo->nama_barang;
                    $objProduk->coa = null;
                    if (isset($dtl->productInfo->jenis->fid_indukan)) {
                        $objProduk->coa = $dtl->productInfo->jenis->induk_kategori->coa;
                    } else {
                        $objProduk->coa = "410124";
                    }
                    $objProduk->harga_satuan = $dtl->harga_satuan;
                    $objProduk->harga_barang = $dtl->harga_barang;
                    $objProduk->ppn = $dtl->ppn;
                    $objProduk->jumlah = $dtl->jumlah;
                    $objProduk->total = $dtl->total;

                    if ($dtl->deleted !== '1') {
                        array_push($productList, $objProduk);
                    }
                }

                foreach ($jual->listPembayaran as $bayar) {
                    $objBayar = (object)[];
                    $objBayar->nama_pembayaran = $bayar->namaPembayaran->nama_metode;
                    $objBayar->tanggal = $bayar->tanggal;
                    $objBayar->total = $bayar->total;
                    $objBayar->total_ppn = $bayar->total_ppn;
                    $objBayar->total_bayar = $bayar->total_bayar;
                    $objBayar->keterangan = $bayar->keterangan;
                    if ($bayar->type_pembayaran == 1) {
                        $objBayar->coa = "110200";
                    } else {
                        $objBayar->coa = $bayar->namaPembayaran->coa;
                    }
                    if ($bayar->diperiksa == 0) {
                        $objBayar->diperiksa = "Belum diperiksa";
                    } else {
                        $objBayar->diperiksa = $bayar->pemeriksa->nama;
                    }
                    array_push($paymentList, $objBayar);
                }

                $objPenjualan->pembayaran = $paymentList;
                $objPenjualan->produk = $productList;
                array_push($exportedList, $objPenjualan);
            }

            return response()->json([
                'success' => 1,
                'message' => 'Data Detail penjualan berhasil di ambil',
                'data' => $exportedList,
            ]);
        } else {
            return response()->json([
                'success' => 0,
                'message' => 'Parameter tidak ada',
            ]);
        }
    }

    public function ambilPenjualanBatalJson(Request $request)
    {
        if ($request->auth_code == "SPT-Code") {
            if ($request->has('startDate')) {
                $startDate = $request->startDate;
                $endDate = $request->endDate;
            } else {
                $startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
                $endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
            }


            if ($request->has('email')) {
                $user = User::where('email', $request->email)->first();
                $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->whereNotIn('fid_group', [2, 6])->where('fid_user', $user->id)->get();
            } else {
                $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->whereNotIn('fid_group', [2, 6])->get();
            }

            $exportedList = [];
            foreach ($listPenjualan as $jual) {
                $paymentList = [];
                $productList = [];
                $objPenjualan = (object)[];
                $objPenjualan->id_penjualan = $jual->id;
                if (isset($jual->customer->nama_customer)) {
                    $objPenjualan->customer = $jual->customer->nama_customer;
                } else {
                    $objPenjualan->customer = "data customer terhapus";
                }
                $objPenjualan->tanggal_penjualan = $jual->tanggal;
                $objPenjualan->status = $jual->status;
                $objPenjualan->nama_sales = $jual->admin->nama;
                $objPenjualan->email_sales = $jual->admin->email;
                $objPenjualan->keterangan = strip_tags($jual->keterangan);
                $objPenjualan->sumber_transaksi = $jual->jenis_transaksi;
                $objPenjualan->ppn = $jual->ppn;
                $objPenjualan->ppn_persen = $jual->ppn_persen;
                $objPenjualan->pph_persen = $jual->pph_persen;
                $objPenjualan->pph_nominal = $jual->pph_nominal;
                $objPenjualan->harga_barang_termasuk_ppn = $jual->ppn_tercantum;
                $objPenjualan->diskon_nominal = $jual->diskon_nominal;
                $objPenjualan->diskon_persen = $jual->diskon_persen;
                $objPenjualan->biaya_lain_lain = $jual->biaya_lain_lain;
                $objPenjualan->kode_penjualan = $jual->no_faktur;
                $objPenjualan->toko = $jual->groupToko->nama_toko;
                $objPenjualan->grand_total = $jual->grand_total;
                $objPenjualan->dibatalkan = $jual->batal;
                $objPenjualan->diapprove = $jual->approval;
                $objPenjualan->alasan_batal = $jual->alasan_pembatalan;

                foreach ($jual->Detailpenjualan as $dtl) {
                    $objProduk = (object)[];
                    $objProduk->nama = $dtl->productInfo->nama_barang;
                    $objProduk->coa = null;
                    if (isset($dtl->productInfo->jenis->fid_indukan)) {
                        $objProduk->coa = $dtl->productInfo->jenis->induk_kategori->coa;
                    } else {
                        $objProduk->coa = "410124";
                    }
                    $objProduk->harga_satuan = $dtl->harga_satuan;
                    $objProduk->harga_barang = $dtl->harga_barang;
                    $objProduk->ppn = $dtl->ppn;
                    $objProduk->jumlah = $dtl->jumlah;
                    $objProduk->total = $dtl->total;
                    if ($dtl->deleted !== '1') {
                        array_push($productList, $objProduk);
                    }
                }

                foreach ($jual->listPembayaran as $bayar) {
                    $objBayar = (object)[];
                    $objBayar->nama_pembayaran = $bayar->namaPembayaran->nama_metode;
                    $objBayar->tanggal = $bayar->tanggal;
                    $objBayar->total = $bayar->total;
                    $objBayar->total_ppn = $bayar->total_ppn;
                    $objBayar->total_bayar = $bayar->total_bayar;
                    $objBayar->keterangan = $bayar->keterangan;
                    if ($bayar->type_pembayaran == 1) {
                        $objBayar->coa = "110200";
                    } else {
                        $objBayar->coa = $bayar->namaPembayaran->coa;
                    }
                    if ($bayar->diperiksa == 0) {
                        $objBayar->diperiksa = "Belum diperiksa";
                    } else {
                        $objBayar->diperiksa = $bayar->pemeriksa->nama;
                    }

                    array_push($paymentList, $objBayar);
                }

                $objPenjualan->pembayaran = $paymentList;
                $objPenjualan->produk = $productList;
                array_push($exportedList, $objPenjualan);
            }
        } else {
            $exportedList = [];
        }


        return response()->json([
            'success' => 1,
            'message' => 'Data penjualan yang batal berhasil di ambil',
            'data' => $exportedList,
        ]);
    }

    public function recreateCustomerDariPembelian()
    {
        $listPenjualan = Penjualan::where('batal', '0')->get();
        $listCustHilang = [];
        foreach ($listPenjualan as $jual) {
            $userInfo = Customer::where('id', $jual->fid_customer)->first();
            if (isset($userInfo)) {
            } else {
                $infoKirim = DetailPengiriman::where('fid_penjualan', $jual->id)->first();
                if (isset($infoKirim)) {
                    $cust = new Customer();
                    $cust->id = $jual->fid_customer;
                    $cust->nama_customer = "Harap di perbaiki";
                    $cust->alamat = $infoKirim->alamat;
                    $cust->fid_group = $jual->fid_group;
                    $cust->created_by = $jual->created_by;
                    $cust->updated_by = $jual->created_by;
                    $cust->save();
                } else {
                    $cust = new Customer();
                    $cust->id = $jual->fid_customer;
                    $cust->nama_customer = "Harap di perbaiki";
                    $cust->alamat = "Belum ada alamat untuk penjualan -" . $jual->no_faktur;
                    $cust->fid_group = $jual->fid_group;
                    $cust->created_by = $jual->created_by;
                    $cust->updated_by = $jual->created_by;
                    $cust->save();
                }
                //dd($infoKirim);


                array_push($listCustHilang, $cust);
            }
        }

        return response()->json([
            'success' => 1,
            'message' => 'Data customer yang hilang',
            'data' => $listCustHilang,
        ]);
    }



    public function showDataTermin(Request $request)
    {
        $sales_id = $request->id_sales;
        $termin = Termin_penjualan::where('fid_penjualan', $sales_id)->orderBy('id', 'desc')->get();

        return view('dashboard.salse.dataTermin', compact('termin'));
    }

    public function showFormTermin(Request $request)
    {

        $idSales = $request->id_sales;

        $penjualan = Penjualan::where('id', $idSales)->first();

        return view('dashboard.salse.formTerminSales', compact('penjualan'));
    }

    public function createTerminSales(Request $request)
    {
        $admin = Auth()->user()->id;
        DB::beginTransaction();
        try {
            $termin = new Termin_penjualan();
            $termin->fid_penjualan = $request->id_sales;
            $termin->tanggal_tempo = $request->date;
            $termin->keterangan = $request->note;
            $termin->nominal = $request->nominal;
            $termin->created_by = $admin;

            $termin->save();

            DB::commit();
            return response()->json([
                'message' => 'Data termin berhasil di buat',
                'success' => 1,
                'data' => [
                    'termin' => $termin
                ],
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Data termin gagal di buat cek kembali data kamu',
                'success' => 0,
                'data' => $e->getMessage()
            ], 500);
        }
    }

    public function RevisiSales(Request $request)
    {
        $admin = Auth()->user()->id;
        $id = $request->ex;
        // log::info($request->ex);
        // dd($id);
        $dec = decrypt($id);
        $Penjualan = Penjualan::where('id', $dec)->first();
        $alasan = $request->alasan_revisi;
        //dd($Penjualan);
        $detailPenjualan = DetailPenjualan::where('fid_penjualan', $Penjualan->id)->get();
        $pengiriman = DetailPengiriman::where('fid_penjualan', $Penjualan->id)->first();
        if ($pengiriman) {
            $detailPengiriman = List_Item_Pengiriman::where('fid_surat_jalan', $pengiriman->id)->get();
        } else {
            $detailPengiriman = [];
        }

        $memberToko = GroupMember::where('fid_user', $admin)->first();

        $allowEdit = false;
        $sysDate = Carbon::parse()->toDateString();
        $dataDate = Carbon::parse($Penjualan->created_at)->toDateString();
        if ($sysDate == $dataDate) {
            $allowEdit = true;
        }


        $customer = Customer::where('fid_group', $Penjualan->fid_group)->get();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();

        if ($memberToko) {
            $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
            $getRelation = $memberToko->group()->first();
            return view('dashboard.salse.RevisiSales', compact(
                'Penjualan',
                'detailPenjualan',
                'detailPengiriman',
                'customer',
                'product',
                'group',
                'aliasProduct',
                'jenis_barang',
                'memberToko',
                'pengiriman',
                'allowEdit',
                'alasan'
            ));
        } else {

            return view('dashboard.salse.RevisiSales', compact(
                'Penjualan',
                'detailPenjualan',
                'detailPengiriman',
                'customer',
                'product',
                'group',
                'jenis_barang',
                'memberToko',
                'pengiriman',
                'allowEdit',
                'alasan'
            ));
        }
    }


    public function postRequestRevisiSales(Request $request)
    {
        $admin = Auth()->user()->id;
        $role_admin = Auth()->user()->role_admin->nama_role;

        $penjualan = $request->penjualan_id;
        $dec = decrypt($penjualan);

        $tgtPenjualan = Penjualan::where('id', $dec)->first();
        DB::beginTransaction();

        try {
            $activity = new User_Log();
            $activity->fid_user =  $admin;
            $activity->log = "Membuat Revisi Penjualan ";

            $memberToko = GroupMember::where('fid_user', $admin)->first();

            if ($memberToko->fid_group == 2) {
                //dd($request);
            }
            if ($request->has('fid_group')) {
                $group = GroupToko::where('id', $request->fid_group)->first();
            } else {
                $group = $memberToko->group()->first();
            }

            // dd($request->fid_user);

            $pengajuan_koreksi = new PengajuanKoreksiPenjualan();
            $pengajuan_koreksi->no_faktur = $tgtPenjualan->no_faktur;
            $pengajuan_koreksi->fid_penjualan = $tgtPenjualan->id;
            $pengajuan_koreksi->fid_group = $tgtPenjualan->fid_group;
            $pengajuan_koreksi->fid_user = $request->fid_user;
            // Cek tanggal dengan data sebelumnya
            if ($tgtPenjualan->tanggal == $request->tanggal) {
                $pengajuan_koreksi->tanggal = $tgtPenjualan->tanggal;
            } else {
                $requestDate = Carbon::parse($request->tanggal);
                $thirtyDaysAgo = Carbon::now()->subDays(30);
                
                if ($requestDate->lt($thirtyDaysAgo)) {
                    return response()->json([
                        'message' => 'Tanggal melebihi batas 30 hari ke belakang',
                        'success' => 0
                    ], 400);
                }
                
                $pengajuan_koreksi->tanggal = $request->tanggal;
            }
            $pengajuan_koreksi->tanggal_kirim = $request->tanggal_kirim;
            
            // $pengajuan_koreksi->tunggu_konfirmasi_customer = $request->tunggu_konfirmasi_customer;
            $pengajuan_koreksi->jenis_pengiriman = $request->jenis_pengiriman;
            $pengajuan_koreksi->jenis_transaksi = $request->jenis_transaksi;
            $pengajuan_koreksi->keterangan = $request->keterangan;
            $pengajuan_koreksi->sub_total = $request->sub_total;
            $pengajuan_koreksi->diskon_persen = $request->diskon_persen;
            $pengajuan_koreksi->diskon_nominal = $request->diskon_nominal;
            $pengajuan_koreksi->biaya_lain_lain = $request->biaya_lain_lain;
            $pengajuan_koreksi->ppn = $request->ppn;
            if ($request->has('ppn_tercantum')) {
                if ($request->ppn_tercantum == 1) {
                    $pengajuan_koreksi->ppn_tercantum = $request->ppn_tercantum;
                } else {
                    $pengajuan_koreksi->ppn_tercantum = 0;
                }
            } else {
                $pengajuan_koreksi->ppn_tercantum = 0;
            }
            $pengajuan_koreksi->ppn_persen = $request->ppn_persen;
            $pengajuan_koreksi->pph_persen = $request->pph_persen;
            $pengajuan_koreksi->pph_nominal = $request->pph_nominal;
            $pengajuan_koreksi->grand_total = $request->grand_total;
            $pengajuan_koreksi->status = $tgtPenjualan->status;
            $pengajuan_koreksi->created_by = $admin;
            $pengajuan_koreksi->updated_by = $admin;
            $pengajuan_koreksi->alasan_revisi = $request->alasan_revisi;
            $pengajuan_koreksi->fid_customer = $request->fid_customer;

            if ($pengajuan_koreksi->save()) {
                $activity->save();
                if ($request->has('productKoreksi')) {
                    // dd($request->productKoreksi);
                    $product = $request->productKoreksi;

                    foreach ($product as $product_koreksi) {
                        // dd($product_koreksi['variasi']);
                        $barang = Product::where('id', $product_koreksi['alias'])->first();

                        $detailKoreksi = new PengajuanKoreksiPenjualanDetail();
                        $detailKoreksi->fid_koreksi_penjualan  = $pengajuan_koreksi->id;
                        $detailKoreksi->fid_jenis_barang = $barang->fid_jenis_barang;
                        $detailKoreksi->fid_barang =  $product_koreksi['alias']; //alias barang
                        $detailKoreksi->fid_varian =  $product_koreksi['variasi'];
                        $detailKoreksi->jumlah =  $product_koreksi['jumlah'];
                        $detailKoreksi->harga_satuan =  $product_koreksi['harga_satuan'];
                        if ($request->has('ppn_tercantum')) {
                            if ($request->ppn_tercantum == 1) {
                                $detailKoreksi->harga_barang = $product_koreksi['harga_barang'];
                                $detailKoreksi->ppn = $product_koreksi['ppn_barang'];
                            } else {
                                $detailKoreksi->harga_barang = $product_koreksi['harga_satuan'];
                                $detailKoreksi->ppn = 0;
                            }
                        } else {
                            $detailKoreksi->harga_barang = $product_koreksi['harga_satuan'];
                            $detailKoreksi->ppn = 0;
                        }

                        $detailKoreksi->total =   $product_koreksi['total'];
                        $detailKoreksi->keterangan =  $product_koreksi['keterangan'];
                        // if (!isset($productSales['keterangan'])) {
                        //     $detailKoreksi->keterangan = '';
                        // }
                        $detailKoreksi->created_by = $admin;
                        $detailKoreksi->updated_by = $admin;
                        // dd($penjualanDetail);
                        $detailKoreksi->save();
                    }
                }
            }
            // dd($pengajuan_koreksi, $detailKoreksi);

            DB::commit();
            // return response()->json([
            //     'message' => 'Data berhasil di masukan',
            //     'data' => [
            //         'pengajuan' => $pengajuan_koreksi,
            //         // 'pengajuan_detail' => $detailKoreksi,
            //     ]
            // ], 200);

            return redirect()->route('sales')->with('success', 'Data request revisi berhasil di buat , mohon tunggu persetujuan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Data request gagal di buat , cek kembali data anda');
            Log::error('Error message', $e->getMessage());
            // return response()->json([
            //     'message' => 'Data gagal di masukan',
            //     'error' => $e->getMessage()
            // ], 500);
        }
    }


    public function ViewRequestRevisi(Request $request)
    {
        $admin = Auth()->user()->id;
        $id = $request->ex;
        // dd($request);
        $dec = decrypt($id);
        // log::info($request);
        $allowEdit = false;

        $pengajuan = PengajuanKoreksiPenjualan::where('id', $dec)->first();
        $detailKoreksi = PengajuanKoreksiPenjualanDetail::where('fid_koreksi_penjualan', $pengajuan->id)->get();
        $memberToko = GroupMember::where('fid_user', $admin)->first();
        $customer = Customer::where('fid_group', $pengajuan->fid_group)->get();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();

        if ($memberToko) {
            $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
            $getRelation = $memberToko->group()->first();

            return view('dashboard.salse.viewRequestRevisi', compact(
                'admin',
                'pengajuan',
                'detailKoreksi',
                'memberToko',
                'customer',
                'product',
                'group',
                'aliasProduct',
                'jenis_barang',
                'allowEdit',
                'getRelation'
            ));
        } else {
            return view('dashboard.salse.viewRequestRevisi', compact(
                'admin',
                'pengajuan',
                'detailKoreksi',
                'memberToko',
                'customer',
                'product',
                'group',
                'jenis_barang',
                'allowEdit',
            ));
        }
    }

    public function ApprovKoreksi(Request $request)
    {
        $admin = Auth()->user()->id;
        $id = $request->ex;
        // $id = 'eyJpdiI6IlJmYThiVndnVGlaWFZySUJJM2VwWmc9PSIsInZhbHVlIjoiTlFxMGRqcEFoU3JCMHpPMkEyRkptdz09IiwibWFjIjoiYWQ3ZDFmZjU3OGU4NjFmODRjNTIxZDg1NzUwNTM5NjA5MjQzMjNjOWM4ODRmZDdhMjkzNTQxZjk1MzNlM2Q4MCIsInRhZyI6IiJ9';
        // dd($request);
        $dec = decrypt($id);

        $Koreksi = PengajuanKoreksiPenjualan::with('detailKoreksi', 'Penjualan.Detailpenjualan')
            ->find($dec);

        if (!$Koreksi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan koreksi tidak ditemukan.'
            ], 404);
        }

        if ($Koreksi->approval    == 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan koreksi ini sudah disetujui sebelumnya.'
            ], 400);
        }


        DB::beginTransaction();

        try {
            $Koreksi->approval = 1;
            $Koreksi->fid_user_approval = $admin;
            $Koreksi->save();


            $penjualan = $Koreksi->penjualan;


            if (!$penjualan) {
                throw new \Exception('Data penjualan tidak di temukan');
            }

            //data penjualan di copy ke tabel penjualan dikoreksi dan penjualan dikoresi detail

            $penjualan_dikoreksi = new PenjualanDikoreksi();
            $dataPenjualan = $penjualan->toArray();
            $filteredPenjualanData = Arr::except($dataPenjualan, [
                'id',
                'created_at',
                'updated_at',
                'status',
                'batal',
                'approval',
                'fid_user_approval',
                'alasan_pembatalan'
            ]);
            $penjualan_dikoreksi->fill($filteredPenjualanData);
            $penjualan_dikoreksi->fid_penjualan = $penjualan->id;
            $penjualan_dikoreksi->fid_koreksi = $Koreksi->id;
            $penjualan_dikoreksi->save();



            foreach ($penjualan->Detailpenjualan as $detail) {
                $penjualan_dikoreksi_detail = new PenjualanDikoreksiDetail();
                $dataDetailPenjualan = $detail->toArray();
                $filterDataPenjualan = Arr::except($dataDetailPenjualan, [
                    'id',
                    'created_at',
                    'updated_at',
                    'fid_penjualan',
                    'deleted'
                ]);
                $penjualan_dikoreksi_detail->fill($filterDataPenjualan);
                $penjualan_dikoreksi_detail->fid_penjualan_dikoreksi = $penjualan_dikoreksi->id;
                $penjualan_dikoreksi_detail->save();
            }


            // data penjualan dan detail penjualan di revisi/update dari data penjualan koreksi dan penjualan koreksi detail

            $dataKoreksi = $Koreksi->toArray();
            $penjualan->fid_user = $dataKoreksi['fid_user'];
            $penjualan->tanggal = $dataKoreksi['tanggal'];
            $penjualan->tanggal_kirim = $dataKoreksi['tanggal_kirim'];
            $penjualan->jenis_pengiriman = $dataKoreksi['jenis_pengiriman'];
            $penjualan->jenis_transaksi = $dataKoreksi['jenis_transaksi'];
            $penjualan->keterangan = $dataKoreksi['keterangan'];
            $penjualan->sub_total = $dataKoreksi['sub_total'];
            $penjualan->diskon_persen = $dataKoreksi['diskon_persen'];
            $penjualan->diskon_nominal = $dataKoreksi['diskon_nominal'];
            $penjualan->biaya_lain_lain = $dataKoreksi['biaya_lain_lain'];
            $penjualan->ppn = $dataKoreksi['ppn'];
            $penjualan->ppn_tercantum = $dataKoreksi['ppn_tercantum'];
            $penjualan->ppn_persen = $dataKoreksi['ppn_persen'];
            $penjualan->pph_persen = $dataKoreksi['pph_persen'];
            $penjualan->pph_nominal = $dataKoreksi['pph_nominal'];
            $penjualan->created_by  = $dataKoreksi['created_by'];
            $penjualan->updated_by  = $dataKoreksi['updated_by'];
            $penjualan->fid_customer = $dataKoreksi['fid_customer'];
            $penjualan->save();





            DetailPenjualan::where('fid_penjualan', $penjualan->id)->delete();

            foreach ($Koreksi->detailKoreksi as $detailKoreksi) {
                $newPenjualanDetail = new DetailPenjualan();
                $dataKoreksiDetail = $detailKoreksi->toArray();


                $filterKoreksiDetail = Arr::except($dataKoreksiDetail, [
                    'id',
                    'created_at',
                    'updated_at',
                    'fid_pengajuan_koreksi_penjualan',
                    'fid_penjualan',
                    // Relasi ke detail koreksi
                    'detail_koreksi'
                ]);

                $newPenjualanDetail->fill($filterKoreksiDetail);
                $newPenjualanDetail->fid_penjualan = $penjualan->id; // Link ke penjualan asli yang baru saja di-update
                $newPenjualanDetail->save();
            }

            // update ke pengiriman 
            $delivery = DetailPengiriman::where('fid_penjualan', $penjualan->id)->first();
            $delivery->tanggal_sj = $Koreksi->tanggal;
            $delivery->tipe = $Koreksi->jenis_pengiriman;
            $delivery->tanggal_kirim = $Koreksi->tanggal_kirim;
            $delivery->alamat = $Koreksi->Customer->alamat;
            $delivery->keterangan = $Koreksi->keterangan;
            $delivery->customer = $Koreksi->Customer->nama_customer;
            $delivery->pengiriman = $Koreksi->jenis_pengiriman;
            $delivery->jenis_surat_jalan = "Khusus";
            $delivery->created_by = $admin;
            $delivery->updated_by = $admin;
            $delivery->save();

            List_Item_Pengiriman::where('fid_surat_jalan', $delivery->id)->delete();

            foreach ($Koreksi->detailKoreksi as $detailKoreksi) {
                $newListDelivery = new List_Item_Pengiriman();
                $newListDelivery->fid_surat_jalan = $delivery->id;
                $newListDelivery->fid_jenis_barang = $detailKoreksi->fid_jenis_barang;
                $newListDelivery->fid_barang = $detailKoreksi->fid_barang;
                $newListDelivery->fid_varian = $detailKoreksi->fid_varian;
                $newListDelivery->keterangan = $detailKoreksi->keterangan;
                $newListDelivery->jumlah = $detailKoreksi->jumlah;
                $newListDelivery->created_by = $admin;
                $newListDelivery->updated_by = $admin;
                $newListDelivery->save();
            }


            //    dd($Koreksi, $penjualan, $penjualan_dikoreksi, $penjualan_dikoreksi_detail);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan koreksi berhasil disetujui dan data penjualan diperbarui.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal menyetujui koreksi ID: {$dec}. Error: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memproses persetujuan: ' . $e->getMessage()
            ], 500);
        }
    }


    public function RejectedRevisi(Request $request)
    {

        $admin = Auth()->user()->id;
        $id = $request->ex;
        // $id = 'eyJpdiI6IlJmYThiVndnVGlaWFZySUJJM2VwWmc9PSIsInZhbHVlIjoiTlFxMGRqcEFoU3JCMHpPMkEyRkptdz09IiwibWFjIjoiYWQ3ZDFmZjU3OGU4NjFmODRjNTIxZDg1NzUwNTM5NjA5MjQzMjNjOWM4ODRmZDdhMjkzNTQxZjk1MzNlM2Q4MCIsInRhZyI6IiJ9';
        // dd($request);
        $dec = decrypt($id);

        $Koreksi = PengajuanKoreksiPenjualan::with('detailKoreksi', 'Penjualan.Detailpenjualan')
            ->find($dec);

        if (!$Koreksi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan koreksi tidak ditemukan.'
            ], 404);
        }

        if ($Koreksi->approval    == 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan koreksi ini sudah disetujui sebelumnya.'
            ], 400);
        }
        DB::beginTransaction();

        try {
            $Koreksi->batal = 1;
            $Koreksi->fid_user_approval = $admin;
            $Koreksi->save();
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan koreksi berhasil disetujui dan data penjualan diperbarui.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal menyetujui koreksi ID: {$dec}. Error: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memproses persetujuan: ' . $e->getMessage()
            ], 500);
        }
    }



    public function editRequestRevisi(Request $request)
    {
        $admin = Auth()->user()->id;
        $id = $request->ex;
        // log::info($request->ex);
        // dd($id);
        $dec = decrypt($id);
        $pengajuan = PengajuanKoreksiPenjualan::where('id', $dec)->first();

        if (!$pengajuan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan koreksi tidak ditemukan.'
            ], 404);
        }

        if ($pengajuan->approval    == 1 || $pengajuan->batal == 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan koreksi ini sudah disetujui/di batalkan sebelumnya.'
            ], 400);
        }


        $detailkoreksi = PengajuanKoreksiPenjualanDetail::where('fid_koreksi_penjualan', $pengajuan->id)->get();


        $memberToko = GroupMember::where('fid_user', $admin)->first();

        $allowEdit = false;
        if ($pengajuan->approval    == 0 && $pengajuan->batal == 0) {
            $allowEdit = true;
        }

        $customer = Customer::where('fid_group', $pengajuan->fid_group)->get();
        $product = Product::all();
        $group = GroupToko::all();
        $jenis_barang = Barang_jenis::all();

        if ($memberToko) {
            $aliasProduct = Barang_Alias::where('fid_group',  $memberToko->fid_group)->get();
            $getRelation = $memberToko->group()->first();
            return view('dashboard.salse.viewRequestRevisi', compact(
                'pengajuan',
                'detailkoreksi',
                'customer',
                'product',
                'group',
                'aliasProduct',
                'jenis_barang',
                'memberToko',

                'allowEdit',

            ));
        } else {

            return view('dashboard.salse.viewRequestRevisi', compact(
                'pengajuan',
                'detailkoreksi',
                'customer',
                'product',
                'group',
                'jenis_barang',
                'memberToko',

                'allowEdit',

            ));
        }
    }

    public function postEditRevisi(Request $request)
    {
        $admin = Auth()->user()->id;

        $pangajuan_id = $request->pengajuan_id;
        $dec = decrypt($pangajuan_id);

        $pengajuan_koreksi = PengajuanKoreksiPenjualan::findOrFail($dec);
        $tgtPenjualan = Penjualan::where('id', $pengajuan_koreksi->fid_penjualan)->first();
        $allowEdit = False;
        if ($pengajuan_koreksi->approval == 0 && $pengajuan_koreksi->batal == 0) {
            $allowEdit = true;
        }

        DB::beginTransaction();
        try {

            $activity = new User_Log();
            $activity->fid_user =  $admin;
            $activity->log = "Edit Revisi Sales Order ";

            $memberToko = GroupMember::where('fid_user', $admin)->first();
            $group = $memberToko->group()->first();


            if ($allowEdit) {
                $pengajuan_koreksi->no_faktur = $tgtPenjualan->no_faktur;
                $pengajuan_koreksi->fid_user = $request->fid_user;
                $pengajuan_koreksi->tanggal = $request->tanggal;
                $pengajuan_koreksi->tanggal_kirim = $request->tanggal_kirim;
                $pengajuan_koreksi->jenis_pengiriman = $request->jenis_pengiriman;
                $pengajuan_koreksi->jenis_transaksi = $request->jenis_transaksi;
                $pengajuan_koreksi->keterangan = $request->keterangan;
                $pengajuan_koreksi->sub_total = $request->sub_total;
                $pengajuan_koreksi->diskon_persen = $request->diskon_persen;
                $pengajuan_koreksi->diskon_nominal = $request->diskon_nominal;
                $pengajuan_koreksi->biaya_lain_lain = $request->biaya_lain_lain;
                $pengajuan_koreksi->ppn = $request->ppn;
                if ($request->has('ppn_tercantum')) {
                    if ($request->ppn_tercantum == 1) {
                        $pengajuan_koreksi->ppn_tercantum = $request->ppn_tercantum;
                    } else {
                        $pengajuan_koreksi->ppn_tercantum = 0;
                    }
                } else {
                    $pengajuan_koreksi->ppn_tercantum = 0;
                }
                $pengajuan_koreksi->ppn_persen = $request->ppn_persen;
                $pengajuan_koreksi->pph_persen = $request->pph_persen;
                $pengajuan_koreksi->pph_nominal = $request->pph_nominal;
                $pengajuan_koreksi->grand_total = $request->grand_total;
                $pengajuan_koreksi->status = $tgtPenjualan->status;
                $pengajuan_koreksi->created_by = $admin;
                $pengajuan_koreksi->updated_by = $admin;

                $pengajuan_koreksi->fid_customer = $request->fid_customer;

                if ($pengajuan_koreksi->save()) {
                    $activity->save();
                    if ($request->has('productKoreksi')) {
                        // dd($request->productKoreksi);
                        $product = $request->productKoreksi;

                        foreach ($product as $k => $product_koreksi) {
                            // dd($product_koreksi['variasi']);
                            if (isset($product_koreksi['id'])) {
                                $detailKoreksi = PengajuanKoreksiPenjualanDetail::where('id', $product_koreksi['id'])->where('fid_koreksi_penjualan', $pengajuan_koreksi->id)->first();
                                if ($product_koreksi['alias'] == '0') {
                                    $detailKoreksi->deleted = 1;
                                    $detailKoreksi->updated_by = $admin;
                                    $detailKoreksi->save();
                                } else {
                                    $barang = Product::where('id', $product_koreksi['alias'])->first();
                                    $detailKoreksi->fid_jenis_barang = $barang->fid_jenis_barang;
                                    $detailKoreksi->fid_barang =  $product_koreksi['alias']; //alias barang
                                    $detailKoreksi->fid_varian =  $product_koreksi['variasi'];
                                    $detailKoreksi->jumlah =  $product_koreksi['jumlah'];
                                    $detailKoreksi->harga_satuan =  $product_koreksi['harga_satuan'];
                                    if ($request->has('ppn_tercantum')) {
                                        if ($request->ppn_tercantum == 1) {
                                            $detailKoreksi->harga_barang = $product_koreksi['harga_barang'];
                                            $detailKoreksi->ppn = $product_koreksi['ppn_barang'];
                                        } else {
                                            $detailKoreksi->harga_barang = $product_koreksi['harga_satuan'];
                                            $detailKoreksi->ppn = 0;
                                        }
                                    } else {
                                        $detailKoreksi->harga_barang = $product_koreksi['harga_satuan'];
                                        $detailKoreksi->ppn = 0;
                                    }

                                    $detailKoreksi->total =   $product_koreksi['total'];
                                    $detailKoreksi->keterangan =  $product_koreksi['keterangan'];
                                    if (!isset($productSales['keterangan'])) {
                                        $detailKoreksi->keterangan = '';
                                    }
                                    $detailKoreksi->created_by = $admin;
                                    $detailKoreksi->updated_by = $admin;
                                    // dd($penjualanDetail);
                                    $detailKoreksi->save();
                                }
                            } else {
                                $barang = Product::where('id', $product_koreksi['alias'])->first();
                                $detailKoreksi = new PengajuanKoreksiPenjualanDetail();
                                $detailKoreksi->fid_koreksi_penjualan = $pengajuan_koreksi->id;
                                $detailKoreksi->fid_jenis_barang = $barang->fid_jenis_barang;
                                $detailKoreksi->fid_barang =  $product_koreksi['alias']; //alias barang
                                $detailKoreksi->fid_varian =  $product_koreksi['variasi'];
                                $detailKoreksi->jumlah =  $product_koreksi['jumlah'];
                                $detailKoreksi->harga_satuan =  $product_koreksi['harga_satuan'];
                                if ($request->has('ppn_tercantum')) {
                                    if ($request->ppn_tercantum == 1) {
                                        $detailKoreksi->harga_barang = $product_koreksi['harga_barang'];
                                        $detailKoreksi->ppn = $product_koreksi['ppn_barang'];
                                    } else {
                                        $detailKoreksi->harga_barang = $product_koreksi['harga_satuan'];
                                        $detailKoreksi->ppn = 0;
                                    }
                                } else {
                                    $detailKoreksi->harga_barang = $product_koreksi['harga_satuan'];
                                    $detailKoreksi->ppn = 0;
                                }

                                $detailKoreksi->total =   $product_koreksi['total'];
                                $detailKoreksi->keterangan =  $product_koreksi['keterangan'];
                                if (!isset($productSales['keterangan'])) {
                                    $detailKoreksi->keterangan = '';
                                }
                                $detailKoreksi->created_by = $admin;
                                $detailKoreksi->updated_by = $admin;
                                // dd($penjualanDetail);
                                $detailKoreksi->save();
                            }
                        }
                    }
                }

                DB::commit();
                return redirect()->route('sales')->with('success', 'Data request revisi berhasil di buat , mohon tunggu persetujuan');
            }
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error message {$e->getMessage()}");
            return redirect()->back()->with('error', 'Data request gagal di buat , cek kembali data anda');
        }
    }


    // public function Sales(Request $request)
    // {
    //     $admin = Auth()->user()->id;
    //     $user = User::where('id', $admin)->with('role_admin')->whereHas('role_admin', function ($query) {
    //         $query->where('nama_role', 'Marketing');
    //     })
    //         ->first();
    //     $perPage = 2; // jumlah item data yang akan diambil setiap kali panggil
    //     $memberToko = GroupMember::where('fid_user', $admin)->first();
    //     $totalQuery = 0;

    //     if ($memberToko) {
    //         $metodeList = MetodePembayaran::where('fid_group', $memberToko->fid_group)->where('deleted', 0)->orWhere('fid_group', 0)->orderBy('id', 'DESC')->get();
    //         $multiGroupList = GroupMember::where('fid_user', $admin)->get();
    //         $role = Auth()->user()->role_admin->nama_role;

    //         if ($role == "Finance" || count($multiGroupList) > 1) {
    //             $listGroupFinance = GroupMember::where('fid_user', $admin)->get(['fid_group']);
    //             $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();

    //             $sales = Penjualan::whereIn('fid_group', $listGroupFinance)->where('approval', '1')->where('batal', '0');
    //             $aprovSO = Penjualan::whereIn('fid_group', $listGroupFinance)->where('approval', '0')->where('batal', '1');
    //             $SOCencel = Penjualan::whereIn('fid_group', $listGroupFinance)->where('batal', '1')->where('approval', '1');
    //             $RevisiSO = PengajuanKoreksiPenjualan::whereIn('fid_group', $listGroupFinance);

    //             if ($request->has('periode') || $request->has('periode_appSo') || $request->has('periode_so_cencle') || $request->has('periode_so_revisi')) {
    //                 if ($request->has('periode')) $periode = $request->periode;
    //                 if ($request->has('periode_appSo')) $periode = $request->periode_appSo;
    //                 if ($request->has('periode_so_cencle')) $periode = $request->periode_so_cencle;
    //                 if ($request->has('periode_so_revisi')) $periode = $request->periode_so_revisi;

    //                 $periode = explode(" / ", $periode);
    //                 $startDate = $periode[0];
    //                 $endDate = $periode[1];
    //             } else {
    //                 $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
    //                 $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();
    //                 $request->periode || $request->periode_appSo ||  $request->periode_so_cencle || $request->periode_so_revisi = $startDate . " / " . $endDate;
    //             }

    //             $sales = $sales->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //             $aprovSO = $aprovSO->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //             $SOCencel = $SOCencel->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //             $RevisiSO = $RevisiSO->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);

    //             if ($request->has('jenis_pembayaran')) {
    //                 if ($request->jenis_pembayaran == 1) {
    //                     $sales = $sales->where('status', 'Belum dibayar');
    //                 }
    //                 if ($request->jenis_pembayaran == 2) {
    //                     $sales = $sales->where('status', 'Kurang bayar');
    //                 }
    //                 if ($request->jenis_pembayaran == 3) {
    //                     $sales = $sales->where('status', 'Lunas ( Menunggu Verifikasi )');
    //                 }
    //                 if ($request->jenis_pembayaran == 4) {
    //                     $sales = $sales->where('status', 'Lunas');
    //                 }

    //                 $aprovSO = $aprovSO->where('status', 'Belum dibayar');
    //                 $SOCencel = $SOCencel->where('status', 'Belum dibayar');
    //             }

    //             if ($request->has('group_toko')) {
    //                 if ($request->group_toko !== '0') {
    //                     $sales = $sales->where('fid_group', $request->group_toko);
    //                     $aprovSO = $aprovSO->where('fid_group', $request->group_toko);
    //                     $SOCencel = $SOCencel->where('fid_group', $request->group_toko);

    //                     if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                         $inCriteria = [];
    //                         $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         $custList_app_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                         $custList_cencle = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                         // sales
    //                         if (count($custList) > 0) {

    //                             $salesBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                             foreach ($salesBasedOnCustomer as $cus) {
    //                                 array_push($inCriteria, $cus->id);
    //                             }
    //                         }

    //                         // Approve
    //                         if (count($custList_app_so) > 0) {

    //                             $AppvSoBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                             foreach ($AppvSoBasedOnCustomer as $cus) {
    //                                 array_push($inCriteria, $cus->id);
    //                             }
    //                         }

    //                         // Cencle
    //                         if (count($custList_cencle) > 0) {

    //                             $CancleSoBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencle)->get();
    //                             foreach ($CancleSoBasedOnCustomer as $cus) {
    //                                 array_push($inCriteria, $cus->id);
    //                             }
    //                         }

    //                         // Sales
    //                         $salesBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         foreach ($salesBasedOnKeterangan as $ket) {
    //                             array_push($inCriteria, $ket->id);
    //                         }

    //                         $salesBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         foreach ($salesBasedOnNoFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                         $salesBasedOnJenis = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         foreach ($salesBasedOnJenis as $jns) {
    //                             array_push($inCriteria, $jns->id);
    //                         }


    //                         $productList = [];
    //                         $masterProduct = Product::where('nama_barang', 'LIKE', '%' . $request->term . '%')->get(['id']);
    //                         $masterAlias = Barang_Alias::where('alias', 'LIKE', '%' . $request->term . '%')->where('fid_group', $request->group_toko)->get(['fid_barang']);
    //                         foreach ($masterProduct as $mp) {
    //                             array_push($productList, $mp->id);
    //                         }
    //                         foreach ($masterAlias as $ma) {
    //                             array_push($productList, $ma->fid_barang);
    //                         }


    //                         $productList = array_unique($productList);

    //                         $salesBasedOnProduct = DB::table('penjualan_detail')
    //                             ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
    //                             ->where('penjualan.fid_group', $request->group_toko)
    //                             ->whereIn('penjualan_detail.fid_barang', $productList)
    //                             ->select('penjualan.id', 'penjualan_detail.fid_barang', 'penjualan_detail.fid_penjualan')
    //                             ->get(['penjualan.id']);

    //                         foreach ($salesBasedOnProduct as $sp) {
    //                             array_push($inCriteria, $sp->fid_penjualan);
    //                         }

    //                         // approve

    //                         $AppvSoBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                         foreach ($AppvSoBasedOnKeterangan as $ket) {
    //                             array_push($inCriteria, $ket->id);
    //                         }

    //                         $AppvSoBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                         foreach ($AppvSoBasedOnNoFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                         // Cencle
    //                         $CencleSoBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                         foreach ($CencleSoBasedOnKeterangan as $ket) {
    //                             array_push($inCriteria, $ket->id);
    //                         }

    //                         $CencleSoBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                         foreach ($CencleSoBasedOnNoFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                          //revisi
    //                         $revisiOnNOFak = PengajuanKoreksiPenjualan::whereNot('fid_group', 2)->where('no_faktur', 'LIKE', "%" . $request->term_revisi . "%")->get(['id']);
    //                         foreach ($revisiOnNOFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }


    //                         $inCriteria = array_unique($inCriteria);
    //                         $sales = $sales->whereIn('id', $inCriteria);
    //                         $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                         $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                         $RevisiSO = $RevisiSO->whereIn('id', $inCriteria);
    //                     }
    //                 } else {
    //                     if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                         $inCriteria = [];
    //                         $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         $custList_app_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                         $custList_cencle = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                         // sales
    //                         if (count($custList) > 0) {
    //                             $salesBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                             foreach ($salesBasedOnCustomer as $cus) {
    //                                 array_push($inCriteria, $cus->id);
    //                             }
    //                         }
    //                         // Approve
    //                         if (count($custList_app_so) > 0) {
    //                             $AppvSoBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                             foreach ($AppvSoBasedOnCustomer as $cus) {
    //                                 array_push($inCriteria, $cus->id);
    //                             }
    //                         }

    //                         // Cencle

    //                         if (count($custList_cencle) > 0) {
    //                             $CencleSoBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencle)->get();
    //                             foreach ($CencleSoBasedOnCustomer as $cus) {
    //                                 array_push($inCriteria, $cus->id);
    //                             }
    //                         }

    //                         // sales

    //                         $salesBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         foreach ($salesBasedOnKeterangan as $ket) {
    //                             array_push($inCriteria, $ket->id);
    //                         }

    //                         $salesBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                         foreach ($salesBasedOnNoFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                         $salesBasedOnJenis = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                         foreach ($salesBasedOnJenis as $jns) {
    //                             array_push($inCriteria, $jns->id);
    //                         }

    //                         $productList = [];
    //                         $masterProduct = Product::where('nama_barang', 'LIKE', '%' . $request->term . '%')->get(['id']);
    //                         $masterAlias = Barang_Alias::where('alias', 'LIKE', '%' . $request->term . '%')->whereIn('fid_group', $listGroupFinance)->get(['fid_barang']);
    //                         foreach ($masterProduct as $mp) {
    //                             array_push($productList, $mp->id);
    //                         }
    //                         foreach ($masterAlias as $ma) {
    //                             array_push($productList, $ma->fid_barang);
    //                         }


    //                         $productList = array_unique($productList);

    //                         $salesBasedOnProduct = DB::table('penjualan_detail')
    //                             ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
    //                             ->whereIn('penjualan.fid_group', $listGroupFinance)
    //                             ->whereIn('penjualan_detail.fid_barang', $productList)
    //                             ->select('penjualan.id', 'penjualan_detail.fid_barang', 'penjualan_detail.fid_penjualan')
    //                             ->get(['penjualan.id']);

    //                         foreach ($salesBasedOnProduct as $sp) {
    //                             array_push($inCriteria, $sp->fid_penjualan);
    //                         }

    //                         // Approve

    //                         $AppvSoBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                         foreach ($AppvSoBasedOnKeterangan as $ket) {
    //                             array_push($inCriteria, $ket->id);
    //                         }
    //                         $AppvSoBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                         foreach ($AppvSoBasedOnNoFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                         // cencle
    //                         $CencleSoBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                         foreach ($CencleSoBasedOnKeterangan as $ket) {
    //                             array_push($inCriteria, $ket->id);
    //                         }
    //                         $CencleSoBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                         foreach ($CencleSoBasedOnNoFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                         //revisi
    //                         $revisiOnNOFak = PengajuanKoreksiPenjualan::whereNot('fid_group', 2)->where('no_faktur', 'LIKE', "%" . $request->term_revisi . "%")->get(['id']);
    //                         foreach ($revisiOnNOFak as $fak) {
    //                             array_push($inCriteria, $fak->id);
    //                         }

    //                         $inCriteria = array_unique($inCriteria);
    //                         $sales = $sales->whereIn('id', $inCriteria);
    //                         $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                         $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                         $RevisiSO = $RevisiSO->whereIn('id', $inCriteria);
    //                     }
    //                 }
    //             } else {
    //                 if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                     $inCriteria = [];
    //                     $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                     $custList_app_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                     $custList_cencle = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     // sales
    //                     if (count($custList) > 0) {
    //                         $salesBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                         foreach ($salesBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }
    //                     // approve
    //                     if (count($custList_app_so) > 0) {
    //                         $AppvSoBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                         foreach ($AppvSoBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }

    //                     // Cencle
    //                     if (count($custList_cencle) > 0) {

    //                         $CencleSoBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencle)->get();
    //                         foreach ($CencleSoBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }

    //                     // sales

    //                     $salesBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $salesBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                     $salesBasedOnJenis = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnJenis as $jns) {
    //                         array_push($inCriteria, $jns->id);
    //                     }

    //                     // Approve
    //                     $AppvSoBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                     foreach ($AppvSoBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $AppvSoBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                     foreach ($AppvSoBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                     // Cencle
    //                     $CencleSoBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     foreach ($CencleSoBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $CencleSoBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     foreach ($CencleSoBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                     // revisi

    //                     $revisiOnNOFak = PengajuanKoreksiPenjualan::whereNot('fid_group', 2)->where('no_faktur', 'LIKE', "%" . $request->term_revisi . "%")->get(['id']);
    //                     foreach ($revisiOnNOFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }


    //                     $inCriteria = array_unique($inCriteria);
    //                     $sales = $sales->whereIn('id', $inCriteria);
    //                     $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                     $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                     $RevisiSO = $RevisiSO->whereIn('id', $inCriteria);
    //                 }
    //             }

    //             if ($request->has('sTanggal')) {
    //                 if ($request->sTanggal == "ASC") {
    //                     $sales = $sales->orderBy('tanggal', 'ASC');
    //                 } else if ($request->sTanggal == "DESC") {
    //                     $sales = $sales->orderBy('tanggal', 'DESC');
    //                 }
    //             }

    //             if ($request->has('sNominal')) {
    //                 if ($request->sNominal == "ASC") {
    //                     $sales = $sales->orderBy('grand_total', 'ASC');
    //                 } else if ($request->sNominal == "DESC") {
    //                     $sales = $sales->orderBy('grand_total', 'DESC');
    //                 }
    //             }

    //             if (!$request->has('sInv') && !$request->has('sTanggal') && !$request->has('sNominal')) {
    //                 $sales = $sales->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
    //             }

    //             if ($request->sTanggal == "none" && $request->sNominal == "none" && $request->sInv == "none") {
    //                 $sales = $sales->orderBy('tanggal', 'DESC')->orderBy('id', 'DESC');
    //             }

    //             $aprovSO = $aprovSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //             $SOCencel = $SOCencel->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //             $RevisiSO = $RevisiSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //             $totalQuery = $sales->sum('grand_total');
    //             $sales = $sales->paginate(100)->withQueryString();

    //             return view('dashboard.salse.index-sales', compact('sales', 'aprovSO', 'SOCencel', 'metodeList', 'listGroup', 'totalQuery','RevisiSO'));
    //         } else {
    //             $sales = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0');
    //             $aprovSO = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '1');
    //             $SOCencel = Penjualan::where('fid_group', $memberToko->fid_group)->where('batal', '1')->where('approval', '1');
    //             $RevisiSO = PengajuanKoreksiPenjualan::where('fid_group', $memberToko->fid_group);

    //             if ($request->has('periode') || $request->has('periode_appSo') || $request->has('periode_so_cencle') || $request->has('periode_so_revisi') ) {
    //                 if ($request->has('periode')) $periode = $request->periode;
    //                 if ($request->has('periode_appSo')) $periode = $request->periode_appSo;
    //                 if ($request->has('periode_so_cencle')) $periode = $request->periode_so_cencle;
    //                 if ($request->has('periode_so_cencle')) $periode = $request->periode_so_revisi;
    //                 $periode = explode(" / ", $periode);
    //                 $startDate = $periode[0];
    //                 $endDate = $periode[1];
    //             } else {
    //                 $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
    //                 $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();
    //                 $request->periode = $startDate . " / " . $endDate;
    //                 $request->periode_appSo = $startDate . " / " . $endDate;
    //                 $request->periode_so_cencle = $startDate . " / " . $endDate;
    //                 $request->periode_so_revisi = $startDate . " / " . $endDate;
    //             }

    //             if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                 $inCriteria = [];

    //                 $custList = Customer::where('fid_group', $memberToko->fid_group)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                 $addressList = Customer::where('fid_group', $memberToko->fid_group)->where('alamat', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                 // approve SO
    //                 $custList_app_so = Customer::where('fid_group', $memberToko->fid_group)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                 $AppvAddressList = Customer::where('fid_group', $memberToko->fid_group)->where('alamat', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                 // cencel SO
    //                 $custList_cencel_so = Customer::where('fid_group', $memberToko->fid_group)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                 $CencelAddressList = Customer::where('fid_group', $memberToko->fid_group)->where('alamat', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                 // sales
    //                 if (count($custList) > 0) {
    //                     $salesBasedOnCustomer = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                     foreach ($salesBasedOnCustomer as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }

    //                 if (count($addressList) > 0) {
    //                     $salesBasedOnAlamat = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $addressList)->get();
    //                     foreach ($salesBasedOnAlamat as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }

    //                 // approve
    //                 if (count($custList_app_so) > 0) {
    //                     $AppvBasedOnCustomer = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                     foreach ($AppvBasedOnCustomer as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }

    //                 if (count($AppvAddressList) > 0) {
    //                     $AppvBasedOnAlamat = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $AppvAddressList)->get();
    //                     foreach ($salesBasedOnAlamat as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }

    //                 // Cencel
    //                 if (count($custList_cencel_so) > 0) {
    //                     $CencleBasedOnCustomer = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencel_so)->get();
    //                     foreach ($CencleBasedOnCustomer as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }


    //                 if (count($CencelAddressList) > 0) {
    //                     $cencleBasedOnAlamat = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $CencelAddressList)->get();
    //                     foreach ($cencleBasedOnAlamat as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }


    //                 // sales
    //                 $salesBasedOnKeterangan = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                 foreach ($salesBasedOnKeterangan as $ket) {
    //                     array_push($inCriteria, $ket->id);
    //                 }

    //                 $salesBasedOnNoFak = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                 foreach ($salesBasedOnNoFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }

    //                 $salesBasedOnJenis = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                 foreach ($salesBasedOnJenis as $jns) {
    //                     array_push($inCriteria, $jns->id);
    //                 }

    //                 $productList = [];
    //                 $masterProduct = Product::where('nama_barang', 'LIKE', '%' . $request->term . '%')->get(['id']);
    //                 $masterAlias = Barang_Alias::where('alias', 'LIKE', '%' . $request->term . '%')->where('fid_group', $memberToko->fid_group)->get(['fid_barang']);
    //                 foreach ($masterProduct as $mp) {
    //                     array_push($productList, $mp->id);
    //                 }
    //                 foreach ($masterAlias as $ma) {
    //                     array_push($productList, $ma->fid_barang);
    //                 }

    //                 if ($memberToko->fid_group == 2) {

    //                     //dd($productList, $salesBasedOnProduct);

    //                 }

    //                 $productList = array_unique($productList);

    //                 $salesBasedOnProduct = DB::table('penjualan_detail')
    //                     ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
    //                     ->where('penjualan.fid_group', $memberToko->fid_group)
    //                     ->whereIn('penjualan_detail.fid_barang', $productList)
    //                     ->select('penjualan.id', 'penjualan_detail.fid_barang', 'penjualan_detail.fid_penjualan')
    //                     ->get(['penjualan.id']);

    //                 foreach ($salesBasedOnProduct as $sp) {
    //                     array_push($inCriteria, $sp->fid_penjualan);
    //                 }

    //                 // approve
    //                 $AppvBasedOnKeterangan = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                 foreach ($AppvBasedOnKeterangan as $ket) {
    //                     array_push($inCriteria, $ket->id);
    //                 }

    //                 $AppvBasedOnNoFak = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                 foreach ($AppvBasedOnNoFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }


    //                 // cencle
    //                 $CencleBasedOnKeterangan = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                 foreach ($CencleBasedOnKeterangan as $ket) {
    //                     array_push($inCriteria, $ket->id);
    //                 }

    //                 $CencleBasedOnNoFak = Penjualan::where('fid_group', $memberToko->fid_group)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                 foreach ($CencleBasedOnNoFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }

    //                 // revisi

    //                 $revisiOnNOFak = PengajuanKoreksiPenjualan::where('fid_group', $memberToko->fid_group)->where('no_faktur', 'LIKE', "%" . $request->term_revisi . "%")->get(['id']);
    //                 foreach ($revisiOnNOFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }

    //                 $inCriteria = array_unique($inCriteria);
    //                 $sales = $sales->whereIn('id', $inCriteria);
    //                 $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                 $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                 $RevisiSO = $RevisiSO->whereIn('id', $inCriteria);
    //             }


    //             if ($memberToko->fid_group == 2) {
    //                 //dd($startDate, $endDate);

    //             }

    //             $sales = $sales->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //             $aprovSO = $aprovSO->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //             $SOCencel = $SOCencel->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //             $RevisiSO = $RevisiSO->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);

    //             if ($request->has('jenis_pembayaran')) {
    //                 if ($request->jenis_pembayaran == 1) {
    //                     $sales = $sales->where('status', 'Belum dibayar');
    //                 }
    //                 if ($request->jenis_pembayaran == 2) {
    //                     $sales = $sales->where('status', 'Kurang bayar');
    //                 }
    //                 if ($request->jenis_pembayaran == 3) {
    //                     $sales = $sales->where('status', 'Lunas ( Menunggu Verifikasi )');
    //                 }
    //                 if ($request->jenis_pembayaran == 4) {
    //                     $sales = $sales->where('status', 'Lunas');
    //                 }
    //             }

    //             if ($request->has('sInv')) {
    //                 if ($request->sInv == "ASC") {
    //                     $sales = $sales->orderBy('no_faktur', 'ASC');
    //                 } else if ($request->sInv == "DESC") {
    //                     $sales = $sales->orderBy('no_faktur', 'DESC');
    //                 }
    //             }
    //             if ($request->has('sTanggal')) {
    //                 if ($request->sTanggal == "ASC") {
    //                     $sales = $sales->orderBy('tanggal', 'ASC');
    //                 } else if ($request->sTanggal == "DESC") {
    //                     $sales = $sales->orderBy('tanggal', 'DESC');
    //                 }
    //             }
    //             if ($request->has('sNominal')) {
    //                 if ($request->sNominal == "ASC") {
    //                     $sales = $sales->orderBy('grand_total', 'ASC');
    //                 } else if ($request->sNominal == "DESC") {
    //                     $sales = $sales->orderBy('grand_total', 'DESC');
    //                 }
    //             }

    //             if (!$request->has('sInv') && !$request->has('sTanggal') && !$request->has('sNominal')) {
    //                 $sales = $sales->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
    //             }

    //             if ($request->sTanggal == "none" && $request->sNominal == "none" && $request->sInv == "none") {
    //                 $sales = $sales->orderBy('tanggal', 'DESC')->orderBy('id', 'DESC');
    //             }


    //             $aprovSO = $aprovSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //             $SOCencel = $SOCencel->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //             $RevisiSO = $RevisiSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

    //             $totalQuery = $sales->sum('grand_total');

    //             $sales = $sales->paginate(100)->withQueryString();

    //             return view('dashboard.salse.index-sales', compact('sales', 'aprovSO', 'SOCencel', 'metodeList', 'totalQuery', 'RevisiSO'));
    //         }
    //     } else {
    //         $metodeList = MetodePembayaran::where('deleted', 0)->orderBy('id', 'DESC')->get();
    //         $sales = Penjualan::where('approval', '1')->where('batal', '0');
    //         $aprovSO = Penjualan::where('approval', '0')->where('batal', '1');
    //         $SOCencel = Penjualan::where('batal', '1')->where('approval', '1');



    //         $listGroup = GroupToko::all();


    //         if ($request->has('periode') || $request->has('periode_appSo') || $request->has('periode_so_cencle')) {

    //             if ($request->has('periode')) $periode = $request->periode;
    //             if ($request->has('periode_appSo')) $periode = $request->periode_appSo;
    //             if ($request->has('periode_so_cencle')) $periode = $request->periode_so_cencle;
    //             if ($request->has('periode_so_revisi')) $periode = $request->periode_so_revisi;

    //             $periode = explode(" / ", $periode);
    //             $startDate = $periode[0];
    //             $endDate = $periode[1];
    //         } else {
    //             $startDate = \Carbon\Carbon::now()->startOfYear()->toDateString();
    //             $endDate = \Carbon\Carbon::now()->endOfYear()->toDateString();
    //             $request->periode || $request->periode_appSo ||  $request->periode_so_cencle || $request->periode_so_revisi = $startDate . " / " . $endDate;

    //         }

    //         $sales = $sales->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //         $aprovSO = $aprovSO->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //         $SOCencel = $SOCencel->where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);
    //         $RevisiSO = PengajuanKoreksiPenjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate);

    //         if ($request->has('jenis_pembayaran')) {
    //             if ($request->jenis_pembayaran == 1) {
    //                 $sales = $sales->where('status', 'Belum dibayar');
    //             }
    //             if ($request->jenis_pembayaran == 2) {
    //                 $sales = $sales->where('status', 'Kurang bayar');
    //             }
    //             if ($request->jenis_pembayaran == 3) {
    //                 $sales = $sales->where('status', 'Lunas ( Menunggu Verifikasi )');
    //             }
    //             if ($request->jenis_pembayaran == 4) {
    //                 $sales = $sales->where('status', 'Lunas');
    //             }

    //             $aprovSO = $aprovSO->where('status', 'Belum dibayar');
    //             $SOCencel = $SOCencel->where('status', 'Belum dibayar');
    //         }

    //         if ($request->has('group_toko')) {
    //             if ($request->group_toko !== '0') {

    //                 $sales = $sales->where('fid_group', $request->group_toko);
    //                 $aprovSO = $aprovSO->where('fid_group', $request->group_toko);
    //                 $SOCencel = $SOCencel->where('fid_group', $request->group_toko);

    //                 // dd($aprovSO->get());

    //                 if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                     $inCriteria = [];

    //                     $custList = Customer::where('fid_group', $request->group_toko)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                     $custList_app_so = Customer::where('fid_group', $request->group_toko)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                     $custList_cencle_so = Customer::where('fid_group', $request->group_toko)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     // sales
    //                     if (count($custList) > 0) {
    //                         $salesBasedOnCustomer = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                         foreach ($salesBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }

    //                     // Approve
    //                     if (count($custList_app_so) > 0) {
    //                         $AppvBasedOnCustomer = Penjualan::where('fid_group', $request->group_toko)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                         foreach ($AppvBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }

    //                     // Cancel
    //                     if (count($custList_cencle_so) > 0) {
    //                         $CancleBasedOnCustomer = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencle_so)->get();
    //                         foreach ($CancleBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }


    //                     // sales
    //                     $salesBasedOnKeterangan = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $salesBasedOnNoFak = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                     $salesBasedOnJenis = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnJenis as $jns) {
    //                         array_push($inCriteria, $jns->id);
    //                     }

    //                     $productList = [];
    //                     $masterProduct = Product::where('nama_barang', 'LIKE', '%' . $request->term . '%')->get(['id']);
    //                     $masterAlias = Barang_Alias::where('alias', 'LIKE', '%' . $request->term . '%')->where('fid_group', $request->group_toko)->get(['fid_barang']);
    //                     foreach ($masterProduct as $mp) {
    //                         array_push($productList, $mp->id);
    //                     }
    //                     foreach ($masterAlias as $ma) {
    //                         array_push($productList, $ma->fid_barang);
    //                     }


    //                     $productList = array_unique($productList);

    //                     $salesBasedOnProduct = DB::table('penjualan_detail')
    //                         ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
    //                         ->where('penjualan.fid_group', $request->group_toko)
    //                         ->whereIn('penjualan_detail.fid_barang', $productList)
    //                         ->select('penjualan.id', 'penjualan_detail.fid_barang', 'penjualan_detail.fid_penjualan')
    //                         ->get(['penjualan.id']);

    //                     foreach ($salesBasedOnProduct as $sp) {
    //                         array_push($inCriteria, $sp->fid_penjualan);
    //                     }

    //                     // approve
    //                     $AppvBasedOnKeterangan = Penjualan::where('fid_group', $request->group_toko)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                     foreach ($AppvBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $AppvBasedOnNoFak = Penjualan::where('fid_group', $request->group_toko)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                     foreach ($AppvBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }


    //                     // cencle

    //                     $CencleBasedOnKeterangan = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     foreach ($CencleBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $CencleBasedOnNoFak = Penjualan::where('fid_group', $request->group_toko)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     foreach ($CencleBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                     //revisi
    //                     $revisiOnNOFak = PengajuanKoreksiPenjualan::where('fid_group', $request->group_toko)->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                     foreach ($revisiOnNOFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }


    //                     $inCriteria = array_unique($inCriteria);

    //                     $sales = $sales->whereIn('id', $inCriteria);
    //                     $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                     $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                     $RevisiSO = $RevisiSO->whereIn('id',$inCriteria);
    //                 }
    //             } else {
    //                 $sales = $sales->whereNot('fid_group', 2);
    //                 $aprovSO = $aprovSO->whereNot('fid_group', 2);
    //                 $SOCencel = $SOCencel->whereNot('fid_group', 2);
    //                 $RevisiSO = $RevisiSO->whereNot('fid_group', 2);

    //                 if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                     $inCriteria = [];
    //                     $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                     $custList_app_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                     $custList_cencle_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);
    //                     // sales
    //                     if (count($custList) > 0) {
    //                         $salesBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                         foreach ($salesBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }
    //                     // Approve
    //                     if (count($custList_app_so) > 0) {
    //                         $AppvBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                         foreach ($AppvBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }
    //                     // cencle
    //                     if (count($custList_cencle_so) > 0) {
    //                         $CencleBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencle_so)->get();
    //                         foreach ($CencleBasedOnCustomer as $cus) {
    //                             array_push($inCriteria, $cus->id);
    //                         }
    //                     }

    //                     // sales
    //                     $salesBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $salesBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                     $salesBasedOnJenis = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                     foreach ($salesBasedOnJenis as $jns) {
    //                         array_push($inCriteria, $jns->id);
    //                     }

    //                     $productList = [];
    //                     $masterProduct = Product::where('nama_barang', 'LIKE', '%' . $request->term . '%')->get(['id']);
    //                     $masterAlias = Barang_Alias::where('alias', 'LIKE', '%' . $request->term . '%')->get(['fid_barang']);
    //                     foreach ($masterProduct as $mp) {
    //                         array_push($productList, $mp->id);
    //                     }
    //                     foreach ($masterAlias as $ma) {
    //                         array_push($productList, $ma->fid_barang);
    //                     }


    //                     $productList = array_unique($productList);

    //                     $salesBasedOnProduct = DB::table('penjualan_detail')
    //                         ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
    //                         ->whereNot('penjualan.fid_group', 2)
    //                         ->whereIn('penjualan_detail.fid_barang', $productList)
    //                         ->select('penjualan.id', 'penjualan_detail.fid_barang', 'penjualan_detail.fid_penjualan')
    //                         ->get(['penjualan.id']);

    //                     foreach ($salesBasedOnProduct as $sp) {
    //                         array_push($inCriteria, $sp->fid_penjualan);
    //                     }

    //                     // approve
    //                     $AppvBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                     foreach ($AppvBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $AppvBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                     foreach ($AppvBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }


    //                     // cencle
    //                     $CencleBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     foreach ($CencleBasedOnKeterangan as $ket) {
    //                         array_push($inCriteria, $ket->id);
    //                     }

    //                     $CencleBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                     foreach ($CencleBasedOnNoFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }

    //                       //revisi
    //                     $revisiOnNOFak = PengajuanKoreksiPenjualan::where('fid_group', 2)->where('no_faktur', 'LIKE', "%" . $request->term_revisi . "%")->get(['id']);
    //                     foreach ($revisiOnNOFak as $fak) {
    //                         array_push($inCriteria, $fak->id);
    //                     }


    //                     $inCriteria = array_unique($inCriteria);

    //                     $sales = $sales->whereIn('id', $inCriteria);
    //                     $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                     $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                     $RevisiSO = $RevisiSO->whereIn('id', $inCriteria);
    //                 }
    //             }
    //         } else {
    //             if ($request->has('term') || $request->has('term_app_So') || $request->has('term_cencle') || $request->has('term_revisi')) {
    //                 $inCriteria = [];
    //                 $custList = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term . "%")->get(['id']);
    //                 $custList_app_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);
    //                 $custList_cencle_so = Customer::whereNot('fid_group', 2)->where('nama_customer', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                 if (count($custList) > 0) {
    //                     $salesBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->whereIn('fid_customer', $custList)->get();
    //                     foreach ($salesBasedOnCustomer as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }
    //                 // Approve
    //                 if (count($custList_app_so) > 0) {
    //                     $AppvBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->whereIn('fid_customer', $custList_app_so)->get();
    //                     foreach ($AppvBasedOnCustomer as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }
    //                 // cencle
    //                 if (count($custList_cencle_so) > 0) {
    //                     $CencleBasedOnCustomer = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->whereIn('fid_customer', $custList_cencle_so)->get();
    //                     foreach ($CencleBasedOnCustomer as $cus) {
    //                         array_push($inCriteria, $cus->id);
    //                     }
    //                 }

    //                 $salesBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('keterangan', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                 foreach ($salesBasedOnKeterangan as $ket) {
    //                     array_push($inCriteria, $ket->id);
    //                 }

    //                 $salesBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('no_faktur', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                 foreach ($salesBasedOnNoFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }

    //                 $salesBasedOnJenis = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '0')->where('jenis_transaksi', 'LIKE', "%" . $request->term . "%")->get(['id']);

    //                 foreach ($salesBasedOnJenis as $jns) {
    //                     array_push($inCriteria, $jns->id);
    //                 }

    //                 $productList = [];
    //                 $masterProduct = Product::where('nama_barang', 'LIKE', '%' . $request->term . '%')->get(['id']);
    //                 $masterAlias = Barang_Alias::where('alias', 'LIKE', '%' . $request->term . '%')->get(['fid_barang']);
    //                 foreach ($masterProduct as $mp) {
    //                     array_push($productList, $mp->id);
    //                 }
    //                 foreach ($masterAlias as $ma) {
    //                     array_push($productList, $ma->fid_barang);
    //                 }


    //                 $productList = array_unique($productList);

    //                 $salesBasedOnProduct = DB::table('penjualan_detail')
    //                     ->join('penjualan', 'penjualan_detail.fid_penjualan', '=', 'penjualan.id')
    //                     ->whereNot('penjualan.fid_group', 2)
    //                     ->whereIn('penjualan_detail.fid_barang', $productList)
    //                     ->select('penjualan.id', 'penjualan_detail.fid_barang', 'penjualan_detail.fid_penjualan')
    //                     ->get(['penjualan.id']);

    //                 foreach ($salesBasedOnProduct as $sp) {
    //                     array_push($inCriteria, $sp->fid_penjualan);
    //                 }

    //                 // approve
    //                 $AppvBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                 foreach ($AppvBasedOnKeterangan as $ket) {
    //                     array_push($inCriteria, $ket->id);
    //                 }

    //                 $AppvBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '0')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_app_So . "%")->get(['id']);

    //                 foreach ($AppvBasedOnNoFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }


    //                 // cencle
    //                 $CencleBasedOnKeterangan = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('keterangan', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                 foreach ($CencleBasedOnKeterangan as $ket) {
    //                     array_push($inCriteria, $ket->id);
    //                 }

    //                 $CencleBasedOnNoFak = Penjualan::whereNot('fid_group', 2)->where('approval', '1')->where('batal', '1')->where('no_faktur', 'LIKE', "%" . $request->term_cencle . "%")->get(['id']);

    //                 foreach ($CencleBasedOnNoFak as $fak) {
    //                     array_push($inCriteria, $fak->id);
    //                 }


    //                 //revisi
    //                   $revisiOnNOFak = PengajuanKoreksiPenjualan::where('fid_group', 2)->where('no_faktur', 'LIKE', "%" . $request->term_revisi . "%")->get(['id']);
    //                   foreach ($revisiOnNOFak as $fak) {
    //                       array_push($inCriteria, $fak->id);
    //                   }


    //                 $inCriteria = array_unique($inCriteria);

    //                 $sales = $sales->whereIn('id', $inCriteria);
    //                 $aprovSO = $aprovSO->whereIn('id', $inCriteria);
    //                 $SOCencel = $SOCencel->whereIn('id', $inCriteria);
    //                 $RevisiSO = $RevisiSO->whereIn('id', $inCriteria);

    //             }
    //         }


    //         if ($request->has('sInv')) {
    //             if ($request->sInv == "ASC") {
    //                 $sales = $sales->orderBy('no_faktur', 'ASC');
    //             } else if ($request->sInv == "DESC") {
    //                 $sales = $sales->orderBy('no_faktur', 'DESC');
    //             }
    //         }
    //         if ($request->has('sTanggal')) {
    //             if ($request->sTanggal == "ASC") {
    //                 $sales = $sales->orderBy('tanggal', 'ASC');
    //             } else if ($request->sTanggal == "DESC") {
    //                 $sales = $sales->orderBy('tanggal', 'DESC');
    //             }
    //         }
    //         if ($request->has('sNominal')) {
    //             if ($request->sNominal == "ASC") {
    //                 $sales = $sales->orderBy('grand_total', 'ASC');
    //             } else if ($request->sNominal == "DESC") {
    //                 $sales = $sales->orderBy('grand_total', 'DESC');
    //             }
    //         }

    //         if (!$request->has('sInv') && !$request->has('sTanggal') && !$request->has('sNominal')) {
    //             $sales = $sales->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
    //         }

    //         if ($request->sTanggal == "none" && $request->sNominal == "none" && $request->sInv == "none") {
    //             $sales = $sales->orderBy('tanggal', 'DESC')->orderBy('id', 'DESC');
    //         }
    //         $aprovSO = $aprovSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //         $SOCencel = $SOCencel->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    //         $RevisiSO = $RevisiSO->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

    //         $totalQuery = $sales->sum('grand_total');
    //         $sales = $sales->paginate(100)->withQueryString();
    //         // dd($aprovSO);

    //         return view('dashboard.salse.index-sales', compact('sales', 'aprovSO', 'SOCencel', 'metodeList', 'listGroup', 'totalQuery', 'RevisiSO'));
    //     }
    // }
}
