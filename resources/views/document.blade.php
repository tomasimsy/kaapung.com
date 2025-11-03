<!DOCTYPE html>
<html>
<head>
    <style>
        .header {
            font-size: 22px;
            color: #0000ff;
            font-weight: bold;
        }
        .content {
            color: #333333;
            font-size: 16px;
        }
        .table {
            width: 100%;
            border: 1px solid #ddd;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="header">Styling with HTML and CSS</div>
    <div class="content">
        <p>This is styled with HTML and CSS.</p>
        <p style="font-style: italic;">This is an italic paragraph styled with CSS.</p>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Header 1</th>
                <th>Header 2</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Cell 1</td>
                <td>Cell 2</td>
            </tr>
            <tr>
                <td>Cell 3</td>
                <td>Cell 4</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
