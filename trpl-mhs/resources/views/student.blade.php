<!DOCTYPE html>
<html>
<head>
    <title>Data Student</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<h2>Data Student</h2>

<table>
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Email</th>
    </tr>

    @foreach ($students as $s)
    <tr>
        <td>{{ $s['nim'] }}</td>
        <td>{{ $s['nama'] }}</td>
        <td>{{ $s['prodi'] }}</td>
        <td>{{ $s['email'] }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>