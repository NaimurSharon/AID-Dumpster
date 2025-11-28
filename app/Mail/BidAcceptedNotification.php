<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BidAcceptedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $project;
    public $bid;

    public function __construct($user, $project, $bid)
    {
        $this->user = $user;
        $this->project = $project;
        $this->bid = $bid;
    }

    public function build()
    {
        return $this->subject('🎉 Congratulations! Your Bid Was Accepted!')
                   ->view('emails.bid_accepted');
    }
}