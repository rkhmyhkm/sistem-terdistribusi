<!doctype html>
<html>
<head>
    <title>Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3>Data Mahasiswa</h3>

    <!-- ALERT -->
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <!-- FORM -->
    <div class="card mb-3">
        <div class="card-body">

            <form method="POST" action="{{ isset($student) ? '/student5/update/'.$student['id'] : '/student5' }}">
                @csrf
                @if(isset($student))
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <input class="form-control mb-2" name="nim" placeholder="NIM" value="{{ $student['nim'] ?? '' }}">
                        <input class="form-control mb-2" name="nama" placeholder="Nama" value="{{ $student['nama'] ?? '' }}">
                        <input class="form-control mb-2" name="prodi" placeholder="Prodi" value="{{ $student['prodi'] ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <input type="date" class="form-control mb-2" name="tanggal_lahir" value="{{ $student['tanggal_lahir'] ?? '' }}">
                        <input class="form-control mb-2" name="email" placeholder="Email" value="{{ $student['email'] ?? '' }}">
                        <textarea class="form-control mb-2" name="alamat">{{ $student['alamat'] ?? '' }}</textarea>
                    </div>
                </div>

                <button class="btn btn-success">
                    {{ isset($student) ? 'Update' : 'Simpan' }}
                </button>

                @if(isset($student))
                <a href="/student5" class="btn btn-secondary">Batal</a>
                @endif

            </form>
        </div>
    </div>

    <!-- TABLE -->
    @if(!isset($student) && isset($students['data']))
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $i = $students['from'] ?? 1; ?>
            @foreach ($students['data'] as $s)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $s['nim'] }}</td>
                <td>{{ $s['nama'] }}</td>
                <td>{{ $s['prodi'] }}</td>
                <td>
                    <a href="/student5/{{ $s['id'] }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="/student5/delete/{{ $s['id'] }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin?')" class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- PAGINATION -->
    @if(isset($students['links']))
    <nav>
        <ul class="pagination">
            @foreach ($students['links'] as $link)
            <li class="page-item {{ $link['active'] ? 'active' : '' }} {{ $link['url2'] ? '' : 'disabled' }}">
                
                @if($link['url2'])
                    <a class="page-link" href="{{ $link['url2'] }}">
                        {!! $link['label'] !!}
                    </a>
                @else
                    <span class="page-link">
                        {!! $link['label'] !!}
                    </span>
                @endif

            </li>
            @endforeach
        </ul>
    </nav>
    @endif

</div>

</body>
</html>