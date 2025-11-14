<?php

namespace App\Notifications;

use App\Models\Applicant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Applicant $applicant,
        public string $status
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Application Status Update - Al Nasr University');

        if ($this->status === 'accepted') {
            $message->greeting('Congratulations!')
                ->line("Your application to {$this->applicant->program->name} has been accepted!")
                ->line('Please log in to your portal for next steps.')
                ->action('Login to Portal', url('/login'));
        } elseif ($this->status === 'rejected') {
            $message->greeting('Application Status Update')
                ->line("We regret to inform you that your application to {$this->applicant->program->name} was not successful at this time.")
                ->line('Thank you for your interest in Al Nasr University.');
        } elseif ($this->status === 'waitlisted') {
            $message->greeting('Application Status Update')
                ->line("Your application to {$this->applicant->program->name} has been placed on the waitlist.")
                ->line('We will notify you if a spot becomes available.');
        }

        return $message;
    }

    public function toArray($notifiable): array
    {
        return [
            'applicant_id' => $this->applicant->id,
            'program_id' => $this->applicant->program_id,
            'status' => $this->status,
            'message' => "Application status changed to: {$this->status}",
        ];
    }
}

