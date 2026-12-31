<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InquiryReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Inquiry $inquiry) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // The message itself stays in the admin panel, so mail never carries visitor-written content.
        return (new MailMessage)
            ->subject(__('site.mail.inquiry_subject'))
            ->line(__('site.mail.inquiry_line'))
            ->action(__('site.mail.open_admin'), url(config('app.admin_path')));
    }
}
