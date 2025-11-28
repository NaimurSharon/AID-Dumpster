<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\ServiceProvider; // Changed from Provider to ServiceProvider

class ProviderApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $provider;
    public $password;

    public function __construct(ServiceProvider $provider, $password) // Changed type hint
    {
        $this->provider = $provider;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Your Provider Account Has Been Approved')
                    ->view('emails.provider_approval');
    }
}