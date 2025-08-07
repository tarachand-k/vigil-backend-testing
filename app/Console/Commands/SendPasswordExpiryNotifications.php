<?php

namespace App\Console\Commands;

use App\Services\MailService;
use Illuminate\Console\Command;

class SendPasswordExpiryNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-password-expiry-notifications {days=7 : Number of days before expiry to send notifications}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to users whose passwords will expire soon';

    /**
     * Execute the console command.
     */
    public function handle(MailService $mailService): int
    {
        $days = (int) $this->argument('days');
        
        $this->info("Sending password expiry notifications to users whose passwords will expire in {$days} days or less...");
        
        $mailService->sendPasswordExpiryNotifications($days);
        
        $this->info('Password expiry notifications sent successfully!');
        
        return Command::SUCCESS;
    }
} 