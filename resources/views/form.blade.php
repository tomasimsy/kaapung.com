<x-app-layout>

    <!-- resources/views/form.blade.php -->
<!-- resources/views/form.blade.php -->
AA
<form action="{{ route('submit.form', ['id' => $data['id']]) }}" method="POST">
    @csrf
    <input type="text" name="id" value="{{ $data['id'] }}">
    <input type="text" name="file_number" value="{{ $data['file_number'] }}">
    <input type="text" name="customer_name" value="{{ $data['customer_name'] }}">
    <input type="text" name="job_title" value="{{ $data['job_title'] }}">
    <input type="date" name="proposal_date" value="{{ $data['proposal_date'] }}">
    <!-- Add more fields as needed -->
    <button type="submit">Submit</button>
</form>




</x-app-layout>
