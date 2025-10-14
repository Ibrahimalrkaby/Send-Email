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
            \Log::info('Starting task submission');
            \Log::info('User ID: ' . auth()->id());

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

            // Handle file uploads - Fixed version
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    if ($file && $file->isValid()) {
                        // Store in storage/app/public/tasks
                        $path = $file->move(public_path('task'), $file);

                        $task->files()->create([
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                        ]);

                        \Log::info('File stored: ' . $file->getClientOriginalName());
                    }
                }
            }

            \Log::info('Skipping email for now');

            // TEMPORARILY COMMENT OUT EMAIL - UNCOMMENT LATER
            // Mail::to(config('mail.admin_email'))
            //     ->send(new TaskSubmitted($task));

            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully! (Email temporarily disabled)'
            ]);
        } catch (\Exception $e) {
            \Log::error('Task submission failed: ' . $e->getMessage());
            \Log::error('Exception trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error submitting application. Please try again.',
                'debug_error' => $e->getMessage()
            ], 500);
        }
    }
}
