<!DOCTYPE html>
<html>
<head>
    <title>PDF with Images</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            text-align: center;
        }
        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    @foreach ($data as $item)
        <div class="container">
            <h1>{{ $item->title }}</h1>
            <p>Customer NameXX: {{ $item->customer_name }}</p>
            <img src="{{ asset('storage/images/' . $item->image_1) }}" alt="Image 1">
            <img src="{{ asset('storage/images/' . $item->image_2) }}" alt="Image 2">
            <img src="{{ asset('storage/images/' . $item->image_3) }}" alt="Image 3">
            <img src="{{ asset('storage/images/' . $item->image_4) }}" alt="Image 4">
            <img src="{{ asset('storage/images/' . $item->image_5) }}" alt="Image 5">
            <img src="{{ asset('storage/images/' . $item->image_6) }}" alt="Image 6">
            <img src="{{ asset('storage/images/' . $item->image_7) }}" alt="Image 7">
            <img src="{{ asset('storage/images/' . $item->image_8) }}" alt="Image 8">
            <p>Job Description: {{ $item->job_description }}</p>
            <p>Job Correction: {{ $item->job_correction }}</p>
            <p>Address: {{ $item->address_street }}, {{ $item->city_state_zip }}</p>
            <p>Proposal Date: {{ $item->proposal_date }}</p>
            <p>Job Title: {{ $item->job_title }}</p>
            <p>Estimate: {{ $item->estimate }}</p>
            <p>Total Cost: {{ $item->total }}</p>
        </div>
    @endforeach
</body>
</html>
