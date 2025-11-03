<x-app-layout>
 <!-- form.blade.php -->
<form action="{{ route('submit.form') }}" method="POST">
    @csrf
    <!-- Use the data to populate your form fields -->
    <input type="text" name="name" value="{{ $data['customer_name'] }}">
    {{-- <input type="email" name="email" value="{{ $data['email'] }}"> --}}
    <!-- Add more fields as needed -->
    <button type="submit">Submit</button>
</form>

</x-app-layout>
