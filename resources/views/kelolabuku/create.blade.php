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
                        <form class="forms-sample" method="post" action="/databuku" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Judul</label>
                                        <input class="form-control" name="judul" id="judul" type="text" placeholder="Masukkan Judul ..." value="{{ old('judul') }}" required autofocus>
                                        @error('judul')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Kategori</label>
                                        <input class="form-control" name="kategori" id="kategori" type="text" placeholder="Masukkan Kategori ..." value="{{ old('kategori') }}" required autofocus>
                                        @error('kategori')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Penulis</label>
                                        <input class="form-control" name="penulis" id="penulis" type="text" placeholder="Masukkan Penulis ..." value="{{ old('penulis') }}" required>
                                        @error('penulis')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Penerbit</label>
                                        <input class="form-control" name="penerbit" id="penerbit" type="text" placeholder="Masukkan Penerbit ..." value="{{ old('penerbit') }}" required>
                                        @error('penerbit')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Tahun Terbit</label>
                                        <input class="form-control" name="tahun_terbit" id="tahun_terbit" type="number" placeholder="Masukkan Tahun Terbit ..." value="{{ old('tahun_terbit') }}" required>
                                        @error('tahun_terbit')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Class</label>
                                        <input class="form-control" name="class" id="class" type="text" placeholder="Masukkan Class ..." value="{{ old('class') }}" required autofocus>
                                        @error('class')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Copy</label>
                                        <input class="form-control" name="copy" id="copy" type="text" placeholder="Masukkan Copy ..." value="{{ old('copy') }}" required autofocus>
                                        @error('copy')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">No Induk</label>
                                        <input class="form-control" name="no_induk" id="no_induk" type="text" placeholder="Masukkan No Induk ..." value="{{ old('no_induk') }}" required autofocus>
                                        @error('no_induk')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Keterangan</label>
                                        <input class="form-control" name="keterangan" id="keterangan" type="text" placeholder="Masukkan Keterangan ..." value="{{ old('keterangan') }}" required>
                                        @error('keterangan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Foto</label>
                                        <input class="form-control" name="foto" id="foto" type="file" placeholder="Masukkan Foto ..." value="{{ old('foto') }}"
                                        accept="img/*" onchange="document.getElementById('output').src = window.URL.createObjectURL(this.files[0])" required>
                                        @error('foto')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mt-1">
                                          <img src="" id="output" width="150" style="padding: 3px; border: 2px; border-radius: 10px;"><small style="color:rgb(255, 0, 0);">Foto Anda</small>
                                    </div>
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