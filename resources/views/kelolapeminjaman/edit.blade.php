@include('officer.header')
@include('officer.navbar')
@include('officer.sidebar')
@include('officer.footer')

  <main id="main" class="main">
    <section class="section profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form class="forms-sample" method="post" action="{{ route('datapeminjaman.update', $peminjaman->id) }}" enctype="multipart/form-data">
                            @method('put')
                            @csrf
                            <div class="row">
                                <div class="col-md-12" id="buku-inputs">
                                    <div class="form-group">
                                        <label for="buku_id" class="form-control-label">Judul Buku</label>
                                        <select class="form-control" name="buku_id[]" id="buku_id" required>
                                            <option value="{{ old('buku_id', $peminjaman->buku_id) }}" disabled selected>Pilih Judul Buku...</option>
                                            @foreach($buku as $book)
                                                <option value="{{ $book->id }}">{{ $book->judul }}</option>
                                            @endforeach
                                        </select>
                                                         
                                        @error('buku_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <button type="button" id="add-buku" class="btn btn-secondary btn-sm mb-3">Tambah Buku</button>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nama Peminjam</label>
                                        <input class="form-control" name="nama" id="nama" type="text" placeholder="Masukkan Nama Peminjam ..." value="{{ old('nama', $peminjaman->nama) }}" required autofocus>
                                        @error('nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">NIP</label>
                                        <input class="form-control" name="nip" id="nip" type="text" placeholder="Masukkan NIP ..." value="{{ old('nip', $peminjaman->nip) }}" required>
                                        @error('nip')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">POKJA</label>
                                        <input class="form-control" name="pokja" id="pokja" type="text" placeholder="Masukkan POKJA ..." value="{{ old('pokja', $peminjaman->pokja) }}" required>
                                        @error('pokja')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Tanggal Peminjaman</label>
                                        <input class="form-control" name="tanggal_peminjaman" id="tanggal_peminjaman" type="date" placeholder="Masukkan Tahun Terbit ..." value="{{ old('tanggal_peminjaman', $peminjaman->tanggal_peminjaman) }}" required>
                                        @error('tanggal_peminjaman')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            <hr class="horizontal dark">
                            <div class="d-flex justify-content-end mt-4">
                                <a href="javascript:history.back()" class="btn btn-danger btn-sm me-3">Kembali</a>
                                <button class="btn btn-primary btn-sm me-3">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('add-buku').addEventListener('click', function() {
            const bukuInputs = document.getElementById('buku-inputs');
            const newInput = bukuInputs.firstElementChild.cloneNode(true);
            newInput.querySelector('select').value = ''; // Mengosongkan nilai dropdown baru
            bukuInputs.appendChild(newInput);
        });
    </script>