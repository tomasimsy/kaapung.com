<!-- resources/views/livewire/editable-table.blade.php -->
<div class="bg-light p-6 table-responsive" style="max-height: 600px; overflow-y: auto;">
    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th scope="col">ID #</th>
                <th scope="col">Contract #</th>
                <th scope="col">Customer</th>
                {{-- <th scope="col">Job Title</th>
                <th scope="col">Description</th>
                <th scope="col">Correction</th> --}}
                <th scope="col">Estimate</th>
                <th scope="col">Total Cost</th>
                <th scope="col">Proposal Date</th>
            </tr>
        </thead>
        <tbody class="text-capitalize">
            @foreach ($images as $image)
                <tr>
                    <td contenteditable="false" >{{ $image->id }}</td>

                    <td contenteditable="false" onblur="updateCell({{ $image->id }}, 'file_number', this.innerText)">{{ $image->file_number }}</td>
                      <td>
                        <input type="text" value="{{ $image->customer_name }}" wire:blur="updateImage({{ $image->id }}, 'customer_name', $event.target.value)">
                    </td>
                                        
                   {{-- <td>
                        <input type="text" value="{{ $image->job_title }}" wire:blur="updateImage({{ $image->id }}, 'job_title', $event.target.value)">
                    </td>
                    <td>
                        <textarea wire:blur="updateImage({{ $image->id }}, 'job_description', $event.target.value)">{{ $image->job_description }}</textarea>
                    </td>
                     <td>
                        <textarea wire:blur="updateImage({{ $image->id }}, 'job_correction', $event.target.value)">{{ $image->job_correction }}</textarea>
                    </td> --}}
                    <td>
                        <input type="number" value="{{ $image->estimate }}" wire:change="updateImage({{ $image->id }}, 'estimate', $event.target.value)">
                    </td>
                    <td>
                        <input type="number" value="{{ $image->total_cost }}" wire:change="updateImage({{ $image->id }}, 'total_cost', $event.target.value)">
                    </td>
                    <td>
                        <input type="date" value="{{ $image->proposal_date }}" wire:change="updateImage({{ $image->id }}, 'proposal_date', $event.target.value)">
                    </td>
                    <td>
                        <a target="_blank" class="btn btn-primary btn-sm" href="{{ route('edit', ['id' => $image->id]) }}">Edit</a>
                        <a target="_blank" class="btn btn-secondary btn-sm" href="{{ route('show', ['id' => $image->id]) }}">PDF</a>
                        {{-- <a target="_blank" class="btn btn-secondary btn-sm" href="{{ $image->temporary_link }}">Sign</a> --}}
                        <form action="{{ route('destroy', $image->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this item?');">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" class="btn btn-danger btn-sm">Delete</x-button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

 