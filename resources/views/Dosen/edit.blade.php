<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit Data Dosen</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('dosen.update', $dosen->nik) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" maxlength="7" value="{{ old('nik', $dosen->nik) }}" required>
                                @error('nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="namaDosen" class="form-label">Nama Dosen</label>
                                <input type="text" class="form-control @error('namaDosen') is-invalid @enderror" id="namaDosen" name="namaDosen" maxlength="35" value="{{ old('namaDosen', $dosen->namaDosen) }}" required>
                                @error('namaDosen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Dosen</label>
                                <div class="mb-2">
                                    <img src="{{ $dosen->foto ? asset('foto_dosen/' . $dosen->foto) : 'https://www.dreamstime.com/no-image-icon-vector-available-picture-symbol-isolated-white-background-suitable-user-interface-element-image205805243' }}" alt="Foto {{ $dosen->namaDosen }}" style="max-width: 120px;" class="img-thumbnail">
                                </div>
                                <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*">
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
