<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use App\Models\Penjualan;
use App\Models\GroupMember;
use App\Models\GroupToko;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PostRequestRevisiSalesTest extends TestCase
{
    /**
     * A basic feature test example.
     */
       

    public function test_example(): void
    {
         // Setup user, role, and group
       
        $user = User::where('email', 'sindy.finance.gfi@gfdesainkreasi.com')->first();
        

        // Penjualan original
        $penjualan = Penjualan::where('id', 27824)->first();

        // Produk yang akan dikoreksi
        $product = Product::where('id', 1248)->first();

        // Login user
        $this->actingAs($user);
        $this->withoutMiddleware();
        // Data request revisi
        $payload = [
            'Penjualan_id' => $penjualan->id,
            'fid_user' => $user->id,
            'tanggal' => now()->toDateString(),
            'tanggal_kirim' => now()->addDay()->toDateString(),
            'tunggu_konfirmasi_customer' => 1,
            'jenis_pengiriman' => 'Kirim dari pabrik',
            'jenis_transaksi' => 'Proyek',
            'keterangan' => 'Revisi karena kesalahan input',
            'sub_total' => 101000,
            'diskon_persen' => 5,
            'diskon_nominal' => 5000,
            'biaya_lain_lain' => 2000,
            'ppn' => 10000,
            'ppn_tercantum' => 1,
            'ppn_persen' => 10,
            'pph_persen' => 2,
            'pph_nominal' => 2000,
            'grand_total' => 107000,
            'status' => 'pending',
            'alasan_revisi' => 'Harga salah',
            'customer' => 83,
            'productKoreksi' => [
                [
                    'alias' => $product->id,
                    'variasi' => 77, // asumsi varian ID
                    'jumlah' => 10,
                    'harga_satuan' => 10000,
                    'harga_barang' => 10000,
                    'ppn_barang' => 1000,
                    'total' => 101000,
                    'keterangan' => 'Revisi item A'
                ]
            ]
        ];

        // Hit endpoint
        $response = $this->postJson(route('post.revisi.penjualan'), $payload);
        $response->dump();
        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Data berhasil di masukan',
        ]);

        // Assert data tersimpan di database
        $this->assertDatabaseHas('pengajuan_koreksi_penjualan', [
            'no_faktur' => $penjualan->no_faktur,
            'alasan_revisi' => 'Harga salah',
        ]);
       
    }
}
