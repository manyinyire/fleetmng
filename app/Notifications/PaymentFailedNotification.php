<?php

namespace App\Notifications;

use App\Models\PaymentFailure;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentFailedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PaymentFailure $failure
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Payment Failed - Action Required')
            ->error()
            ->line('We were unable to process your payment.')
            ->line('Amount: $' . number_format($this->failure->amount, 2))
            ->line('Error: ' . $this->failure->error_message)
            ->line('Please update your payment method and retry the payment to avoid service interruption.')
            ->action('Update Payment Method', url('/billing/payment-method'))
            ->line('If you have any questions, please contact our support team.');
    }
}
