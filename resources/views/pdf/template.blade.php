<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSR Estimate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            width: 210mm;
            height: 297mm;
            background: white;
            padding: 20mm;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #2E6B98;
            color: white;
            padding: 15px;
        }
        .sections {
            display: flex;
            justify-content: space-between;
        }
        .section {
            width: 48%;
            margin: 20px 0;
        }
        .section h3 {
            background: #dbe5eb;
            padding: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table, th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .footer {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            margin-top: 40px;
            text-align: center;
        }
        .signature div {
            margin-top: 50px;
            border-top: 1px solid black;
            display: inline-block;
            width: 40%;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>ONE SQUARE ROOF LLC</h2>
                <p>5428  Johnston Mill Ct, Charlotte, NC 28269</p>
                <p>Khanh: (336) 450-6140 | Yeremy: (704) 953-3869</p>
                <p>OneSquareRoof@gmail.com | www.OneSquareRoof.com</p>
            </div>
            <div>
                <h2>ESTIMATE</h2>
            @foreach ($data as $images)
                <p>{{ $images->proposal_date }}</p>
            </div>
        </div>
        
        <div class="sections">
            <div class="section">
                <h3>Customer Information</h3>
                <p><strong>Customer Name:</strong> {{ $images->customer_name }}</p>
                <p><strong>Address:</strong> {{ $images->address_street }}</p>
                <p><strong>Contract :</strong> {{ $images->file_number }}</p>
                <p><strong>ID #:</strong> {{ $images->id }}</p>
            @endforeach
            </div>
            
            <div class="section">
                <h3>Job Information</h3>
                <p><strong>Job Title:</strong> {{ $images->job_title }}</p>
                <p><strong>Repair Location:</strong>{{ $images->address_street }}</p>
                <p><strong>Job Date:</strong> {{ $images->proposal_date }}</p>
                <p><strong>Estimate Number:</strong>  {{ $images->file_number }}</p>
            </div>
        </div>
        
        <div class="sectiont">
            <h3>Estimated Costs</h3>
            <table class="table">
                <tr>
                    <th>Service</th>
                    <th>Price</th>
                </tr>
                <tr>
                    <td>Labor</td>
                    <td>$2,500.00</td>
                </tr>
                <tr>
                    <td>Materials</td>
                    <td>$1,800.00</td>
                </tr>
                <tr>
                    <td>Roofing Shingles</td>
                    <td>$1,200.00</td>
                </tr>
                <tr>
                    <td><strong>Sub Total</strong></td>
                    <td><strong>$6,400.00</strong></td>
                </tr>
                <tr>
                    <td><strong>Tax (7%)</strong></td>
                    <td><strong>$384.00</strong></td>
                </tr>
                <tr>
                    <td><strong>Total</strong></td>
                    <td><strong>$6,784.00</strong></td>
                </tr>
            </table>
        </div>
        
        <div class="section">
            <h3>Payment Terms</h3>
            <p><strong>Payment Method:</strong> Credit Card</p>
            <p><strong>Payment Due Date:</strong> November 1, 2028</p>
            <p><strong>Payment Instructions:</strong> Please call our office to provide your credit card information for payment.</p>
        </div>
        
        <div class="footer">
            <div class="signature">
                <p>Customer's Signature</p>
                <div>(Customer Name)</div>
                <p>Date: October 16, 2028</p>
            </div>
            <div class="signature">
                <p>Company Representative's Signature</p>
                <div>(Company Representative)</div>
                <p>Date: October 16, 2028</p>
            </div>
        </div>
    </div>
</body>
</html>
