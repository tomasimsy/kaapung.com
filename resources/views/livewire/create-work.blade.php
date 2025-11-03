<div class="">
    <div class="container bg-light">
        {{--<h1 class="py-6">Create Work</h1>
         <form action="/upload" method="POST" enctype="multipart/form-data" class="py-6">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="mb-3">
                            <label for="image{{ $i }}" class="form-label">Image Before {{ $i + 1 }}</label>
                            <input type="file" class="form-control" name="images[]" id="image{{ $i }}">
                        </div>
                    @endfor

                    <hr style="border-bottom: 2px solid #fc771a;">

                    @for ($i = 0; $i < 4; $i++)
                        <div class="mb-3">
                            <label for="image{{ $i }}" class="form-label">Image After {{ $i + 1 }}</label>
                            <input type="file" class="form-control" name="images[]" id="image{{ $i }}">
                        </div>
                    @endfor
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Customer/Business Name</label>
                        <textarea class="form-control" name="customer_name" id="customer_name" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="address_street" class="form-label">Customer Address Street</label>
                        <textarea class="form-control" name="address_street" id="address_street" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="city_state_zip" class="form-label">Customer City, State, Zipcode</label>
                        <textarea class="form-control" name="city_state_zip" id="city_state_zip" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="proposal_date" class="form-label">Proposal Date</label>
                        <input type="date" class="form-control" name="proposal_date" id="proposal_date" required>
                    </div>

                    <hr style="border-bottom: 2px solid #fc771a;">

                    <div class="mb-3">
                        <label for="job_title" class="form-label">Job Title</label>
                        <textarea class="form-control" name="job_title" id="job_title" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="job_description" class="form-label">Job Description (Deficiency)</label>
                        <textarea class="form-control" name="job_description" rows="5" id="job_description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="job_correction" class="form-label">Job Correction (Correction)</label>
                        <textarea class="form-control" name="job_correction" rows="5" id="job_correction" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="estimate" class="form-label">Estimate</label>
                        <input type="number" class="form-control" name="estimate" id="estimate" required>
                    </div>
                    <div class="mb-3">
                        <label for="total_cost" class="form-label">Total Cost</label>
                        <input type="number" class="form-control" name="total_cost" id="total_cost" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form> 
    </div>
--}}

    {{-- //Multple data test  --}}

    <div class="container mt-5 py-4 bg-light">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    
        <form wire:submit.prevent="submit" enctype="multipart/form-data">
            <h1>Create Work</h1>
            <br>
            @foreach ($sets as $index => $set)
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="customer_name_{{ $index }}">Customer/Business Name</label>
                            <input type="text" class="form-control" wire:model="sets.{{ $index }}.customer_name" id="customer_name_{{ $index }}" >
                            @if ($index > 0)
                                <br>
                                <input type="checkbox" wire:click="copyCustomer_name({{ $index }})" id="customer_name_{{ $index }}">
                                <label for="customer_name_{{ $index }}" class="fw-bolder p-2 y-2 bg-secondary">SAME AS ABOVE</label>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="address_street_{{ $index }}">Address Street</label>
                            <input type="text" class="form-control" wire:model="sets.{{ $index }}.address_street" id="address_street_{{ $index }}" >
                        </div>
                        <div class="mb-3">
                            <label for="city_state_zip_{{ $index }}">City State Zip</label>
                            <input type="text" class="form-control" wire:model="sets.{{ $index }}.city_state_zip" id="city_state_zip_{{ $index }}" >
                        </div>
                        <div class="mb-3">
                            <label for="proposal_date_{{ $index }}">Proposal Date</label>
                            <input type="date" class="form-control" wire:model="sets.{{ $index }}.proposal_date" id="proposal_date_{{ $index }}" >
                        </div>
                        <div class="mb-3">
                            <label for="job_title_{{ $index }}">Job Title</label>
                            <input type="text" class="form-control" wire:model="sets.{{ $index }}.job_title" id="job_title_{{ $index }}" >
                        </div>
                        <div class="mb-3">
                            <label for="job_description_{{ $index }}">Job Description</label>
                            <textarea rows="5" class="form-control" wire:model="sets.{{ $index }}.job_description" id="job_description_{{ $index }}" ></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="job_correction_{{ $index }}">Job Correction</label>
                            <textarea class="form-control" wire:model="sets.{{ $index }}.job_correction" id="job_correction_{{ $index }}" ></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="estimate_{{ $index }}">Estimate</label>
                            <input type="number" class="form-control" wire:model="sets.{{ $index }}.estimate" id="estimate_{{ $index }}" >
                        </div>
                        <div class="mb-3">
                            <label for="total_cost_{{ $index }}">Total Cost</label>
                            <input type="number" class="form-control" wire:model="sets.{{ $index }}.total_cost" id="total_cost_{{ $index }}" >
                        </div>
                        {{-- <div class="form-group">
                            <label for="image_1_{{ $index }}">Upload Image 1</label>
                            <input type="file" wire:model="sets.{{ $index }}.image_1" id="image_1_{{ $index }}" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="image_2_{{ $index }}">Upload Image 2</label>
                            <input type="file" wire:model="sets.{{ $index }}.image_2" id="image_2_{{ $index }}" class="form-control">
                        </div> --}}
                        @foreach (range(1, 8) as $i)
                            <div class="form-group">
                                <label for="image_{{ $i }}_{{ $index }}">Upload Image {{ $i }}</label>
                                <input type="file" wire:model="sets.{{ $index }}.image_{{ $i }}" id="image_{{ $i }}_{{ $index }}" class="form-control">
                                
                                @if(isset($sets[$index]['image_'.$i]) && $sets[$index]['image_'.$i])
                                    <img src="{{ $sets[$index]['image_'.$i]->temporaryUrl() }}" width="100" class="mt-2">
                                @endif

                                @error("sets.{$index}.image_{$i}") 
                                    <span class="text-danger">{{ $message }}</span> 
                                @enderror
                            </div>
                        @endforeach
                    </div>
                    {{-- <div class="col-md-6">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="mb-3">
                                <label for="images_{{ $index }}_before_{{ $i }}">Before Image {{ $i + 1 }}</label>
                                <input type="file" class="form-control" wire:model="sets.{{ $index }}.images.before.{{ $i }}" id="images_{{ $index }}_before_{{ $i }}">
                                @error('sets.' . $index . '.images.before.' . $i) <span class="error">{{ $message }}</span> @enderror
                            </div>
                        @endfor
                        @for ($i = 0; $i < 4; $i++)
                            <div class="mb-3">
                                <label for="images_{{ $index }}_after_{{ $i }}">After Image {{ $i + 1 }}</label>
                                <input type="file" class="form-control" wire:model="sets.{{ $index }}.images.after.{{ $i }}" id="images_{{ $index }}_after_{{ $i }}">
                                @error('sets.' . $index . '.images.after.' . $i) <span class="error">{{ $message }}</span> @enderror
                            </div>
                        @endfor
                    </div> --}}
                </div>
                <button type="button" wire:click="removeSet({{ $index }})" class="btn btn-danger mb-3">Remove Set</button>
                <hr>
            @endforeach
            <button type="button" wire:click="addSet" class="btn btn-primary">Add Set</button>
            <button type="submit" class="btn btn-success">Upload</button>
        </form>
    </div>
    
    
    {{-- End //Multple data test  --}}

</div>
