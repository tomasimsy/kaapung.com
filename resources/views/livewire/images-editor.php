<div>
    @if (session('success'))
        <div class="alert alert-success" id="success-message">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    <h1><a href="{{ route('table') }}">Work Orders images-editor-old</a></h1>

    <header class="header" style="margin-top: 1px;font-size:14px;">
        <div class="column" style="text-align: left; ">
            <p>
                <strong>{{ $images->customer_name }}</strong><br>
                {{ $images->address_street }}<br>
                {{ $images->city_state_zip }}<br>
                Date proposal: {{ $images->proposal_date }}
            </p>
            Contract #: {{ $images->file_number }}</p>

        </div>
        <div class="column " style="text-align: right;">
            <p style="font-weight: 900;"><a href="{{ route('home') }}">One Square Roofing LLC</a><br></p>
            <p>Khanh: (336) 450-6140<br></p>
            <p>Yeremy (704) 953-3869</p>
            <p>OneSquareRoof@gmail.com</p>
        </div>
    </header>

    {{-- horizontal line  --}}
    <hr width="100%" size="5" color="#000000">

    {{-- Before Job description Areticle  --}}
    <section class="article" style="height: 600px; overflow-y:hidden; font-size:12px;">
        <div class="column">
            <h2>Before</h2>
            <div class="inner-column">
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_1']) }}" alt="Image 1">
                </div>
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_2']) }}" alt="Image 2">
                </div>
            </div>
            <div class="inner-column">
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_3']) }}" alt="Image 3">
                </div>
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_4']) }}" alt="Image 4">
                </div>
            </div>

            <h2>After</h2>
            <div class="inner-column">
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_5']) }}" alt="Image 5">
                </div>

                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_6']) }}" alt="Image 6">
                </div>
            </div>
            <div class="inner-column">
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_7']) }}" alt="Image 7">
                </div>
                <div class="image-box">
                    <img src="{{ asset('storage/images/' . $images['image_8']) }}" alt="Image 8">
                </div>
            </div>
        </div>
        <div class="column">
            <div class="" style="padding-left:10px; ">
                <h2 style="text-transform:capitalize;">{{ $images->job_title }}</h2>
                <h4>Deficiency</h4>
                <p class="text-area" style="padding-left:10px; font-size:12px;">
                    <pre>{{ $images->job_description }} </pre>
                </p>
                <br>
                <h4>Correction</h4>
                <p class="text-area" style="padding-left:10px; font-size:12px;">
                    <pre>{{ $images->job_correction }} </pre>
                </p>
                <br>
                <br>

                <br>
                <p style="text-align: right; padding-right: 20px; font-weight:900;"><label for="fname">Estimate:
                    </label><strong>${{ $images->estimate }}</strong></p>
                <br>
                <p style="text-align: right; padding-right: 20px; font-weight:900;"><label for="fname">Total Cost:
                    </label><strong>${{ $images->total_cost }}</strong></p>


            </div>

        </div>
    </section>

    <aside>
        <h4 style=" text-align: center;"><span>Additional Notes</span></h4>
        <div style=" font-size: 12px; text-align:center;">
            <p>This total reflects the cost if the proposal is approved in its entirety. If not approving all listed
                items, please enter a check mark in the corresponding boxes and manually fill in the total
                dollar amount on this line.</p>
        </div>
        {{-- Signing pad  --}}

        <div class="container">

            <div class="signature-date-container"
                style="display: flex; align-items: flex-start; justify-content: space-between; width: 100%; max-width: 900px; margin-top: 10px;">
                <div class="signature" style="position: relative; width: 100%; max-width: 600px;">
                    @if (!empty($signaturePath))
                        <img id="signature-img" src="{{ $signaturePath }}" alt="Signature"
                            style="width: 48%; height: 80px; display: block; ">
                    @else
                        <img id="signature-img" src="" alt="Sign here..."
                            style="width: 300; height: 100px; display: block; border-bottom: 1px solid;">
                    @endif

                    <canvas id="signature-pad" class="signature-pad"
                        style=" position: absolute; top: 0; left: 0; width: 50%; height: 100px; border-bottom: solid;"></canvas>

                    <form id="signature-form" action="{{ route('updateTemp', ['id' => $images->id]) }}" method="POST"
                        style="position: absolute; bottom: 0px; left: 60%; transform: translateX(-50%);">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="signature" id="signature">
                        <button type="submit"  >Save Signature</button>
                    </form>
                    <br>
                    <br>
                    <button id="clear-signature">Clear Signature</button>
                </div>
                <div id="current-date" class="date" style="margin-left: 20px;">
                    Date
                </div>
            </div>
        </div>
        <div style="text-align: center; font-size: 12px; line-height: 1.2; margin-top: 20px;">
            <p>Please sign, date, then scan and email or text to:</p>
            <p>Khanh (336) 450-6140</p>
            <p>Yeremy (704) 953-3869</p>
            <p>OneSquareRoof@gmail.com</p>
        </div>
    </aside>

    <script>
        // Hide the success message after 5 seconds
        setTimeout(function() {
            var successMessage = document.getElementById('success-message');
            if (successMessage) {
                successMessage.style.display = 'none';
            }
        }, 3000);
    </script>

        <!-- //Save and draw signature pad -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var canvas = document.getElementById('signature-pad');
            var signaturePad = new SignaturePad(canvas);
            var img = document.getElementById('signature-img');
            var form = document.getElementById('signature-form');
            var clearButton = document.getElementById('clear-signature');

            // Get the current date
            var today = new Date();
            var date = (today.getMonth() + 1).toString().padStart(2, '0') + '-' + today.getDate().toString()
                .padStart(2, '0') + '-' + today.getFullYear();
            document.getElementById('current-date').innerText = 'Date: ' + date;

            if (img.src && img.src !== window.location.href) {
                form.style.display = 'none';
                canvas.style.pointerEvents = 'none'; // Disable canvas interactions
            }

            document.querySelector('form').addEventListener('submit', function() {
                if (signaturePad.isEmpty()) {
                    alert('Please provide a signature.');
                    return false;
                }

                var signatureData = signaturePad.toDataURL();
                document.getElementById('signature').value = signatureData;
            });

            // Clear the signature pad
            clearButton.addEventListener('click', function() {
                signaturePad.clear();
            });
        });
    </script>
</div>
