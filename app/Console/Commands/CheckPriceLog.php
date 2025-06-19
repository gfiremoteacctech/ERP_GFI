<?php

namespace App\Console\Commands;
use App\Models\PriceLog;
use App\Mail\BroadcastEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

use Illuminate\Console\Command;

class CheckPriceLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:priceLog';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for new price logs and send email if any found';

    public function __construct(){
        parent::__construct();
    }
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $newPriceLog = PriceLog::whereDate('tanggal', now()->format('Y-m-d'))->get();
        if($newPriceLog->isNotEmpty()){

            $excludeUserFinance = ['Finance@gf-internasional.com',
            'testfinance@gf-internasional.com',
            'finance_gfi@gf-internasional.com',
            'finance@insperra.com'];
            
            $excludeUserPIC = ['hrd@gf-internasional.com','testpic@erp.test'];
            $excludeuserMarketing = ['testMarketing@erp.test'];
            $excludeUserManager = ['testManager@erp.test'];

            $userFinance = User::where('role', 7)
            ->whereNotIn('email', $excludeUserFinance)
            ->get()->pluck('email')->filter(function($email) {
                return filter_var($email, FILTER_VALIDATE_EMAIL);
            })->toArray();

            $userMarketing = User::where('role', 5)
            ->whereNotIn('email', $excludeuserMarketing)
            ->get()->pluck('email')->filter(function($email) {
                return filter_var($email, FILTER_VALIDATE_EMAIL);
            })->toArray();

            $userManager = User::where('role', 2)
            ->whereNotIn('email', $excludeUserManager)
            ->get()->pluck('email')->filter(function($email) {
                return filter_var($email, FILTER_VALIDATE_EMAIL);
            })->toArray();


            $userPic = User::where('role', 4)
            ->whereNotIn('email',  $excludeUserPIC)
            ->get()->pluck('email')->filter(function($email) {
                return filter_var($email, FILTER_VALIDATE_EMAIL);
            })->toArray();

             $recipients = array_merge(['nadilakencana@gf-internasional.com'], $userFinance, $userMarketing, $userManager, $userPic);
            //  dd($recipients);

            foreach($recipients as $recipient){
                Mail::to($recipient)->send(new BroadcastEmail($newPriceLog));
            }

            $this->info('New price log found');
        }else{
            $this->info('No new price log found');
        }
    }
}
