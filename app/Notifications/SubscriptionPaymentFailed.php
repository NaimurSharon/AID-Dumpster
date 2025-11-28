<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\MembershipSubscription;

class SubscriptionPaymentFailed extends Notification
{
    use Queueable;

    public $subscription;

    public function __construct(MembershipSubscription $subscription)
    {
        $this->subscription = $subscription;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Subscription Payment Failed - ' . config('app.name'))
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('We were unable to process your payment for the ' . $this->subscription->plan->name . ' plan.')
            ->line('Please update your payment information to avoid service interruption.')
            ->action('Update Payment Method', route('membership.plans'))
            ->line('Your subscription will be suspended if payment is not received within 3 days.');
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Payment failed for your ' . $this->subscription->plan->name . ' subscription.',
            'url' => route('membership.plans'),
            'subscription_id' => $this->subscription->id
        ];
    }
}