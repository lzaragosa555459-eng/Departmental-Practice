<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Blood Inventory Report</h2>

    <p>Date Generated: {{ now() }}</p>

    <table border="1" width="100%">
        <tr>
            <th>Name</th>
            <th>Blood Type</th>
            <th>Quantity</th>
            <th>Status</th>
        </tr>

        @foreach($blood as $item)
        <tr>
            <td>{{ $item->donor_name }}</td>
            <td>{{ $item->blood_type }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->status }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>