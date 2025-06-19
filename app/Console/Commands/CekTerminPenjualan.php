<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\salesController;
use App\Services\TerminService;
use App\Models\Penjualan;
use App\Models\Termin_penjualan;
use App\Jobs\SendTerminReminderJob;
use GuzzleHttp\Client;
use App\Models\GroupMember;
use App\Models\User;
use Carbon\Carbon;


class CekTerminPenjualan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    // protected $penjualan;
    // protected $termin;

    protected $userKey;
    protected $passKey;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        parent::__construct();
        $this->userKey = env('ZENZIVA_USERKEY', '98921a34664e');
        $this->passKey = env('ZENZIVA_PASSKEY', '5d2ac9f0747cd1d5b3bbb06d');
    }

    protected $signature = 'penjualan:cek-termin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cek Termin';

    /**
     * Execute the console command.
     */

   

    public function handle()
    {
        try {

            $today = now();

            $penjualans = Penjualan::with('Termin')
                ->where('batal', 0)
                ->where('status', 'Belum dibayar')
                ->get();

            $PenjualanID = 0 ;
            $terminID = 0 ;

            foreach ($penjualans as $penjualan) {
                // dd($penjualan->Termin());
                $PenjualanID = $penjualan->id;


                if ($penjualan->Termin->isNotEmpty()) {
                    $termin = $penjualan->Termin->sortBy('tanggal_tempo')->first();

                    $terminID = $termin->id;

                    Log::info("Penjualan ID: {$penjualan->id}, Termin ID: {$termin->id}");
                    if ($termin && $today->diffInDays($termin->tanggal_tempo, false) > 30) {
                        $this->CekTermin($PenjualanID , $terminID);                    
                    }
                    
                } else {

                    Log::info("Penjualan ID {$penjualan->id} tidak memiliki termin.");
                }

                
            }


            $penjualans_kurangBayar = Penjualan::with('Termin')
                ->where('batal', 0)
                ->where('status', 'Kurang bayar')
                ->get();

            foreach ($penjualans_kurangBayar as $penjualan) {
                // $termins = Termin_penjualan::where('fid_penjualan', $penjualan->id)->orderBy('tanggal_tempo')->get();
                $totalDibayarkan = $penjualan->listPembayaran()->sum('total_bayar');
                $totalTermin = 0;
                $PenjualanID = $penjualan->id;

                if ($penjualan->Termin->isNotEmpty()) {
                    $termins = $penjualan->Termin->sortBy('tanggal_tempo')->first();
                    foreach ($termins as $termin) {
                        $terminID = $termin->id;

                        $totalTermin += $termin->nominal;
                        Log::info("Penjualan ID: {$penjualan->id}, Termin ID: {$termin->id}");

                        
                        if ($totalTermin > $totalDibayarkan && $today->diffInDays($termin->tanggal_tempo, false) > 30) {
                            $this->CekTermin($PenjualanID, $terminID);
                            break;
                        }
                    }
                } else {
                    Log::info("Penjualan ID {$penjualan->id} tidak memiliki termin.");
                }
            }


            Log::info("'Data berhasil di cek'");
            // return response()->json(['message' => 'Data berhasil di cek'], 200);


        } catch (\Exception $e) {
            Log::error("Terjadi kesalahan pada pengecekan: " . $e->getMessage());
            // return response()->json([
            //     'message' => 'Terjadi kesalahan pada pengecekan',
            //     'error' => $e->getMessage()
            // ], 500);


        }
    }
    
    private function CekTermin($PenjualanID , $terminID)
    {
        try {

            $penjualan = Penjualan::with('admin')->find($PenjualanID);
            // dd($penjualan);
            $termin = Termin_penjualan::find($terminID);

            if (!$penjualan || !$termin) {
                Log::warning("Penjualan atau Termin tidak ditemukan.");
                return;
            }

            $date = Carbon::parse($termin->tanggal_tempo)->translatedFormat('d F Y');
            
            $message = "Reminder: Termin invoice {$penjualan->no_faktur} jatuh tempo tanggal " .
                "{$date}, nominal: Rp " .
                number_format($termin->nominal, 0, ',', '.');

            $pic = $penjualan->admin()->first();

            if (!$pic) {
                Log::warning("PIC tidak ditemukan untuk penjualan {$penjualan->id}");
                return;
            }

            $this->sendWa($pic->no_hp, $message);

            $userGroup = GroupMember::where('fid_user', $pic->id)->first();

            if (!$userGroup) {
                Log::warning("Group PIC tidak ditemukan untuk user {$pic->id}");
                return;
            }

            $userGroup = GroupMember::where('fid_user', $pic->id)->first();
            if (!$userGroup) {
                Log::warning("Group PIC tidak ditemukan untuk user {$pic->id}");
                return;
            }

            $financeUsers = User::whereHas('role_admin', function ($q) {
                $q->where('nama_role', 'Finance');
            })
                ->whereHas('group_member', function ($q) use ($userGroup) {
                    $q->where('fid_group', $userGroup->fid_group);
                })
                ->get();

            foreach ($financeUsers as $financeUser) {
                $this->sendWa($financeUser->no_hp, $message);
            }
        } catch (\Exception $e) {
            Log::error("Error dalam SendTerminReminderJob: " . $e->getMessage());
        }
    }

    private function sendWa($to, $message)
    {
        try {
            $payload = [
                'userkey' => $this->userKey,
                'passkey' => $this->passKey,
                'to' => $to,
                'message' => $message,
            ];

            $client = new Client();
            $response = $client->post('https://console.zenziva.net/wareguler/api/sendWA/', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'body' => json_encode($payload)
            ]);

            Log::info("WA terkirim ke $to", ['response' => json_decode($response->getBody(), true)]);
        } catch (\Exception $e) {
            Log::error("Gagal kirim WA ke $to: " . $e->getMessage());
        }
    }
}
