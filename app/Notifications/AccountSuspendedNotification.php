<?php

namespace App\Notifications;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountSuspendedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Tenant $tenant
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Account Suspended - Payment Overdue')
            ->error()
            ->line('Your account has been suspended due to overdue payment.')
            ->line('Reason: ' . $this->tenant->suspension_reason)
            ->line('To restore access to your account, please make the overdue payment immediately.')
            ->action('Pay Now', url('/billing/overdue'))
            ->line('If you believe this is an error, please contact our support team.');
    }
}
