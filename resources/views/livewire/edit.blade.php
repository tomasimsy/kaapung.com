<div class="container bg-light">
    <div class="text-primary bg-secondary p-2">
        <h1 class="py-6">Edit Record</h1>
        <p>ID #: {{$images->id}}</p>
        <p>Contract #: <a href="{{ route('file_number', ['file_number' => $images->file_number]) }}">{{ $images->file_number }}</a> </p>
    </div>
    <div class="p-2">
        <form action="{{ route('update', ['id' => $images->id]) }}" method="POST" enctype="multipart/form-data" class="py-6">
            @csrf
            @method('PUT')
    
            <div class="row">
                <div class="col-md-6">
                    @for ($i = 0; $i < 8; $i++)
                    <div class="mb-3">
                        <label for="newImages_{{ $i }}" class="form-label">Image {{ $i + 1 }}</label>
                        <input type="file" name="image_{{ $i + 1 }}" class="form-control">
                
                        @if(isset($images["image_" . ($i + 1)]))
                            <img src="{{ asset('storage/images/' . $images["image_" . ($i + 1)]) }}" alt="Image {{ $i + 1 }}" width="100">
                        @endif
                    </div>
                @endfor
                    <hr style="border-bottom: 4px solid #063147;">
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $images->customer_name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="address_street" class="form-label">Address Street</label>
                        <input type="text" name="address_street" class="form-control" value="{{ old('address_street', $images->address_street) }} " required>
                    </div>
                    <div class="mb-3">
                        <label for="city_state_zip" class="form-label">City, State, Zip</label>
                        <input type="text" name="city_state_zip" class="form-control" value="{{ old('city_state_zip', $images->city_state_zip) }} " required>
                    </div>
                    <div class="mb-3">
                        <label for="proposal_date" class="form-label">Proposal Date</label>
                        <input type="date" name="proposal_date" class="form-control" value="{{ old('proposal_date', $images->proposal_date) }} " required>
                    </div>
    
                    <hr style="border-bottom: 4px solid #063147;">
    
                    <div class="mb-3">
                        <label for="job_title" class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $images->job_title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="job_description" class="form-label">Job Description</label>
                        <textarea name="job_description" rows="10" class="form-control" required>{{ old('job_description', $images->job_description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="job_correction" class="form-label">Job Correction</label>
                        <textarea name="job_correction" rows="10" class="form-control" required>{{ old('job_correction', $images->job_correction) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="estimate" class="form-label">Estimate</label>
                        <input type="number" name="estimate" class="form-control" value="{{ old('estimate', $images->estimate) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="total_cost" class="form-label">Total Cost</label>
                        <input type="number" name="total_cost" class="form-control" value="{{ old('total_cost', $images->total_cost) }}" required>
                    </div> 
                </div>
            </div>
    
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
