<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h1 class="fw-bold mb-2">Pencarian Dosen</h1>
                <p class="text-muted">Cari dosen berdasarkan NIK atau nama.</p>
            </div>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <form action="{{ route('dosen.cari') }}" method="GET" class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Masukkan NIK atau nama dosen..." value="{{ $keyword ?? '' }}">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if (!empty($keyword))
            <div class="row justify-content-center mb-3">
                <div class="col-lg-8">
                    <p class="text-muted mb-0">Kata kunci: <strong>{{ $keyword }}</strong></p>
                </div>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if ($dosen->isEmpty())
                    <div class="alert alert-warning mb-0">Data dosen tidak ditemukan.</div>
                @else
                    <div class="row g-3">
                        @foreach ($dosen as $d)
                            <div class="col-md-6">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body d-flex gap-3 align-items-center">
                                        <img
                                            src="{{ $d->foto ? asset('foto_dosen/' . $d->foto) : 'https://www.dreamstime.com/no-image-icon-vector-available-picture-symbol-isolated-white-background-suitable-user-interface-element-image205805243' }}"
                                            alt="{{ $d->namaDosen }}"
                                            width="72"
                                            height="72"
                                            style="object-fit: cover"
                                            class="rounded"
                                        >
                                        <div>
                                            <h5 class="card-title mb-1">{{ $d->namaDosen }}</h5>
                                            <p class="card-text text-muted mb-0">NIK: {{ $d->nik }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
