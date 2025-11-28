<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BidRejectedNotification extends Mailable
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
        return $this->subject('Update on Your Bid')
                    ->view('emails.bid_rejected')
                    ->with([
                        'user' => $this->user,
                        'project' => $this->project,
                        'bid' => $this->bid,
                    ]);
    }
}