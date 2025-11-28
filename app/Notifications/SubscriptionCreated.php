<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\MembershipSubscription;

class SubscriptionCreated extends Notification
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
            ->subject('Subscription Activated - ' . config('app.name'))
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your subscription to the ' . $this->subscription->plan->name . ' plan has been activated.')
            ->line('Amount: $' . number_format($this->subscription->amount, 2))
            ->line('Billing Cycle: ' . ucfirst($this->subscription->plan->billing_cycle))
            ->line('Expires on: ' . $this->subscription->ends_at->format('M j, Y'))
            ->action('View Dashboard', route('contractor.dashboard'))
            ->line('Thank you for using our service!');
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Your subscription to ' . $this->subscription->plan->name . ' has been activated.',
            'url' => route('user.dashboard'),
            'subscription_id' => $this->subscription->id
        ];
    }
}