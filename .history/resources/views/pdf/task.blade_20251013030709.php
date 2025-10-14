{{-- resources/views/pdf/task.blade.php --}}

<!DOCTYPE html>
<html>
<head>
    <title>task Details</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        .label { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="header">
        <h1>task Details</h1>
        <p>Submitted on: {{ $task->created_at->format('F j, Y \a\t g:i A') }}</p>
    </div>

    <table>
        <tr>
            <td class="label">Applicant Name:</td>
            <td>{{ $task->user->name }}</td>
        </tr>
        <tr>
            <td class="label">Contact Email:</td>
            <td>{{ $task->contact_email }}</td>
        </tr>
        <tr>
            <td class="label">Contact Phone:</td>
            <td>{{ $task->contact_phone }}</td>
        </tr>
        <tr>
            <td class="label">Date of Birth:</td>
            <td>{{ $task->date_of_birth->format('F j, Y') }}</td>
        </tr>
        <tr>
            <td class="label">Gender:</td>
            <td>{{ ucfirst($task->gender) }}</td>
        </tr>
        <tr>
            <td class="label">Country:</td>
            <td>{{ $task->country }}</td>
        </tr>
        @if($task->comments)
        <tr>
            <td class="label">Comments:</td>
            <td>{{ $task->comments }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">Attached Files:</td>
            <td>
                @foreach($task->files as $file)
                {{ $file->file_name }}<br>
                @endforeach
            </td>
        </tr>
    </table>
</body>
</html>
