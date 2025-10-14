<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Task;
use App\Mail\TaskSubmitted;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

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

            // Debug: Check if user is authenticated
            \Log::info('User ID: ' . auth()->id());

            // Debug: Check request data
            \Log::info('Request data:', $request->all());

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
            $files = $request->file('files');;
            if ($files && is_array($files)) {& is_array($files)) {
                foreach ($files as $file) {
                    if ($file) {
                        $path = $file->store('task', 'public');                        $path = $file->store('task', 'public');
                        \Log::info('File stored at: ' . $path); stored at: ' . $path);

                        $task->files()->create([
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),         'file_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),               'mime_type' => $file->getMimeType(),
                        ]);                        ]);
                    }
                }                }
            } elseif ($files) {
                // Handle single file upload (if not using multiple) not using multiple)
                $path = $files->store('task', 'public');blic');
                \Log::info('File stored at: ' . $path);                \Log::info('File stored at: ' . $path);

                $task->files()->create([                $task->files()->create([
                    'file_path' => $path,ath,
                    'file_name' => $files->getClientOriginalName(), $files->getClientOriginalName(),
                    'mime_type' => $files->getMimeType(),
                ]); ]);
            }

            Log::info('Sending email');

            // Send email with PDF and attachmentsd attachments
            Mail::to(config('mail.admin_email'))dmin_email'))
                ->send(new TaskSubmitted($task));

            \Log::info('Email sent successfully');fo('Email sent successfully');

            return response()->json([       return response()->json([
                'success' => true,         'success' => true,
                'message' => 'Application submitted successfully!'ion submitted successfully!'
            ]);     ]);
        } catch (\Exception $e) {
            \Log::error('Task submission failed: ' . $e->getMessage());       \Log::error('Task submission failed: ' . $e->getMessage());
            \Log::error('Exception trace: ' . $e->getTraceAsString());  \Log::error('Exception trace: ' . $e->getTraceAsString());

            return response()->json([            return response()->json([
                'success' => false,         'success' => false,
                'message' => 'Error submitting application. Please try again.',on. Please try again.',
                'debug_error' => $e->getMessage() // Temporary for debugging         'debug_error' => $e->getMessage() // Temporary for debugging
            ], 500);
        }   }
    }
    /****
     * Display the specified resource.     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /****
     * Show the form for editing the specified resource.     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /****
     * Update the specified resource in storage.    * Update the specified resource in storage.
     */     */














}    }        //    {    public function destroy(Task $task)     */     * Remove the specified resource from storage.    /**    }        //    {    public function update(UpdateTaskRequest $request, Task $task)    public function update(UpdateTaskRequest $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
    }
}
