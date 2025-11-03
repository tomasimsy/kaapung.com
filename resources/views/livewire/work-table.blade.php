<div class="bg-light p-6 table-responsive" style="max-height: 600px; overflow-y: auto;">
    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th scope="col">Contract #</th>
                <th>PDF All</th>
                <th scope="col">Customer</th>
                <th scope="col">Job Title</th>
                <th scope="col">Total Cost</th>
                <th scope="col">Date</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody class="text-capitalize">
            @foreach ($images as $image)
                <tr id="row-{{ $image->id }}">
                    <td><a
                            href="{{ route('file_number', ['file_number' => $image->file_number]) }}">{{ $image->file_number }}</a>
                    </td>
                    <td><a href="{{ url('/generate-pdf/' . $image->file_number) }}" target="blank">PDF</a></td>
                    <td>{{ $image->customer_name }}</td>
                    <td>{{ $image->job_title }}</td>
                    <td>${{ number_format($image->total_cost, 2) }}</td>
                    <td>{{ $image->proposal_date }}</td>
                    <td>
                        <a target="_blank" class="btn btn-primary btn-a"
                            href="{{ route('edit', ['id' => $image->id]) }}">Edit</a>
                        {{-- <a target="_blank" class="btn btn-secondary btn-sm" --}}
                            {{-- href="{{ route('show', ['id' => $image->id]) }}">PDF</a> --}}
                        <a target="_blank" class="btn btn-secondary btn-sm"
                            href="{{ url('/view-pdf/' . $image->file_number) }}">Sign</a>
                            <form action="{{ route('destroy', $image->id) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this item?');">
                              @csrf
                              @method('DELETE')
                          
                              <!-- Change the <a> tag to a <button> tag -->
                              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                          </form>
                    </td>
                    <!-- Payment Status Checkbox -->
                    <td>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                wire:click="updatePaymentReceived({{ $image->id }}, {{ $image->payment_received ? 0 : 1 }})"
                                {{ $image->payment_received ? 'checked' : '' }}
                                id="payment-status-{{ $image->id }}" />
                            <label class="form-check-label" for="payment-status-{{ $image->id }}">
                                {{ $image->payment_received ? 'Paid' : 'Not Paid' }}
                            </label>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>



<!-- JavaScript to disable btn when checked -->
<script>
    // This function will be called to disable or enable buttons, links, and radio buttons
    function toggleButtons(rowId) {
        // Check if the checkbox is checked
        var isChecked = document.getElementById('complete-checkbox-' + rowId).checked;

        // 1. Disable buttons (buttons with .btn class)
        var buttons = document.querySelectorAll('#row-' + rowId + ' .btn');
        buttons.forEach(function(button) {
            button.disabled = isChecked; // Disable buttons if checkbox is checked

            // Change class from btn-primary to btn-light
            if (isChecked) {
                button.classList.remove('btn-primary'); // Remove btn-primary class
                button.classList.add('btn-light'); // Add btn-light class
            } else {
                button.classList.remove('btn-light'); // Remove btn-light class
                button.classList.add('btn-primary'); // Add btn-primary class back
            }
        });

        // 2. Disable links (a tags in the row)
        var links = document.querySelectorAll('#row-' + rowId + ' a');
        links.forEach(function(link) {
            link.style.pointerEvents = isChecked ? 'none' : 'auto'; // Disable links by disabling pointer events
        });

        // 3. Disable radio buttons (in the same row)
        var radios = document.querySelectorAll('#row-' + rowId + ' input[type="radio"]');
        radios.forEach(function(radio) {
            radio.disabled = isChecked; // Disable radio buttons if checkbox is checked
        });

        // 4. Disable the Delete button (in case you missed the button selector)
        var deleteBtn = document.querySelector('#row-' + rowId + ' .btn-danger');
        if (deleteBtn) {
            deleteBtn.disabled = isChecked; // Disable the delete button if checked
        }
    }

    // Make sure the toggle is triggered after Livewire updates the DOM
    document.addEventListener('livewire:load', function() {
        // After Livewire updates the DOM, call this function for each row
        @foreach ($images as $image)
            toggleButtons({{ $image->id }});
        @endforeach
    });

    // Listen for Livewire events in case of updates
    Livewire.on('updateCompleteStatus', rowId => {
        toggleButtons(rowId); // Reapply the toggling logic after Livewire updates the checkbox state
    });
</script>
