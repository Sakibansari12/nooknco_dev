<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentRequestConfirmationEmail extends Mailable{
    use Queueable, SerializesModels;

    public $mailData;
    public $type;

    /**
     * Create a new message instance.
     */
    public function __construct($mailData){
        $this->mailData = $mailData['mailData'];
        $this->type = $mailData['type'];

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope{
        return new Envelope(
            subject: 'V are Family – Advanced payment confirmation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content{

        return new Content(
            view: 'emails.booking-payment-request-confirmation',
            with: [
                'data' => $this->mailData,
                'type' =>$this->type
            ],
        );
        die();
    }

    /**
     * Get the attachments for the message.
     *
     * @return array

     */
    public function attachments(): array{
        return [];
    }
}
