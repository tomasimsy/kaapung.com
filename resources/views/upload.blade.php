<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Images</title>
</head>
<body>
    <form action="/upload" method="POST" enctype="multipart/form-data">
        @csrf
        @for ($i = 0; $i < 2; $i++)
            <div>
                <label for="image{{ $i }}">Image {{ $i + 1 }}</label>
                <input type="file" name="images[]" id="image{{ $i }}"  >
                <label for="description{{ $i }}">Description</label>
                <textarea name="descriptions[]" id="description{{ $i }}" required></textarea>
            </div>
        @endfor
        <button type="submit">Upload</button>
    </form>
</body>
</html>
