<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WaitlistEnrollmentAvailable extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Enrollment $enrollment
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $courseSection = $this->enrollment->courseSection;
        $course = $courseSection->course;

        return (new MailMessage)
            ->subject('Course Enrollment Available')
            ->greeting('Good news!')
            ->line("A spot has opened up in {$course->name} ({$course->code}) - Section {$courseSection->section_number}.")
            ->line('You have been automatically enrolled from the waitlist.')
            ->action('View My Courses', url('/student/enrollments'))
            ->line('Thank you for your patience!');
    }

    public function toArray($notifiable): array
    {
        return [
            'enrollment_id' => $this->enrollment->id,
            'course_section_id' => $this->enrollment->course_section_id,
            'message' => 'You have been enrolled from the waitlist',
        ];
    }
}

