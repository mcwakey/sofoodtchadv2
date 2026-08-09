<?php

namespace App\Mail;

use App\Models\DistributorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DistributorRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DistributorRequest $distributorRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->distributorRequest->email],
            subject: 'SoFood Tchad — demande de distribution',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.distributor-request');
    }
}
