<?php
// app/Mail/TaskSubmitted.php

namespace App\Mail;

use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function build()
    {
        $email = $this->subject('New Task Submitted - ' . config('app.name'))
            ->view('emails.task-submitted'); // Make sure this matches

        // Generate and attach PDF
        $pdf = PDF::loadView('pdf.task', ['task' => $this->task]);
        $email->attachData($pdf->output(), 'task-details.pdf', [
            'mime' => 'application/pdf',
        ]);

        // Attach uploaded files
        foreach ($this->task->files as $file) {
            $email->attach(storage_path('app/public/' . $file->file_path), [
                'as' => $file->file_name,
                'mime' => $file->mime_type,
            ]);
        }

        return $email;
    }
}
