<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use App\Models\GroupMember;
use App\Models\User;
use App\Models\Penjualan;
use App\Models\Termin_penjualan;

class SendTerminReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $penjualan;
    protected $termin;

    protected $userKey;
    protected $passKey;

    /**
     * Create a new job instance.
     */
    public function __construct($penjualan, $termin)
    {
        $this->penjualan = $penjualan;
        $this->termin = $termin;
        $this->userKey = env('ZENZIVA_USERKEY','98921a34664e');
        $this->passKey = env('ZENZIVA_PASSKEY','5d2ac9f0747cd1d5b3bbb06d');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $penjualan = Penjualan::with('admin')->find($this->penjualan);
            $termin = Termin_penjualan::find($this->termin);

            if (!$penjualan || !$termin) {
                Log::warning("Penjualan atau Termin tidak ditemukan.");
                return;
            }

            $message = "Reminder: Termin invoice {$penjualan->no_faktur} jatuh tempo tanggal " .
                "{$termin->tanggal_tempo->format('d M Y')}, nominal: Rp " .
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
