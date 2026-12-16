<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature   = 'mail:test {to?}';
    protected $description = 'Send a test email to verify SMTP settings';

    public function handle(): void
    {
        $to = $this->argument('to') ?? config('mail.from.address');

        $this->info("Sending test email to: {$to}");
        $this->info('Host: ' . config('mail.mailers.smtp.host'));
        $this->info('Port: ' . config('mail.mailers.smtp.port'));
        $this->info('Encryption: ' . config('mail.mailers.smtp.encryption'));
        $this->info('Username: ' . config('mail.mailers.smtp.username'));

        try {
            Mail::raw(
                "Test email from سنداتي DC Tech system.\n\nIf you received this, SMTP is working correctly!",
                function ($msg) use ($to) {
                    $msg->to($to)->subject('✅ SMTP Test – سنداتي DC Tech');
                }
            );
            $this->info('✅ Email sent successfully!');
        } catch (\Throwable $e) {
            $this->error('❌ FAILED: ' . $e->getMessage());
        }
    }
}
