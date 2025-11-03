
<div class="container">
    <h1>Sign the Image</h1>
    <form action="{{ route('saveSignature', ['id' => $images->id]) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="signature">Signature</label>
            <input type="text" name="signature" id="signature" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Signature</button>
    </form>
</div>


@if (!empty($signaturePath))

    <img src="{{ $signaturePath }}" alt="Signature" style="max-width: 100%; height: auto;">
@endif
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var canvas = document.getElementById('signature-pad');
        var signaturePad = new SignaturePad(canvas);

        document.querySelector('form').addEventListener('submit', function () {
            if (signaturePad.isEmpty()) {
                alert('Please provide a signature.');
                return false;
            }

            var signatureData = signaturePad.toDataURL();
            document.getElementById('signature').value = signatureData;
        });
    });
</script>
