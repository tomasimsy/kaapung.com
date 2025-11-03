<!DOCTYPE html>
<html>
<head>
    <title>PDF Document</title>
    <script src="{{ asset('js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('js/vfs_fonts.js') }}"></script>
</head>
<body>
    <script>
        var docDefinition = @json($docDefinition);
        pdfMake.createPdf(docDefinition).download('document.pdf');
    </script>
</body>
</html>
