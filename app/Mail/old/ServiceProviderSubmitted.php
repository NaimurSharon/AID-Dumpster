<?php


namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceProviderSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $provider;

    public function __construct($provider)
    {
        $this->provider = $provider;
    }

    public function build()
    {
        return $this->subject('New Service Provider Application')
                    ->view('emails.service_provider');
    }
}
