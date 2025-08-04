@include('officer.header')
@include('officer.navbar')
@include('officer.sidebar')
@include('officer.footer')

<style>
  .table-responsive {
      max-width: 100%; /* Memastikan tabel menggunakan lebar penuh */
      overflow-x: auto; /* Agar tabel bisa di-scroll jika terlalu besar */
  }

  table.table {
      font-size: 1em; /* Menyesuaikan ukuran teks */
      width: 100%; /* Lebar tabel sesuai dengan kontainer */
  }

  .table th, .table td {
      padding: 16px; /* Memperbesar padding */
      text-align: center; /* Memastikan semua konten rata tengah */
  }
</style>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Peminjaman Buku</h1>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="">Data Peminjaman</a></li>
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
              <a href="/datapeminjaman/create" class="btn btn-success">+ Tambah</a>
            </div>
          </div>

          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
              <table id="bus" class="table align-items-center mt-4 mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-xs font-weight-bolder">No</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Judul Buku</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Nama</th>
                    <th class="text-uppercase text-xs font-weight-bolder">NIP</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Pokja</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Tanggal Peminjaman</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Tanggal Pengembalian</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Status</th>
                    <th class="text-uppercase text-xs font-weight-bolder">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($peminjaman as $row)
                    <tr>
                      <td class="text-xs font-weight-bolder">
                        {{ $loop->iteration }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        @if($row->buku->isNotEmpty())
                            @foreach($row->buku as $buku)
                                -{{ $buku->judul }}<br>
                            @endforeach
                        @else
                            Tidak ada buku
                        @endif
                      </td>
                      <td class="text-xs font-weight-bolder">
                        {{ $row->nama }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        {{ $row->nip }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        {{ $row->pokja }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        {{ $row->tanggal_peminjaman }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        {{ $row->tanggal_pengembalian }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        {{ $row->status }}
                      </td>
                      <td class="text-xs font-weight-bolder">
                        <form id="delete-form-{{ $row->id }}" action="{{ route('datapeminjaman.destroy', $row->id) }}" method="POST">
                          <a href="{{ route('datapeminjaman.edit', $row->id) }}" class="btn btn-sm mb-0 me-1 btn-warning">Edit</a>
                          @csrf
                          @method('DELETE')
                        </form>
                        @if($row->status == 'Dipinjam')
                        <form action="{{ route('datapeminjaman.markAsReturned', $row->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-success" onclick="return confirm('Apakah Anda yakin ingin menyelesaikan peminjaman ini?')">Selesai</button>
                        </form>
                        @endif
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
        $('#bus').DataTable({
            "scrollX": true, // Menambahkan scroll horizontal
            "autoWidth": false, // Menonaktifkan auto-width untuk kontrol penuh
            "columnDefs": [
                { "width": "300px", "targets": 1 },  // Memperbesar kolom "Judul Buku"
                { "width": "100px", "targets": 0 },  // Kolom No
                { "width": "200px", "targets": '_all' }  // Kolom lain ukuran default
            ]
        });
    });
  </script>
</main>
