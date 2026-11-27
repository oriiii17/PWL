<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h1 class="fw-bold mb-2">Cari Data Dosen</h1>
                <p class="text-muted">Cari dosen berdasarkan NIK atau nama.</p>
            </div>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <form action="{{ route('dosen.cari') }}" method="GET" class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Masukkan NIK atau nama dosen..." value="{{ $q }}">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        @if($dosens->isEmpty())
                            <p class="text-muted mb-0">Data dosen tidak ditemukan.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Foto</th>
                                            <th>NIK</th>
                                            <th>Nama Dosen</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dosens as $dosen)
                                            <tr>
                                                <td>
                                                    <img src="{{ $dosen->foto ? asset('foto_dosen/' . $dosen->foto) : 'https://www.dreamstime.com/no-image-icon-vector-available-picture-symbol-isolated-white-background-suitable-user-interface-element-image205805243' }}" alt="{{ $dosen->namaDosen }}" width="50" height="50" style="object-fit: cover" class="rounded">
                                                </td>
                                                <td>{{ $dosen->nik }}</td>
                                                <td>{{ $dosen->namaDosen }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
