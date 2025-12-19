<?php

namespace App\Mail;

use App\Models\Applicant;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Applicant $applicant;
    public string $temporaryPassword;
    public User $user;
    public string $universityEmail;

    /**
     * Create a new message instance.
     */
    public function __construct(
        Applicant $applicant,
        string $temporaryPassword,
        User $user,
        ?string $universityEmail = null
    ) {
        $this->applicant = $applicant;
        $this->temporaryPassword = $temporaryPassword;
        $this->user = $user;
        $this->universityEmail = $universityEmail ?? $user->email;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 تمت الموافقة على طلبك - بيانات الدخول | Application Approved - Login Credentials',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.application-approved',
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
