<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPaid extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order, public bool $forStaff = false) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject(__('site.mail.paid_subject', ['ref' => $this->order->reference()]))
            ->line(__('site.mail.paid_line', ['title' => $this->order->title, 'amount' => $this->order->amount()]));

        return $this->forStaff ? $mail : $mail
            ->line(__('site.mail.paid_next'))
            ->action(__('site.mail.view_order'), route('orders.show', $this->order));
    }
}
