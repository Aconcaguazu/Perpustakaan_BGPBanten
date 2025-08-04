@include('officer.header')
@include('officer.navbar')
@include('officer.sidebar')
@include('officer.footer')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Data Daftar Bus</h1>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/databus">Data Buku</a></li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

  <div class="container-fluid py-4" style="border-radius: 100px">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          @if(session()->has('message'))
            <div class="mt-4 ms-3 me-3 text-light fw-bold alert alert-success" role="alert">
                {{ session('message') }}
            </div>
          @endif
          @if(session()->has('delete'))
            <div class="mt-4 ms-3 me-3 text-light fw-bold alert alert-danger" role="alert">
                {{ session('delete') }}
            </div>
          @endif
          <div class="card-header pb-0 d-flex justify-content-end">
            <div>
              <a href="/databuku/create" class="btn btn-success">+ Tambah</a>
            </div>
          </div>
          {{-- <form class="d-flex" role="search" action="/databus" method="GET">
            <input class="form-control me-2" type="search" name="search" placeholder="Cari Nama Bus" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form> --}}
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
              <table id="bus" class="table align-items-center mt-4 mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">No</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Judul</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Kategori</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Penulis</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Penerbit</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Tahun Terbit</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Class</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Copy</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">No Induk</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Keterangan</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Foto</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($buku as $row)
                    <tr>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $loop->iteration }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->judul }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->kategori }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->penulis }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->penerbit }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->tahun_terbit }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->class }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->copy }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->no_induk }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->keterangan }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        <a href="{{ asset('img/'.$row->foto) }}" target="_blank" data-toggle="modal" data-target="#imageModal">
                            <img src="{{ asset('img/'.$row->foto) }}" width="100px" style="border-radius: 10px;">
                        </a>
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        <form id="delete-form-{{ $row->id }}" action="{{ route('databuku.destroy', $row->id) }}" method="POST">
                          <a href="{{ route('databuku.edit', $row->id) }}" class="btn btn-sm mb-0 me-1 btn-warning">Edit</a>
                          @csrf
                          @method('DELETE')
                          <button onclick="return confirm('Apakah Anda yakin?')" class="btn btn-sm mb-0 me-1 btn-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
        $('#bus').DataTable();
    });
</script>
</main>

