<?php

namespace App\Notifications;

use App\Models\LetterSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LetterStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public LetterSubmission $letter,
        public string $newStatus,
        public string $note = ''
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabels = LetterSubmission::STATUSES;
        $label = $statusLabels[$this->newStatus]['label'] ?? ucfirst($this->newStatus);

        $mail = (new MailMessage)
            ->subject('Letter Update: ' . $this->letter->reference_number . ' — ' . $label)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your letter submission has been updated.')
            ->line('**Reference:** ' . $this->letter->reference_number)
            ->line('**Title:** ' . $this->letter->title)
            ->line('**New Status:** ' . $label);

        if ($this->note) {
            $mail->line('**Admin Note:** ' . $this->note);
        }

        $mail->action('View Letter', route('secretary.letters.show', $this->letter->id))
             ->line('Thank you for using the Letter Permission System.');

        return $mail;
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'letter_id'        => $this->letter->id,
            'reference_number' => $this->letter->reference_number,
            'title'            => $this->letter->title,
            'new_status'       => $this->newStatus,
            'note'             => $this->note,
        ];
    }
}
