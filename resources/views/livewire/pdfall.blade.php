@foreach ($data as $item)
    <div class="container">
        <h1>{{ $item->title }}</h1>
        <p>Customer Name: {{ $item->customer_name }}</p>
        @if ($item->image_1) <img src="{{ $item->image_1 }}" alt="Image 1"> @endif
        @if ($item->image_2) <img src="{{ $item->image_2 }}" alt="Image 2"> @endif
        @if ($item->image_3) <img src="{{ $item->image_3 }}" alt="Image 3"> @endif
        @if ($item->image_4) <img src="{{ $item->image_4 }}" alt="Image 4"> @endif
        @if ($item->image_5) <img src="{{ $item->image_5 }}" alt="Image 5"> @endif
        @if ($item->image_6) <img src="{{ $item->image_6 }}" alt="Image 6"> @endif
        @if ($item->image_7) <img src="{{ $item->image_7 }}" alt="Image 7"> @endif
        @if ($item->image_8) <img src="{{ $item->image_8 }}" alt="Image 8"> @endif
        <p>Job Description: {{ $item->job_description }}</p>
        <p>Job Correction: {{ $item->job_correction }}</p>
        <p>Address: {{ $item->address_street }}, {{ $item->city_state_zip }}</p>
        <p>Proposal Date: {{ $item->proposal_date }}</p>
        <p>Job Title: {{ $item->job_title }}</p>
        <p>Estimate: {{ $item->estimate }}</p>
        <p>Total Cost: ${{ number_format($item->total, 2) }}</p>
    </div>
@endforeach