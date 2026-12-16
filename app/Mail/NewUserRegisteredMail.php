<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewUserRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build(): static
    {
        $adminUrl = url('/admin');

        return $this
            ->subject('مستخدم جديد بانتظار الموافقة – سنداتي DC Tech')
            ->html("
                <div style='font-family:Arial,sans-serif;direction:rtl;text-align:right;max-width:600px;margin:auto;padding:24px;background:#f8fafc;border-radius:12px;'>
                    <h2 style='color:#4f6ef7;'>طلب تسجيل جديد</h2>
                    <p>تم تسجيل مستخدم جديد في نظام <strong>سنداتي</strong> وبانتظار موافقتك:</p>
                    <table style='width:100%;border-collapse:collapse;margin:16px 0;'>
                        <tr style='background:#fff;'>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;font-weight:bold;color:#374151;'>الاسم</td>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;'>{$this->user->name}</td>
                        </tr>
                        <tr style='background:#f8fafc;'>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;font-weight:bold;color:#374151;'>البريد الإلكتروني</td>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;'>{$this->user->email}</td>
                        </tr>
                        <tr style='background:#fff;'>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;font-weight:bold;color:#374151;'>رقم الهاتف</td>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;direction:ltr;text-align:right;'>{$this->user->phone}</td>
                        </tr>
                        <tr style='background:#f8fafc;'>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;font-weight:bold;color:#374151;'>تاريخ التسجيل</td>
                            <td style='padding:10px 14px;border:1px solid #e5e7eb;'>{$this->user->created_at->format('d/m/Y H:i')}</td>
                        </tr>
                    </table>
                    <p>لتفعيل الحساب، يرجى الدخول إلى لوحة التحكم:</p>
                    <a href='{$adminUrl}' style='display:inline-block;padding:12px 24px;background:#4f6ef7;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold;margin-top:8px;'>
                        الذهاب للوحة التحكم
                    </a>
                    <hr style='margin:24px 0;border:none;border-top:1px solid #e5e7eb;'>
                    <p style='font-size:12px;color:#9ca3af;'>Ammar Al-Saadi — Sanadat System</p>
                </div>
            ");
    }
}
