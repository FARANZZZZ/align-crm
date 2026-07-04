<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadFollowUp extends Mailable
{
    public function __construct(public Lead $lead) {}

    public function build()
    {
        return $this->subject('Following up')
            ->view('emails.lead-followup')
            ->with(['lead' => $this->lead]);
    }
}
