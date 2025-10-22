<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\salesController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\SuratJalanController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\MetodePembelianController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\FakturPajakController;
use App\Models\Customer;
use App\Models\Faktur_Pajak;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// auth
Route::get('/',[AuthController::class,'viewLogin'])->name('login');
Route::get('/login-admin', [AuthController::class,'viewLogin'])->name('view.loginadmin');
Route::post('/login-admin', [AuthController::class, 'postLogin'])->name('loginadmin');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/tarik-penjualan',[SalesController::class, 'ambilPenjualanJson'])->name('dev.tools.tarik-penjualan');
Route::get('/tarik-penjualan-batal',[SalesController::class, 'ambilPenjualanBatalJson'])->name('dev.tools.tarik-penjualan-batal');
Route::get('/tarik-penjualan-detail',[SalesController::class, 'ambilInfoPenjualanSo'])->name('dev.tools.tarik-penjualan-info');
Route::get('/recreate-list-customer',[SalesController::class, 'recreateCustomerDariPembelian'])->name('dev.tools.recreate.customer');
Route::get('/metode-pembayaran-sapta',[MetodePembayaranController::class, 'ambilMetodeBayarSapta']);
Route::get('/repair-total-penjualan',[salesController::class,'koreksiDataPenjualan'])->name('dev.tools.repair.sales');
Route::get('/tarik-master-barang',[ProductController::class, 'masterBarangJson'])->name('dev.tools.tarik-master-barang');
Route::post('/update-user',[AuthController::class, 'updateProfileUser'])->name('profile-update');


//Route::post('/inject-alias', [OfficeController::class, 'injectAlias']);


// Route::get('/surat-po', function(){
//     return view('dashboard.part-lain.suratPO');
// });
Route::group(['middleware' => ['logincek']], function(){

    Route::get('/Registrasi',[AuthController::class,'viewRegist'])->name('registrasi');
    Route::post('/daftar-admin', [AuthController::class, 'Regist'])->name('regist');
    Route::get('/Dashboard',[DashboardController::class,'Dashboard'])->name('dashboard');
    //Route::post('/logout',[AuthController::class,'Logout'])->name('logout');
    Route::post('/edit_data-admin',[AuthController::class,'updateAdmin'])->name('update-edit');
    Route::get('/Update-data-admin',[AuthController::class,'EditUser'])->name('admin-edit');
	Route::post('/delete_account', [AuthController::class, 'deleteUser'])->name('admin-delete');
	Route::post('/update-password', [AuthController::class, 'changePass'])->name('user.changePass');

    // purchasing
    Route::get('/pembelian',[PembelianController::class,'pembelian'])->name('purchase');
    Route::get('/create-data-purchase',[PembelianController::class,'create_purchase'])->name('crete-data-purchase');
    Route::post('/post-data-pembelian',[PembelianController::class ,'PostPemebelian'])->name('PostDataPembelian');
    Route::get('/get-data-pembayaran-pembelian',[PembelianController::class, 'getPembayaranPembelian'])->name('pembayaranPembelian');
    Route::post('/post-data-pembayaran-pembelian',[PembelianController::class, 'postpembayaranPembelian'])->name('postpembayaranPembelian');
    Route::get('/surat-po/{id}', [PembelianController::class,'suratPO'])->name('suratpo');
    Route::get('/Surat-Po-PT/{id}', [PembelianController::class,'suratPO_PT'])->name('suratpo-PT');
    Route::get('/load-data',[PembelianController::class,'getLoadData'])->name('loadData');
    Route::get('/data-detail-penjualan', [PembelianController::class,'getDetailPenjualan'])->name('getDetailPenjualan');
    Route::get('/Edit-data-Purchase/{id}', [PembelianController::class, 'EditPO'])->name('EditPO');
    Route::post('/Post-Edit-PO/{id}', [PembelianController::class, 'PostEdit'])->name('PostEditDataPO');
    Route::get('data-form',[PembelianController::class, 'getDetailPenjualanRefPO'])->name('form-data-PO');
    Route::post('Aproved-Edit-PO/{id}',[PembelianController::class,'approvedEditPO'])->name('approve-Po');
    Route::post('/request-cencel/{id}', [PembelianController::class,'requestCencelPO'])->name('cencel-PO');
	Route::get('/get-data-supplier', [PembelianController::class,'getAlamatSupplier'])->name('getSupplier');

    // sales
    Route::get('/sales',[salesController::class,'Sales'])->name('sales');
    // Route::get('/edit-sales/{id}',[salesController::class,'edit_sales'])->name('edit-sales');
    Route::get('/create-sales',[salesController::class,'create_Sales'])->name('create-sales');
    Route::get('/get-varian',[salesController::class,'getVariasi'])->name('get-variasi');
    Route::get('/get-product', [salesController::class,'getProduct'])->name('getProduct');
    Route::post('/post-data-create-sales',[salesController::class,'PostCreateData'])->name('postDataSales');
    Route::post('/post-pembayaran',[salesController::class,'postpembayaran'])->name('postPembayaran');
    Route::get('/get-data-pembayaran',[salesController::class,'getPembayaran'])->name('pembayaran');
    Route::post('/konfirmasi-pembayaran', [salesController::class, 'konfirmasiPembayaran'])->name('konfirmasi.pembayaran');
    Route::get('/invoice/{id}', [salesController::class, 'invoice'])->name('invoice');
    Route::get('/invoice-word/{id}',[OfficeController::class, 'createInvoiceWord'])->name('invoice.word');

    Route::get('/kwitansi/{id}', [salesController::class, 'Kwitansi'])->name('kwitansi');
    Route::get('/get-data-customer-sales', [salesController::class,'getAlamatCustomer'])->name('get.customer.sales');
    Route::get('data-toko', [salesController::class, 'getDataToko'])->name('getDataToko');
    Route::get('/data-sales', [salesController::class,'getDataSales'])->name('dataGetSales');
    Route::get('/data-master-barang',[ProductController::class,'getMasterBarang'])->name('masterBarang');
    Route::get('/edit-Sales-Order/{id}',[salesController::class,'EditSales'])->name('EditSo');
    Route::post('/update-data-so/{id}', [salesController::class,'PostEdit'])->name('updateSo');
    Route::post('/Approval-Edit-Sales-order/{id}',[salesController::class,'approvedEdit'])->name('approvalEdit');
    Route::post('/request-cencel-SO/{id}', [salesController::class,'requestCencelSO'])->name('cencel-SO');
    Route::post('/new-varian', [ProductController::class, 'varianNew'])->name('new-varian');
    Route::get('/show-pop-termin', [salesController::class, 'showFormTermin'])->name('sales.termin-popup');
    Route::post('/create-termin-sales',[salesController::class,'createTerminSales'])->name('sales.post-termin');
    Route::get('show-data-term', [salesController::class,'showDataTermin'])->name('sales.data-term');
    Route::get('revisi-penjualan', [salesController::class, 'RevisiSales'])->name('sales.revisi');
    Route::post('post-revisi-penjualan', [salesController::class, 'postRequestRevisiSales'])->name('post.revisi.penjualan');
    Route::get('/view/revisi',[salesController::class, 'ViewRequestRevisi'])->name('view.revisi.Pengajuankoreksi');
    Route::get('/Edit/revisi',[salesController::class, 'editRequestRevisi'])->name('Edit.revisi.Pengajuankoreksi');
    Route::post('/Approve/revisi',[salesController::class, 'ApprovKoreksi'])->name('approve.revisi.Pengajuankoreksi');
    Route::post('/Rejected/revisi',[salesController::class, 'RejectedRevisi'])->name('rejected.revisi.Pengajuankoreksi');
    Route::post('/update/revisi',[salesController::class, 'postEditRevisi'])->name('update.revisi.Pengajuankoreksi');

    
    
    
    // SO Tokped & Shopee
    Route::get('/get-so-tokped',[salesController::class, 'getDataTokped'])->name('get-so-tokped');
    Route::get('/edit-get-so-tokped/{id}',[salesController::class, 'konfirmDataTokped'])->name('konfirm-get-so-tokped');
    Route::post('/update-get-so-tokped/{id}',[salesController::class, 'updateDataTokped'])->name('update-get-so-tokped');
    Route::get('/create-konfirm-so-toked',[salesController::class,'createKonfirmSoTokped'])->name('create-konfirm-so-toked');
    Route::post('/post-konfirm-so-tokped',[salesController::class,'postKonfirmSoTokped'])->name('post-konffirm-so-toked');

    Route::get('/get-so-shopee/{id}', [salesController::class, 'getSoShopee'])->name('get-so-shopee');
    Route::post('/request-so-tokped/{id}', [salesController::class, 'postSoTokped'])->name('tokped-so');
    Route::post('/request-so-shopee/{id}', [salesController::class, 'postSoShopee'])->name('shopee-so');
    Route::get('/create-konfirm-so-shopee',[salesController::class,'createKonfirmSoShopee'])->name('create-konfirm-so-shopee');
    Route::post('/post-konfirm-so-shopee',[salesController::class,'postKonfirmSoShopee'])->name('post-konffirm-so-shopee');
    
    //refund
    Route::get('/refund', [RefundController::class,'Refund'])->name('refund');
    Route::get('/refund/create', [RefundController::class,'Refund_Create'])->name('refund-create');
    Route::post('refund/create', [RefundController::class,'Refund_Create_Data'])->name('refund-create-data');
    Route::get('/edit-refund/{id}',[RefundController::class,'EditRefund'])->name('EditRefund');
    Route::get('refund/get-penjualan', [RefundController::class,'getDataPenjualan'])->name('getPenjualan');
    Route::get('refund/get-penjualan-pembayaran', [RefundController::class,'getDataPenjualanPembayaran'])->name('getPenjualanPembayaran');
    Route::get('/refund/{id}', [RefundController::class, 'Refund_Results'])->name('refund-results');
    Route::post('/request-cancel-refund/{id}', [RefundController::class,'requestCancelRefund'])->name('cancel-refund');
    Route::post('/update-status-refund',[RefundController::class, 'postStatusRefund'])->name('post-status-refund');
    Route::post('/approve-refund',[RefundController::class, 'approveRefund'])->name('approve.refund');
    Route::post('/reject-refund',[RefundController::class, 'rejectRefund'])->name('reject.refund');
    Route::get('/download-Refund/{id}', [RefundController::class, 'createRefundWord'])->name('refund.download');


    //surat jalan

    Route::get('/Surat-Jalan/{id}', [SuratJalanController::class,'listSuratJalan'])->name('ListSuratJalan');
    Route::get('/Dropshiper/{id}',[SuratJalanController::class,'DropshiperSj'])->name('DropshipSj');
    Route::get('/edit-sj/{id}',[SuratJalanController::class,'editSJ'])->name('editSJ');
    Route::get('/updateDropshiper/{id}',[SuratJalanController::class,'updateDropshiperSj'])->name('UpdateDropshipSj');
    Route::post('/postData-Surat-Jalan/{id}', [SuratJalanController::class, 'postdropshiperSJ'])->name('postData-SuratJalan');
    Route::post('/post-update-SuratJalan/{id}', [SuratJalanController::class, 'postUpdateSuratJalan'])->name('post-update-SuratJalan');

    Route::get('/print-Surat-Jalan/{id}', [salesController::class, 'suratJalan'])->name('sj');
    Route::get('/download-Surat-Jalan/{id}', [OfficeController::class, 'createSjWord'])->name('sj.download');
    Route::post('/update-status',[SuratJalanController::class, 'postStatus'])->name('post-status-sj');

    //minta pabrik / terima barang
    Route::get('/Memo-Pengiriman/{id}', [SuratJalanController::class,'listSuratJalanPembelian'])->name('ListMemoPengiriman');
    Route::get('/Memo-Pengiriman-create/{id}', [SuratJalanController::class,'listSuratJalanPembelian'])->name('create.memoPengiriman');
    Route::get('/Memo-Pengiriman-edit/{id}', [SuratJalanController::class,'editMemoPengiriman'])->name('edit.memoPengiriman');
    Route::get('/print-memo-penerimaan/{id}', [SuratJalanController::class, 'memoPengiriman'])->name('mp');

    // product
    Route::get('/product',[ProductController::class, 'product'])->name('product');
    Route::get('/creat-product',[ProductController::class,'create_product'])->name('create-product');
    Route::get('/edit-product/{id}',[ProductController::class,'edit_product'])->name('edit-product');
    Route::post('/post-barang',[ProductController::class,'CreateProduct'])->name('post-barang');
    Route::post('/post-barang-in-sales',[ProductController::class,'CreateProductInSales'])->name('post-barang-inSales');
    Route::post('/update-barang/{id}',[ProductController::class,'UpdateProduct'])->name('update-barang');
    Route::delete('/delete-barang/{id}',[ProductController::class,'DeleteProduct'])->name('delete-barang');
    Route::post('/approved-product/{id}',[ProductController::class,'approvedProduct'])->name('approved');
	Route::get('/perubahan-harga', [ProductController::class,'priceLogView'])->name('daftar.perubahan.harga');
	Route::post('/upload-product-excell', [ProductController::class,'readProductExcell'])->name('upload.excell.product');
    Route::get('/search-product', [salesController::class,'searchProduct'])->name('search.product');
    Route::post('/update-harga-beli', [ProductController::class, 'updateHargaBeli'])->name('product.update.harga-beli');
    Route::post('/send-message-whatsapp', [ProductController::class, 'sendMessage'])->name('send-message-whatsapp');
    Route::get('/status-connection-whatsapp', [ProductController::class, 'status'])->name('status_connection');

    // Varian Product
    Route::post('/update-variaan', [ProductController::class, 'update_Varian'])->name('post-varian');
    Route::get('/edit-varian-product',[ProductController::class,'edit_varian'])->name('edit-varian');
    Route::delete('/delete-varian-product/{id}',[ProductController::class, 'DeleteVarian'])->name('delete-varian');

    // Brand Product
    Route::post('/update-brand', [ProductController::class, 'update_Brand'])->name('post-brand');
    Route::get('/edit-brand',[ProductController::class,'edit_brand'])->name('edit-brand');
    Route::delete('/delete-brand/{id}',[ProductController::class, 'deleteBrand'])->name('delete-brand');

    //alias barang
    Route::get('/product-alias',[ProductController::class,'aliasProduct'])->name('Aliasproduct');
    Route::post('/update-data-alias',[ProductController::class,'update_data_alias'])->name('post-data-alias');
    Route::get('/edit-data-alias',[ProductController::class,'edit_alias'])->name('edit-data-alias');
    Route::delete('/delete-data-alias/{id}',[ProductController::class,'DeleteAlias'])->name('delete-data-alias');
    Route::post('/create-varian',[ProductController::class,'newVarian'])->name('multy-varian');

    // jenis barang
    Route::get('/Jenis-product',[ProductController::class,'jenisProduct'])->name('jenisProduct');
    Route::post('/update-data', [ProductController::class,'dataPost'])->name('updateDataJenis');
    Route::get('/edit-data-jenis-barang',[ProductController::class,'editdata'])->name('editDataJenis');
    Route::delete('/delete-data-jenis/{id}',[ProductController::class,'DeleteJenis'])->name('deleteJenis');

    // <!-- Supplier -->
    Route::get('/supplier', [SuplierController::class, 'supplier'])->name('supplier');
    Route::get('/edit-supplier/{id}',[SuplierController::class,'edit_supplier'])->name('edit-supplier');
    Route::get('/create-supplier',[SuplierController::class,'create_supplier'])->name('create-supplier');
    Route::post('/post-data-suplier',[SuplierController::class, 'post_suplier'])->name('post-suplier');
    Route::post('/update-data-suplier/{id}',[SuplierController::class, 'updateSuplier'])->name('update-suplier');
    Route::delete('/hapus-data/{id}', [SuplierController::class, 'delete_data_sp'])->name('hapus-data');
   
    // detail contact supllier
    Route::post('/post-contact', [SuplierController::class,'update_dataContact'])->name('upload-detail-contact');
    Route::get('/edit-contact-supplier',[SuplierController::class,'edit_contactSupplier'])->name('edit-contact-detail');
    Route::delete('/hapus-data-contact-detail/{id}', [SuplierController::class, 'delete_data_contact'])->name('hapus-data-detail-contact');
    
    //product Suplier
    Route::get('create-product-supplier', [SuplierController::class, 'createProduct'])->name('create-product-suplier');
    Route::post('post-product-suplier', [SuplierController::class, 'PostProductSuplier'])->name('post-product-supplier');
    Route::get('edit-product-supplier/{id}', [SuplierController::class, 'updateProduct'])->name('edit-product-sp');
    Route::post('update-product-supplier/{id}', [SuplierController::class, 'UpdateProductSuplier'])->name('update-pro-sp');
    Route::get('delete-product-supplier/{id}', [SuplierController::class, 'delete_dataProduct'])->name('delete-pro-sp');
    
    // delivery
    Route::get('/delivery',[DashboardController::class, 'delivery'])->name('delivery');

    // customer
    Route::get('/customer', [CustomerController::class,'customer'])->name('customer');
    Route::get('/create-customer',[CustomerController::class,'create_customer'])->name('customer-create');
    Route::post('/post-data-customer',[CustomerController::class,'CreateCustomer'])->name('post-data-customer');
    Route::post('/update-data-customer/{id}',[CustomerController::class,'EditCustomer'])->name('update-data-customer');
    Route::get('/edit-customer/{id}',[CustomerController::class,'edit_customer'])->name('edit-customer');
    Route::delete('/delete-customer/{id}',[CustomerController::class,'delete_data_customer'])->name('delete-customer');
    Route::post('/post-data-customer-insales',[CustomerController::class,'CreateCustomerInSales'])->name('post-data-customer-insales');
    Route::get('/customer-list', [CustomerController::class, 'getCustomerSalesFinance'])->name('get.customer.salesFinance');
    
    // contact detail customer
    Route::post('/post-contact-customer',[CustomerController::class,'updateContactDetail'])->name('upload-customer-contact');
    Route::get('/edit-contact-customer',[CustomerController::class,'edit_contactCustomer'])->name('edit-customer-contact');
	Route::get('/list-customer', [CustomerController::class, 'listCustomer'])->name('list.customer');

    // user
    Route::get('/data-user',[UserRoleController::class,'dataUser'])->name('dataUser');
    Route::get('/data-user-role',[UserRoleController::class,'dataRole'])->name('dataRole');
    Route::get('/create-user-role',[UserRoleController::class,'createRole'])->name('createRole');
    Route::post('/post-data-role',[UserRoleController::class,'postData'])->name('post.role');
    Route::get('/edit-role',[UserRoleController::class,'editRole'])->name('edit.role');
    Route::delete('/delete-data-role/{di}',[UserRoleController::class,'DeleteData'])->name('DeleteRole');

    // Group
    // groupToko
    Route::get('/data-group',[GroupController::class,'dataGroup'])->name('dataGroup');
    Route::get('/create-group',[GroupController::class,'CreateGroup'])->name('createGroup');
    Route::get('/edit-group/{id}',[GroupController::class,'EditGroup'])->name('EditGroup');
    Route::post('/post-create-Group', [GroupController::class,'postDataGroup'])->name('createdatagroup');
    Route::delete('/delete-data/{di}',[GroupController::class,'DeleteData'])->name('DeleteGroup');
    Route::post('/update-create-Group/{id}', [GroupController::class,'updateData'])->name('updatedatagroup');

    //group member
    Route::get('/data-group-member',[GroupController::class,'dataGroupMember'])->name('dataGroupMember');
    Route::get('/create-group-member',[GroupController::class,'CreateGroupMember'])->name('createGroupMember');
    Route::get('/edit-data-member/{id}',[GroupController::class,'EditGroupMember'])->name('edit_member');
    Route::post('/post-create/member',[GroupController::class,'create_member'])->name('post_member');
    Route::post('/update_data_member/{id}',[GroupController::class,'edit_member'])->name('update_member');
    Route::delete('/Delete-member-group/{id}',[GroupController::class,'DeleteDataMember'])->name('deleteMemeber');

	//metode pembayaran
	Route::get('/data-metode-pembayaran',[MetodePembayaranController::class,'dataMetode'])->name('dataMetodePembayaran');
	Route::get('/create-metode-pembayaran',[MetodePembayaranController::class,'createMetode'])->name('createMetodePembayaran');
	Route::post('/update-metode-pembayaran',[MetodePembayaranController::class,'postDataMetode'])->name('updateMetodePembayaran');
	Route::get('/edit-metode-pembayaran/{id}',[MetodePembayaranController::class,'editMetode'])->name('editMetodePembayaran');
	Route::get('/delete-metode-pembayaran/{id}',[MetodePembayaranController::class,'deleteMetode'])->name('deleteMetodePembayaran');

	Route::get('/data-metode-pembelian',[MetodePembelianController::class,'dataMetode'])->name('dataMetodePembelian');
	Route::get('/create-metode-pembelian',[MetodePembelianController::class,'createMetode'])->name('createMetodePembelian');
	Route::post('/update-metode-pembelian',[MetodePembelianController::class,'postDataMetode'])->name('updateMetodePembelian');
	Route::get('/edit-metode-pembelian/{id}',[MetodePembelianController::class,'editMetode'])->name('editMetodePembelian');
	Route::get('/delete-metode-pembelian/{id}',[MetodePembelianController::class,'deleteMetode'])->name('deleteMetodePembelian');

    //Report
	Route::get('/report/potongan-transaksi', [ReportController::class, 'reportPotonganTransaksi'])->name('report.potongan-transaksi');
    Route::get('/report/penjualan', [ReportController::class, 'reportPenjualan'])->name('report.penjualan');
    Route::get('/report/penjualan-excel', [ReportController::class, 'exportPenjualan'])->name('report.penjualan.excel');
    Route::get('/report/penjualan-batal', [ReportController::class, 'reportPenjualanBatal'])->name('report.penjualan.batal');
    Route::get('/report/penjualan-summary', [ReportController::class, 'reportPenjualanSummary'])->name('report.penjualan.summary');
    Route::get('/report/penjualan-summary-excel', [ReportController::class, 'exportPenjualanSummary'])->name('report.penjualan-summary.excel');
    Route::get('/report/penjualan-summary-ppn', [ReportController::class, 'reportPenjualanSummaryPPN'])->name('report.penjualan.summary.ppn');
    Route::get('/report/penjualan-summary-ppn-excel', [ReportController::class, 'exportPenjualanSummaryPPN'])->name('report.penjualan-summary.ppn.excel');
    Route::get('/report/penjualan-summary-non-ppn', [ReportController::class, 'reportPenjualanSummaryNonPPN'])->name('report.penjualan.summary.non.ppn');
    Route::get('/report/penjualan-summary-non-ppn-excel', [ReportController::class, 'exportPenjualanSummaryNonPPN'])->name('report.penjualan.summary.non.ppn.excel');
    Route::get('/report/tagihan-penjualan', [ReportController::class, 'reportTagihanPenjualan'])->name('report.tagihan-penjualan');
    Route::get('/report/tagihan-penjualan-excel', [ReportController::class, 'exportTagihanPenjualan'])->name('report.tagihan-penjualan.excel');
    Route::get('/report/pembelian', [ReportController::class, 'reportPembelian'])->name('report.pembelian');
    Route::get('/report/pembelian-summary', [ReportController::class, 'reportPembelianSummary'])->name('report.pembelian.summary');
    Route::get('/report/tagihan-pembelian', [ReportController::class, 'reportTagihanPembelian'])->name('report.tagihan-pembelian');
    Route::get('/report/laporan-kas', [ReportController::class, 'reportKas'])->name('report.kas');
    Route::get('/report/penjualan-barang', [ReportController::class, 'reportPenjualanBarang'])->name('report.penjualan-barang');
    Route::get('/report/refund', [ReportController::class, 'reportRefund'])->name('report.refund');
    Route::get('/report/piutang-bulanan', [ReportController::class, 'reportPiutangBulanan'])->name('report.piutang-bulanan');
    Route::get('/report/piutang-mingguan', [ReportController::class, 'reportPiutangMingguan'])->name('report.piutang-mingguan');
    Route::get('/report/laporan/pelunasan', [ReportController::class, 'reportLaporanPelunasan'])->name('report.pelunasan.penjualan');
    Route::get('/report/laporan/customer', [ReportController::class, 'reportPenjualanCustomer'])->name('report.pelunasan.penjualan.customer');
    Route::get('/get-data-customer-group', [ReportController::class, 'getCustomer'])->name('report.data-customer-group');
    Route::get('/report/piutang/list-customer',[ReportController::class, 'reportPiutangCustomer'])->name('report.piutang-list-customer');

	//kas
	Route::get('/data-kas', [KasController::class, 'index'])->name('data.kas');
	Route::get('/create-kas', [KasController::class, 'create'])->name('create.kas');
	Route::get('/edit-kas/{id}', [KasController::class, 'edit'])->name('edit.kas');
	Route::post('/update-kas', [KasController::class, 'postData'])->name('update.kas');
	Route::post('/delete-kas/{id}', [KasController::class, 'delete'])->name('delete.kas');
    Route::get('/update/input-kode-vocher', [KasController::class, 'updateKodeVocher']);

    //finance-panel
    Route::get('/daftar-verifikasi-pelunasan', [FinanceController::class, 'daftarPelunasan'])->name('daftar.verifikasi.pelunasan');
    Route::get('/edit-pelunasan', [FinanceController::class, 'getDataPembayaran'])->name('edit.pembayaran');
    Route::post('/update-verifikasi-pelunasan', [FinanceController::class, 'updateAndVerifikasi'])->name('update.verif.pembayaran');
    Route::post('/deleted-payment',[FinanceController::class, 'DeletedPembayaran'])->name('delete.payment');

    //tools
    Route::get('/sort-customer-per-group', [CustomerController::class,'sortCustomerPerGroup'])->name('dev.tools.cust-sort');
    Route::get('/compare-price-product',[ProductController::class, 'swapProductPrice'])->name('dev.tools.compareprice');
    Route::get('/repair-list-pengiriman', [ProductController::class, 'repairDeliveryItem'])->name('dev.tools.repairDelivery');
    Route::get('/repair-stamp-penjualan', [ReportController::class, 'repairStampPenjualan'])->name('dev.tools.repairStampPenjualan');
    Route::get('/rebrand-produk', [ProductController::class, 'rebrandProduct'])->name('dev.tools.rebrand');
    Route::get('/retrial-pembelian', [PembelianController::class, 'retrialPembelian'])->name('dev.tools.retrial');
    Route::get('/rechek-status-pembayaran-penjualan', [FinanceController::class, 'recheckPayment'])->name('dev.tools.recheck.payment.sales');

    //Faktur Pajak
    Route::get('/Request-faktur-pajak', [FakturPajakController::class,'dataRequestFaktur'])->name('request.faktur');
    Route::get('/get-view-create-faktur', [FakturPajakController::class,'createRequestFaktur'])->name('faktur.create');
    Route::get('/get-view-detail-request/{id}', [FakturPajakController::class,'getDetail'])->name('faktur.detail');
    Route::post('/post-data-request-pajak', [FakturPajakController::class,'PostCreateFaktur'])->name('faktur.post.request');
    Route::get('/upload-faktur',[FakturPajakController::class, 'UploadFaktur'])->name('faktur.upload');
    Route::post('/upload-faktur-pajak',[FakturPajakController::class, 'PostUploadFaktur'])->name('faktur.uploadFile');
    Route::get('/revisi-faktur-pajak', [FakturPajakController::class, 'RequestRevisi'])->name('faktur.revisi');
    Route::post('/post-revisi',[FakturPajakController::class,'postRequestRevisi'])->name('faktur.post.revisi');
    Route::post('/approved-faktur', [FakturPajakController::class, 'Approved'])->name('faktur.approved');
    Route::post('/faktur-decline',[FakturPajakController::class, 'RequestFakturDecline'])->name('faktur.batal');
    Route::get('/pop-decline',[FakturPajakController::class, 'getviewDecline'])->name('faktur.view.batal');
    Route::post('/decline',[FakturPajakController::class, 'Decline'])->name('faktur.decline');
    Route::get('/deleted',[FakturPajakController::class, 'viewformDelete'])->name('faktur.deleted.view');
    Route::post('/deleted-send',[FakturPajakController::class, 'Delete'])->name('faktur.deleted');
    Route::get('/get-data-customer', [FakturPajakController::class, 'getDetailCustomer'])->name('getCustomer');
    Route::get('/edit-item-faktur-pajak/{id}', [FakturPajakController::class, 'editItemFaktur'])->name('faktur.edit-items');
    Route::post('/post-data-update-faktur-pajak',[FakturPajakController::class, 'postUpdateFakturItem'])->name('faktur.update-items');
    

    //  barang custom
    Route::get('/data-barang-custom', [PembelianController::class, 'PembelianCustomGFI'])->name('data.barang.custom');
    Route::post('/update-harga-pembelian', [PembelianController::class, 'updateHargaPembelian'])->name('update.barang.custom');


});

