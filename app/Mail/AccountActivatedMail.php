<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountActivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build(): static
    {
        $loginUrl = url('/login');

        return $this
            ->subject('تم تفعيل حسابك – سنداتي DC Tech')
            ->html("
                <div style='font-family:Arial,sans-serif;direction:rtl;text-align:right;max-width:600px;margin:auto;padding:24px;background:#f8fafc;border-radius:12px;'>
                    <h2 style='color:#10b981;'>تم تفعيل حسابك ✅</h2>
                    <p>مرحباً <strong>{$this->user->name}</strong>،</p>
                    <p>يسعدنا إبلاغك بأن حسابك في نظام <strong>سنداتي DC Tech</strong> قد تم مراجعته وتفعيله من قِبَل المدير.</p>
                    <p>يمكنك الآن تسجيل الدخول والبدء باستخدام النظام:</p>
                    <a href='{$loginUrl}' style='display:inline-block;padding:12px 28px;background:#10b981;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold;margin-top:8px;font-size:15px;'>
                        تسجيل الدخول الآن
                    </a>
                    <hr style='margin:24px 0;border:none;border-top:1px solid #e5e7eb;'>
                    <p style='font-size:13px;color:#6b7280;'>إذا كان لديك أي استفسار، يرجى التواصل معنا على:</p>
                    <p style='font-size:13px;color:#6b7280;'>
                        📧 <a href='mailto:ammar.bzns@outlook.com' style='color:#4f6ef7;'>ammar.bzns@outlook.com</a><br>
                        📞 0782683333 – 0782603333
                    </p>
                    <p style='font-size:12px;color:#9ca3af;margin-top:16px;'>Ammar Al-Saadi — Sanadat System</p>
                </div>
            ");
    }
}
