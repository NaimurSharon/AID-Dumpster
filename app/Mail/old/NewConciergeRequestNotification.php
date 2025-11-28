<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\ConciergeRequest;

class NewConciergeRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $request;

    public function __construct(ConciergeRequest $request)
    {
        $this->request = $request;
    }

    public function build()
    {
        return $this->subject('New Concierge Request Received')
                   ->view('emails.new_concierge_request');
    }
}