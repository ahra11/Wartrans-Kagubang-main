<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>Nama</th>
            <th>Jenis Bantuan</th>
            <th>Tanggal</th>
        </tr>

        @foreach ($farmerGrantAids as $farmerGrantAid)
            <tr>
                <td>{{ $farmerGrantAid->farmerid->name }}</td>
                <td>{{ $farmerGrantAid->grantaid->name }}</td>
                <td>{{ Carbon\Carbon::parse($farmerGrantAid->date)->format('d-M-Y') }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>