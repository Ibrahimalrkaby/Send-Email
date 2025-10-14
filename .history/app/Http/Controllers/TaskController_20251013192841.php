<?php

namespace App\Http\Controllers;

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

            // Handle file uploads
            if ($request->hasFile('files') && $request->file('files')) {
                foreach ($request->file('files') as $file) {
                    if ($file) {
                        $path = $file->store('task', 'public');

                        $task->files()->create([
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                        ]);
                    }
                }
            }

            // dd($task);

            // Send email with PDF and attachments
            Mail::to(config('mail.admin_email'))
                ->send(new TaskSubmitted($task));

            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error submitting application. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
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
