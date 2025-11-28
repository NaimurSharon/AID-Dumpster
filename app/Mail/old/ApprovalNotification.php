<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Member;

class ApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $member;
    public $password;

    public function __construct(Member $member, $password)
    {
        $this->member = $member;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Your Membership Has Been Approved')
                    ->view('emails.member_approved');
                    
    }

}