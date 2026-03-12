<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserRegister extends Mailable
{
    use Queueable, SerializesModels;

    public $email;
    public $password;
    public $name;

    /**
     * Create a new message instance.
     */
    public function __construct($password,$email,$name)
    {
        $this->password = $password;
        $this->email = $email;  
        $this->name = $name;
    }

    /**
     * Get the message envelope.
     */

    public function build()
    {
        return $this->view('mail.userregister')
                ->with([
                    'email' => $this->email,
                    'name' => $this->name,
                    'password' => $this->password,
                ]);
    }

    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nook & co Registration',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.userregister',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
