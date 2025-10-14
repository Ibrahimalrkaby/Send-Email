<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Task;
use Illuminate\Support\Facades\Storage;
use App\Mail\TaskSubmitted;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        try {
            \Log::info('=== STARTING TASK SUBMISSION DEBUG ===');
            \Log::info('User ID: ' . auth()->id());

            // Debug: Check mail configuration
            \Log::info('Mail Configuration:');
            \Log::info(' - MAIL_MAILER: ' . config('mail.mailer'));
            \Log::info(' - MAIL_HOST: ' . config('mail.host'));
            \Log::info(' - MAIL_PORT: ' . config('mail.port'));
            \Log::info(' - MAIL_USERNAME: ' . config('mail.username'));
            \Log::info(' - MAIL_FROM_ADDRESS: ' . config('mail.from.address'));
            \Log::info(' - MAIL_ADMIN: ' . config('mail.admin_email'));

            // Create task
            $task = Task::create([
                'user_id' => auth()->id(),
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'country' => $request->country,
                'comments' => $request->comments,
            ]);

            \Log::info('Task created with ID: ' . $task->id);

            // Handle file uploads
            if ($request->hasFile('files')) {
                $fileCount = count($request->file('files'));
                \Log::info('Files uploaded: ' . $fileCount);

                foreach ($request->file('files') as $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('tasks', 'public');

                        $task->files()->create([
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                        ]);

                        \Log::info('File stored: ' . $file->getClientOriginalName());
                    }
                }
            } else {
                \Log::info('No files uploaded');
            }

            \Log::info('Attempting to send email...');

            // UNCOMMENT THIS TO SEND EMAIL
            Mail::to(config('mail.admin_email'))
                ->send(new TaskSubmitted($task));

            \Log::info('Email send command completed');

            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully!'
            ]);
        } catch (\Exception $e) {
            \Log::error('=== TASK SUBMISSION FAILED ===');
            \Log::error('Error: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            \Log::error('Trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error submitting application. Please try again.',
                'debug_error' => $e->getMessage()
            ], 500);
        }
    }
}
