<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="license" href="https://www.opensource.org/licenses/mit-license/">
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <style>
         html, body {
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
        .columnA, .columnB, .body-columnA, .body-columnB {
            display: table-cell;
            vertical-align: top;
        }
        .columnA, .body-columnA {
            width: 50%;
            text-align: left;
            /* background-color: rgb(0, 255, 149); */

        }

        .columnA{
            text-align: left;
            text-transform: capitalize;
            /* line-height: 1.5px; */
        }
        .columnB{
            text-transform: capitalize;
            text-align: right;
            line-height: 4px;
        }
        .columnB, .body-columnB {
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
        table, th, td {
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

        .signature-line, .date-line {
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
        }
        .after {
            position: relative;
            left: -60px;
            align:left;
            top: 350px;
        }

        .agreement{
            text-align: center;
        }

        .agreement p {
            text-align: left;
        }

        a{
            text-decoration: none;
        }

      
    </style>
</head>
<body>
    <div class="container">
        {{$slot}}
    </div>
 

    <script>
        // Hide the success message after 5 seconds
        setTimeout(function() {
            var successMessage = document.getElementById('success-message');
            if (successMessage) {
                successMessage.style.display = 'none';
            }
        }, 3000);
    </script>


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
