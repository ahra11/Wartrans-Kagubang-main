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
            <th>NIK</th>
            <th>email</th>
            <th>No Telp</th>
            <th>Kelompok Tani</th>
        </tr>

        @foreach ($farmers as $farmer)
            <tr>
                <td>{{ $farmer->name }}</td>
                <td>{{ $farmer->nik }}</td>
                <td>{{ $farmer->email }}</td>
                <td>{{ $farmer->phone_number }}</td>
                <td>{{ $farmer->farmerGroup == null ? 'tidak ada' : $farmer->farmerGroup->name }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>