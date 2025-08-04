<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Import HS Codes</title>
</head>
<body>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('hs_codes.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="file">Excel File:</label>
        <input type="file" name="file" accept=".xlsx,.xls" required>
        <button type="submit">Import</button>
    </form>
</body>
</html>