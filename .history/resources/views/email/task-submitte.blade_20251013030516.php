{{-- resources/views/emails/task-submitted.blade.php --}}

<!DOCTYPE html>
<html>
<head>
    <title>New task Submitted</title>
</head>
<body>
    <h2>New task Submitted</h2>

    <p><strong>Applicant Name:</strong> {{ $task->user->name }}</p>
    <p><strong>Contact Email:</strong> {{ $task->contact_email }}</p>
    <p><strong>Contact Phone:</strong> {{ $task->contact_phone }}</p>
    <p><strong>Date of Birth:</strong> {{ $task->date_of_birth->format('F j, Y') }}</p>
    <p><strong>Gender:</strong> {{ ucfirst($task->gender) }}</p>
    <p><strong>Country:</strong> {{ $task->country }}</p>

    @if($task->comments)
    <p><strong>Comments:</strong></p>
    <p>{{ $task->comments }}</p>
    @endif

    <p><strong>Number of Files Attached:</strong> {{ $task->files->count() }}</p>

    <hr>
    <p>This email was sent from {{ config('app.name') }}</p>
</body>
</html>
