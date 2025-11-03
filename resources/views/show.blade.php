<html>

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <link rel="stylesheet" href="style.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> --}}
    <link rel="license" href="https://www.opensource.org/licenses/mit-license/">
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>

    <script src="script.js"></script>

    <style>
        /* reset */

        * {
            border: 0;
            box-sizing: content-box;
            color: inherit;
            font-family: inherit;
            font-size: inherit;
            font-style: inherit;
            font-weight: inherit;
            line-height: inherit;
            list-style: none;
            margin: 0;
            padding: 0;
            text-decoration: none;
            vertical-align: top;
        }

        /* content editable */

        *[contenteditable] {
            border-radius: 0.25em;
            min-width: 1em;
            outline: 0;
        }

        *[contenteditable] {
            cursor: pointer;
        }

        *[contenteditable]:hover,
        *[contenteditable]:focus,
        td:hover *[contenteditable],
        td:focus *[contenteditable],
        img.hover {
            background: #DEF;
            box-shadow: 0 0 1em 0.5em #DEF;
        }

        span[contenteditable] {
            display: inline-block;
        }

        /* heading */

        h1 {
            font: bold 100% sans-serif;
            text-align: center;
            text-transform: uppercase;
        }

        /* table */

        table {
            font-size: 75%;
            table-layout: fixed;
            width: 100%;
        }

        table {
            border-collapse: separate;
            border-spacing: 2px;
        }

        th,
        td {
            border-width: 1px;
            padding: 0.5em;
            position: relative;
            text-align: left;
        }

        th,
        td {
            border-radius: 0.25em;
            border-style: solid;
        }

        th {
            background: #EEE;
            border-color: #BBB;
        }

        td {
            border-color: #DDD;
        }

        /* page */

        html {
            font: 16px/1 'Open Sans', sans-serif;
            overflow: auto;
            padding: 0.5in;
        }

        html {
            background: #999;
            cursor: default;
        }

        body {
            box-sizing: border-box;
            height: 11in;
            margin: 0 auto;
            overflow: hidden;
            padding: 10px;
            width: 8.5in;
        }

        body {
            background: #FFF;
            border-radius: 1px;
            box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
        }

        /* header */

        header {
            /* margin: 0 0 3em; */
            font-size: 14px;
            line-height: 1.3rem;
            text-transform: capitalize;
        }

        header:after {
            clear: both;
            content: "";
            display: table;
        }

        header h1 {
            border-radius: 0.25em;
            color: #FFF;
            margin: 0 0 1em;
            padding: 0.5em 0;
        }

        header address {
            float: left;
            font-size: 75%;
            font-style: normal;
            line-height: 1.25;
            margin: 0 1em 1em 0;
        }

        header address p {
            margin: 0 0 0.25em;
        }

        header span,
        header img {
            display: block;
            float: right;
        }

        header span {
            margin: 0 0 1em 1em;
            max-height: 25%;
            max-width: 60%;
            position: relative;
        }

        header img {
            max-height: 100%;
            max-width: 100%;
        }

        header input {
            cursor: pointer;
            -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
            height: 100%;
            left: 0;
            opacity: 0;
            position: absolute;
            top: 0;
            width: 100%;
        }

        /* article */

        article,
        article address,
        table.meta,
        table.inventory {
            margin: 0 0 m;
        }

        article:after {
            clear: both;
            content: "";
            display: table;
        }

        article h1 {
            clip: rect(0 0 0 0);
            position: absolute;
        }

        article address {
            float: left;
            font-size: 125%;
            font-weight: bold;
        }

        /* table meta & balance */

        table.meta,
        table.balance {
            float: right;
            width: 36%;
        }

        table.meta:after,
        table.balance:after {
            clear: both;
            content: "";
            display: table;
        }

        /* table meta */

        table.meta th {
            width: 40%;
        }

        table.meta td {
            width: 60%;
        }

        /* table items */

        table.inventory {
            clear: both;
            width: 100%;
        }

        table.inventory th {
            font-weight: bold;
            text-align: center;
        }

        table.inventory td:nth-child(1) {
            width: 26%;
        }

        table.inventory td:nth-child(2) {
            width: 38%;
        }

        table.inventory td:nth-child(3) {
            text-align: right;
            width: 12%;
        }

        table.inventory td:nth-child(4) {
            text-align: right;
            width: 12%;
        }

        table.inventory td:nth-child(5) {
            text-align: right;
            width: 12%;
        }

        /* table balance */

        table.balance th,
        table.balance td {
            width: 50%;
        }

        table.balance td {
            text-align: right;
        }

        /* aside */

        aside h1 {
            border: none;
            border-width: 0 0 1px;
            margin: 0 0 1em;
        }

        aside h1 {
            border-color: #999;
            border-bottom-style: solid;
        }

        /* javascript */

        .add,
        .cut {
            border-width: 1px;
            display: block;
            font-size: .8rem;
            padding: 0.25em 0.5em;
            float: left;
            text-align: center;
            width: 0.6em;
        }

        .add,
        .cut {
            background: #9AF;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            background-image: -moz-linear-gradient(#00ADEE 5%, #0078A5 100%);
            background-image: -webkit-linear-gradient(#00ADEE 5%, #0078A5 100%);
            border-radius: 0.5em;
            border-color: #0076A3;
            color: #FFF;
            cursor: pointer;
            font-weight: bold;
            text-shadow: 0 -1px 2px rgba(0, 0, 0, 0.333);
        }

        .add {
            margin: -2.5em 0 0;
        }

        .add:hover {
            background: #00ADEE;
        }

        .cut {
            opacity: 0;
            position: absolute;
            top: 0;
            left: -1.5em;
        }

        .cut {
            -webkit-transition: opacity 100ms ease-in;
        }

        tr:hover .cut {
            opacity: 1;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact;
            }

            html {
                background: none;
                padding: 0;
            }

            body {
                box-shadow: none;
                margin: 0;
            }

            span:empty {
                display: none;
            }

            .add,
            .cut {
                display: none;
            }
        }

        @page {
            margin: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* padding: 10px; */
        }

        .column {
            flex: 1;
        }

        .article {
            display: flex;
        }

        .column {
            flex: 1;
            padding-top: 5px;
            width: 50%;
        }

        .column h2 {
            text-align: center;
            font-weight: 900;
            padding-bottom: 10px;
        }

        .inner-column {
            display: flex;
            flex-direction: row;
            flex: 1;
        }


        .image-box {
            /* border: 1px solid #ccc; */
            padding: 2px;
            margin-bottom: 2px;
            border: none;

            height: 120px;
            width: 100%;
            overflow: hidden;
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;

        }

        .text-area {
            margin-bottom: 10px;
            font-size: 12px;
            padding-left: 10px;
        }

        h4 {
            font-weight: 900;
            margin-bottom: 4px;
            padding-left: 10px;
        }

        h1 {
            padding-top: 10px;
        }

        .cost {
            position: relative;
        }

        .cost .estimate {
            position: absolute;
            bottom: 0;
            right: 0;
            padding-right: 20px;
        }

        .signature-date {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
            padding: 40px;
        }

        /* .signature {
            border-top: 1px solid #000;
            width: 200px;
            text-align: center;
            padding-top: 5px;
        } */

        .date {
            border-bottom: 1px solid #000;
            width: 200px;
            text-align: center;
            padding-top: 60px;
        }

        hr {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
            color: #fff;
            background-color: #5cb85c;
            border-color: #4cae4c;
        }

        pre {
            /* background-color: #f4f4f4; */
            /* border: 1px solid #ccc; */
            padding: 10px;
            /* font-family: 'Courier New', Courier, monospace; */
            font-size: 14px;
            color: #333;
            white-space: pre-wrap;
            /* This ensures that long lines wrap */
            word-wrap: break-word;
            /* This ensures that long words break */
        }

        strong {
            font-weight: 900;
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
    <div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

    @endif
    @if (session('success'))
        <div class="alert alert-success" id="success-message">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    <h1><a href="{{ route('table')}}">Work Orders</a></h1>

    <header class="header" style="margin-top: 1px;font-size:14px;">
        <div class="column" style="text-align: left; ">
            <p>
                <strong>{{ $images->customer_name }}</strong><br>
                {{ $images->address_street }}<br>
                {{ $images->city_state_zip }}<br>
                Date proposal: {{ $images->proposal_date }}
            </p>
            Contract #: <a href="{{ route('file_number', ['file_number' => $images->file_number]) }}">{{ $images->file_number }}</a></p>
            ID #: {{ $images->id }}</p>

        </div>
        <div class="column" style="text-align: right;">
            <p style="font-weight: 900;"><a href="{{ route('home') }}">One Square Roofing LLC</a><br></p>
            <p>Khanh: (336) 450-6140<br></p>
            <p>Yeremy (704) 953-3869</p>
            <p>OneSquareRoof@gmail.com</p>
        </div>
    </header>

    {{-- horizontal line  --}}
    <hr width="100%" size="5" color="#000000">

    {{-- Before Job description Areticl  --}}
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

    <div>
        <h2><a target="_blank" class="signature-link"
            href="{{ url('/view-pdf/' . $images->file_number) }}">Sign Here</a></h2>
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
                alert('Please provide a signature..');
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

<script>
    function printPage() {
        window.print();
    }
</script>

</div>

</body>

</html>
