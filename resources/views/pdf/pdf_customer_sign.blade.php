<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice Customer Sign</title>
    <link rel="stylesheet" href="style.css">
    <link rel="license" href="https://www.opensource.org/licenses/mit-license/">
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <style>
        body {
            height: 100%;
            margin-top: 10px;
            padding: 20px 0 0 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content {
            width: 8.5in;
            /* Set width to 8.5 inches */
            background-color: #f0f0f0;
            /* Add a background color for visibility */
            padding: 20px;
            /* Optional: Add padding for content spacing */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            /* Optional: Add shadow for depth */
            border: 1px solid #ddd;
            /* Optional: Add border for clarity */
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
            width: 8.5in;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            text-align: center;
            position: absolute;
            bottom: 0;
        }

        .signature-line,
        .date-line {
            width: 40%;
            border-bottom: 1px solid black;
            margin-top: 10px;
            text-align: left;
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
            padding-bottom: 60px;
        }

        .agreement p {
            text-align: left;
        }

        a {
            text-decoration: none;
            color: black;
        }

        .title {
            text-align: center;
        }

        /* Modal styles */
        
        .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      justify-content: center;
      align-items: center;
            }

            .modal-content {
            background-color: #eeeee4;
            padding: 20px;
            border: 1px solid #888;
            width: 8.5in; /* Paper size width */
            height: 200px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Optional: Add shadow for depth */
            display: flex;
            flex-direction: column;
            align-items: center;
            }

            .signature-pad {
            /* Make signature pad fill the width of the modal content */
            height: 300px; /* Adjust the height as needed */
            border: 2px solid #000;
            background-color: #063970;
            }

        

                .close {
                    color: #aaa;
                    font-size: 28px;
                    font-weight: bold;
                    position: absolute;
                    top: 10px;
                    right: 25px;
                }

                .close:hover,
                .close:focus {
                    color: black;
                    text-decoration: none;
                    cursor: pointer;
                }

                #openModalBtn{
                    font-size: 18px;
                    padding: 20px;
                    background-color: #063970;
                    color:white;
                    border:#154c79;
                    font-weight: 700;
                }

                button {
                    display: block;
                    margin-top: 10px;
                    padding: 10px;
                }

            .signature-btn {
                background-color: #063970; /* Green background */
                border: none;
                color: white; /* White text */
                padding: 10px 20px; Padding
                text-align: center;
                text-decoration: none; /* Remove underline */
                /* display: inline-block; */
                font-size: 16px;
                /* margin: 4px 2px; */
                cursor: pointer; /* Pointer cursor on hover */
                border-radius: 12px; /* Rounded corners */
                transition: background-color 0.3s ease; /* Smooth transition */
            }

            .signature-btn:hover {
                background-color: #1e5b8d; /* Darker green on hover */
            }
                /* EFnd Modal styles */
            .save-signature-btn {
                margin-left: 140px;
                text-align: center;
                width: 150px;
            }


    </style>
</head>

<body>
    <div class="content">
        @foreach ($data as $images)
            <h2 class="title"><a href="{{ route('table') }}">Work Orders</a></h2>
            <div class="header">
                <div class="columnA">
                    <strong>Customer Information</strong><br>
                    <strong>{{ $images->customer_name }}</strong><br>
                    {{ $images->address_street }}<br>
                    {{ $images->city_state_zip }}<br>
                    Date proposal: {{ $images->proposal_date }} <br>
                    Contract #: {{ $images->file_number }} <br>
                    ID #: {{ $images->id }}
                    </p>
                    {{-- Contract #: <a href="{{ route('file_number', ['file_number' => $images->file_number]) }}">{{ $images->file_number }}</a></p> --}}
                    {{-- ID #: {{ $images->id }}</p> --}}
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
                        <strong>Total: ${{ number_format($images->total, 2) }}</strong>
                    </div>
                </div>
            </div>

            <div class="footer">
                {{-- <div class="signature-line">Signature</div>
            <div class="date-line">Date</div> --}}
                <div class="signa ture-line" style="text-align: center">One Square Roof LLC</div>

            </div>
            <div class="page-break"></div>
        @endforeach


        <div class="container">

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
                <div class="signature-line"><strong>Total Cost: ${{ number_format($images->total, 2) }}</strong></div>
                <br>

                <div class="container">
                    <div class="signature-date-container"
                        style="display: flex; align-items: flex-start; justify-content: space-between; width: 100%; max-width: 900px; margin-top: 10px;">
                        <div class="signature" style="position: relative; width: 100%; max-width: 600px;">
                            @if (!empty($images->signature_path))
                                <img id="signature-img" src="{{ Storage::url($images->signature_path) }}"
                                    alt="Signature" style="width: 48%; height: 80px; display: block; ">
                                    <p for="signature line" class="signature-line">Signature</p>
                                    <br>
                                    <br>
                                    <p for="signature line" class="signature-line">Date: {{$images->signature_date}}</p>
                                    
                            @else
                            <button id="openModalBtn" class="signature-btn">Click Here to Sign</button>

                            @endif
                        </div>
                    </div>
                </div>

                <!-- Modal structure -->
                <div id="signatureModal" class="modal">
                    <div class="modal-content">
                        <div class="container">
                            <div class="signature-date-container"
                                style="display: flex; align-items: flex-start; justify-content: space-between; width: 100%; max-width: 900px; margin-top: 10px;">
                                <div class="signature" style="position: relative; width: 100%; max-width: 600px; ">
                                    <canvas id="signature-pad" class="signature-pad"
                                        style="position: relative; top: 0; left: 0; width:350px; height: 140px; border-bottom: solid; background-color:#f6fbff;"></canvas>

                                    <form id="signature-form"
                                        action="{{ route('saveSignature', ['id' => $images->id]) }}" method="POST"
                                        style="position: absolute; bottom: 0px; left: 60%; transform: translateX(-50%);">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="signature" id="signature">
                                        <button type="submit" class="signature-btn save-signature-btn">Save Signature</button>
                                    </form>
                                    <br>
                                    <button id="clear-signature"  class="signature-btn">Clear Signature</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span id="closeModalBtn" class="close">&times;</span>
                </div>

                </aside>

                <!-- JavaScript for Modal Behavior and Signature Pad -->
                <script src="https://cdn.jsdelivr.net/npm/signature_pad"></script>

                <script>
                    // Hide the success message after 5 seconds
                    setTimeout(function() {
                        var successMessage = document.getElementById('success-message');
                        if (successMessage) {
                            successMessage.style.display = 'none';
                        }
                    }, 3000);
                </script>

                <!-- //Save and draw signature pad form without Modal -->
                {{-- <script>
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
                </script> --}}

                <script>
                    // Get the modal
                    var modal = document.getElementById("signatureModal");
                    var openModalBtn = document.getElementById("openModalBtn");
                    var closeModalBtn = document.getElementById("closeModalBtn");
                
                    // Get the canvas for the signature pad
                    var canvas = document.getElementById("signature-pad");
                    var signaturePad;
                
                    // When the user clicks the button, open the modal
                    openModalBtn.onclick = function() {
                        modal.style.display = "flex";
                        
                        // Initialize Signature Pad when modal is opened
                        signaturePad = new SignaturePad(canvas);
                        signaturePad.penColor = "#063970"; // Change the pen color to blue
                        
                        // Get the current date and set it
                        var today = new Date();
                        var date = (today.getMonth() + 1).toString().padStart(2, '0') + '-' + today.getDate().toString()
                            .padStart(2, '0') + '-' + today.getFullYear();
                        document.getElementById('current-date').innerText = 'Date: ' + date;
                
                        // Hide the signature form if an image already exists
                        var img = document.getElementById('signature-img');
                        var form = document.getElementById('signature-form');
                        if (img.src && img.src !== window.location.href) {
                            form.style.display = 'none';
                            canvas.style.pointerEvents = 'none'; // Disable canvas interactions
                        }
                    }
                
                    // When the user clicks on <span> (x), close the modal
                    closeModalBtn.onclick = function() {
                        modal.style.display = "none";
                        // Clear signature when modal closes
                        if (signaturePad && !signaturePad.isEmpty()) {
                            signaturePad.clear();
                        }
                    }
                
                    // When the user clicks anywhere outside the modal, close it
                    window.onclick = function(event) {
                        if (event.target == modal) {
                            modal.style.display = "none";
                            // Clear signature when modal closes
                            if (signaturePad && !signaturePad.isEmpty()) {
                                signaturePad.clear();
                            }
                        }
                    }
                
                    // Clear the signature pad when the clear button is clicked
                    document.getElementById("clear-signature").addEventListener("click", function() {
                        signaturePad.clear();
                    });
                
                    // Handle form submission
                    document.querySelector('form').addEventListener('submit', function(e) {
                        if (signaturePad.isEmpty()) {
                            alert('Please provide a signature.');
                            e.preventDefault(); // Prevent form submission if signature is empty
                        } else {
                            // Store the signature data in the hidden input field as base64
                            var signatureData = signaturePad.toDataURL();
                            document.getElementById('signature').value = signatureData;
                        }
                    });
                </script>
                
            </div>
        </div>

</body>

</html>
