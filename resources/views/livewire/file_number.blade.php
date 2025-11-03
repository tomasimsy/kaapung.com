<table class="table-auto w-full">
    <thead>
        <tr>
            <th>File Number</th>
            <th>Customer</th>
            <th>Job Title</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($images as $file)
            <tr>
                <td>{{ $file->file_number }}</td>
                <td>{{ $file->customer_name }}</td>
                <td>{{ $file->job_title }}</td>
                <td>{{ $file->date }}</td>
                <td>
                    <a href="{{ route('file-number.show', $file->file_number) }}" class="btn btn-primary">View</a>
                    <a href="{{ route('edit', $file->id) }}" class="btn btn-secondary">Edit</a>
                    <form action="{{ route('destroy', $file->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" class="btn btn-danger">Delete</x-button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

