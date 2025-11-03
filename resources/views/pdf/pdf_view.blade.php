<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>View PDF</title>
    {{-- <link rel="stylesheet" href="style.css"> --}}
    <link rel="license" href="https://www.opensource.org/licenses/mit-license/">
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <style>
        html,
        body {
            height: 100%;
            display: flex;
            flex-direction: column;
            margin: 10;
        }

        .header {
            display: table;
            width: 100%;
            border-bottom: 1px solid #b6b6b6;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-transform: capitalize;
            /* background-color: rgb(34, 139, 113); */
        }

        .title{
            text-align: center;
        }

        .columnA,
        .columnB,
        .body-columnA,
        .body-columnB {
            display: table-cell;
            vertical-align: top;
        }

        .columnA,
        .body-columnA {
            width: 50%;
            text-align: left;
            /* background-color: rgb(0, 255, 149); */

        }

        .columnA {
            text-align: left;
            text-transform: capitalize;
            /* line-height: 1.5px; */
        }

        .columnB {
            text-transform: capitalize;
            text-align: right;
            line-height: 4px;
        }

        .columnB,
        .body-columnB {
            width: 50%;
            /* background-color: rgb(173, 163, 68); */
        }

        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .body-content {
            display: table;
            width: 100%;
            flex: 1;
            /* background-color: rgb(96, 219, 168); */
        }

        .body-columnB {
            padding-left: 10px;
        }

        table {
            width: 100%;
            /* border-collapse: collapse; */
        }

        table,
        th,
        td {
            border: none;
            padding: 0px;
        }

        img {
            max-width: 200px;
            max-height: 150px;
            object-fit: contain;
        }

        .footer {
            width: 100%;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            text-align: center;
            position: absolute;
            bottom: 0;
        }



        .page-break {
            page-break-after: always;
        }

        
        .before {
            position: relative;
            left: -10px;
            padding: 5px;
            background-color: #fdad00;
            color:#000;
        }

        .after {
            position: relative;
            left: -65px;
            align: left;
            top: 350px;
            background-color: #fdad00;
            color:#000;
            padding: 5px;

        }

        .agreement {
            text-align: center;
        }

        .agreement p {
            text-align: left;
        }

        a{
            text-decoration: none;
            color: black;
        }
 

        .signature-container {
            position: relative; /* Make the container a reference point for absolute positioning */
            left: 0px;
            display: inline-block; /* Keeps the container size wrapped around content */
            text-align: left; /* Align the content to the left */
             width: 100%;
        }

        .signature-img {
            position: absolute; /* Position the signature image on top */
            top: 30; /* Align the image to the top of the container */
            left: 0; /* Align the image to the left of the container */
            max-width: 80%; /* Optional: Make the image a reasonable size */
            max-height: 80px; /* Optional: Limit the height of the image */
        }

        .signature-line {
            margin-top: 30px; /* Adjust based on the size of your image */
            border-top: 2px solid black; /* Create the signature line */
            width: 30%; /* Make the line span the full width of the container */
            text-align: center; /* Optionally center the "Signature" text */
            padding-top: 5px; /* Space between the line and text */
        }

        .signature-date {
            position: relative;
             top: 10; /* Align the image to the top of the container */
            left: 50; /* Align the image to the left of the container */
            max-width: 80%; /* Optional: Make the image a reasonable size */
            max-height: 80px; /* Optional: Limit the height of the image */
            text-align: center;
        }

        .total-line-label{
            border-bottom: 1px black;
            border-top: 2px solid black; /* Create the signature line */
            width: 30%; /* Make the line span the full width of the container */
            margin-top: 2px;
        }
        .signature-link{
            padding: 10px;
            background-color:#063970;
            color: white;
            margin-top: 20px;
            border-radius: 10px;
        }
        .signature-link:hover{
            background-color: #1560af;
        }


    </style>
</head>

<body>
    @foreach ($data as $images)
    <h4 class="title"><a href="{{ route('table')}}">Work Orders</a></h4>
        <div class="header">
            <div class="columnA">
                <strong>{{ $images->customer_name }}</strong><br>
                {{ $images->address_street }}<br>
                {{ $images->city_state_zip }}<br>
                Date proposal: {{ $images->proposal_date }}
                Contract #: {{ $images->file_number }}
                ID #: {{ $images->id }}
            </div>

            <div class="columnB">
                <strong><a href="{{ route('home') }}">One Square Roofing LLC</a></strong>
                <p>Khanh: (336) 450-6140<br></p>
                <p>Yeremy: (704) 953-3869</p>
                <p>OneSquareRoof@gmail.com</p>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="body-content">
                <div class="body-columnA">
                    <span class="before">Before</span>
                    <span class="after">After</span>
                    <table>
                        <tr>
                            <td>
                                @if ($images->image_1)
                                    <img src="{{ $images->image_1 }}" alt="Image 1">
                                @endif
                            </td>
                            <td>
                                @if ($images->image_2)
                                    <img src="{{ $images->image_2 }}" alt="Image 1">
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>
                                @if ($images->image_3)
                                    <img src="{{ $images->image_3 }}" alt="Image 1">
                                @endif
                            </td>
                            <td>
                                @if ($images->image_4)
                                    <img src="{{ $images->image_4 }}" alt="Image 1">
                                @endif
                            </td>
                        <tr>
                            <td>
                                @if ($images->image_5)
                                    <img src="{{ $images->image_5 }}" alt="Image 1">
                                @endif
                            </td>
                            <td>
                                @if ($images->image_6)
                                    <img src="{{ $images->image_6 }}" alt="Image 1">
                                @endif
                            </td>

                        </tr>
                        <tr>
                            <td>
                                @if ($images->image_7)
                                    <img src="{{ $images->image_7 }}" alt="Image 1">
                                @endif
                            </td>
                            <td>
                                @if ($images->image_8)
                                    <img src="{{ $images->image_8 }}" alt="Image 1">
                                @endif
                            </td>

                        </tr>
                    </table>
                </div>
                <div class="body-columnB">
                    <strong>Job Description</strong>
                    <p>
                    <p>{{ $images->job_description }} </p>
                    </p>
                    <strong>Job Correction</strong>
                    <p>
                        {{ $images->job_correction }}
                    </p>
                    <br>
                    <br>
                    <strong>Estimate: ${{ number_format($images->estimate, 2) }}</strong>
                    <br>
                    <br>
                    <strong>Total: ${{ number_format($images->total_cost, 2) }}</strong>
                </div>
            </div>
        </div>

        <div class="footer">
             <div class="signa ture-line" style="text-align: center">One Square Roof LLC</div>
        </div>
        <div class="page-break"></div>
    @endforeach


    <div class="container">
        <div class="header">
            <div class="columnA">
                <strong>{{ $data->first()->customer_name }}</strong><br>
                {{ $data->first()->address_street }}<br>
                {{ $images->city_state_zip }}<br>
                Date proposal: {{ $data->first()->proposal_date }}
                </p>
                {{-- Contract #: <a href="{{ route('file_number', ['file_number' => $images->file_number]) }}">{{ $images->file_number }}</a></p> --}}
                ID #: {{ $data->first()->id }}</p>
                {{-- ID #: {{ $data->file_number }}</p> --}}
            </div>

            <div class="columnB">
                <strong><a href="{{ route('home') }}">One Square Roofing LLC</a></strong>
                <p>Khanh: (336) 450-6140<br></p>
                <p>Yeremy (704) 953-3869</p>
                <p>OneSquareRoof@gmail.com</p>
            </div>
        </div>
        <div class="agreement">
            <br>
            <br>
            <br>
            <h4>Verify</h4>
            <p>This total reflects the cost if the proposal is approved in its entirety. If not approving all listed
                items,
                please enter a check mark in the corresponding boxes and manually fill in the total dollar amount on
                this line.
            </p>
            <br>
            <br>
            <h4>Term and Condition</h4>
            <p> By engaging OneSquare Roofing LLC for commercial roof repair
                services, you agree to the following terms: All repairs performed by OneSquare Roofing
                LLC come with a one-year warranty covering workmanship and materials, provided any
                issues are reported promptly and are not caused by external factors, misuse, or neglect.
                Payment for services rendered is due within 30 days of receiving the invoice. No deposit
                is required prior to the commencement of work. OneSquare Roofing LLC reserves the
                right to pursue late payments, including applying interest charges or initiating collection
                efforts, for invoices not settled within the agreed 30-day period. By proceeding with our
                services, you acknowledge and accept these terms.
            </p>
            <br>
            <br>
            <br>
            <br>
            <br>
                  
             <br>
             <br>
            <br>
            <br>
            <div class="signature-container">
                <div class="">
                    <strong>Total: ${{ number_format($images->total_cost, 2) }}</strong>
                    <div class="total-line-label"> </div>
                </div>
                <br>
                <br>
                <br>
               <br>
                 <!-- Signature Line -->
                <div class="signature-line">
                     <img src="{{ asset('storage/' . $images->signature_path) }}" alt="Signature" class="signature-img">
                    <div class="line-label">Signature</div>
                    @if (!empty($images->signature_path))
                    <img src="{{ asset('storage/' . $images->signature_path) }}" alt="Signature" class="signature-img">
                    @else
                        <a target="_blank" class="signature-link" href="{{ url('/view-pdf/' . $images->file_number) }}">Click Here to Sign</a>

                    @endif
                </div>
                <br>
                <br>
                <!-- Date Line -->
                <p class="signature-date">{{$images->signature_date}}</p>
                <div class="signature-line">
                    <div class="line-label">Date</div>
                </div>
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

</body>

</html>
