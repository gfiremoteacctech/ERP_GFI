<?php

namespace App\Services;

use App\Models\Penjualan;
use App\Models\Termin_penjualan;
use App\Jobs\SendTerminReminderJob;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TerminService
{
    public function cekTermin()
    {
        try {

            $today = now();

            $penjualans = Penjualan::where('batal', 0)->where('status', 'Belum dibayar')->get();

            foreach ($penjualans as $penjualan) {
                $termin = $penjualan->Termin()->orderBy('tanggal_tempo')->first();

                sendTerminReminderJob::dispatch($penjualan, $termin);
                
                // if ($termin && $today->diffInDays($termin->tanggal_tempo, false) > 30) {
                //     sendTerminReminderJob::dispatch($penjualan, $termin);
                // }
            }
            
            $penjualans = Penjualan::where('batal', 0)->where('status', 'Kurang bayar')->get();

            foreach ($penjualans as $penjualan) {
                $termins = $penjualan->Termin()->orderBy('tanggal_tempo')->get();
                $totalDibayarkan = $penjualan->listPembayaran()->sum('total_bayar');
                $totalTermin = 0;
           

                foreach ($termins as $termin) {

                    $totalTermin += $termin->nominal;

                    sendTerminReminderJob::dispatch($penjualan, $termin);
                    
                    // if ($totalTermin > $totalDibayarkan && $today->diffInDays($termin->tanggal_tempo, false) > 30) {
                    //     sendTerminReminderJob::dispatch($penjualan, $termin);
                    //     break;
                    // }
                }
            }
        

            Log::info("response");
            return response()->json(['message' => 'Data berhasil di cek'], 200);
            

        } catch (\Exception $e) {
            Log::error("Error dalam SendTerminReminderJob: " . $e->getMessage());
            return response()->json([
                'message' => 'Terjadi kesalahan pada pengecekan',
                'error' => $e->getMessage()
            ], 500);

            
        }
    }
}
