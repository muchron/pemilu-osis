@extends('app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex mb-3 justify-content-between">
            <form action="{{ route('siswa.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama atau NISN..."
                        value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if (request('search'))
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
            <a href="{{ route('siswa.create') }}" class="btn btn-success"><i class="bi bi-plus"></i> Tambah Data Siswa</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NISN</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $item)
                    <tr>
                        <td>{{ ($siswa->currentPage() - 1) * $siswa->perPage() + $loop->iteration }}</td>
                        <td>{{ $item->nisn }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            @if ($item->pemilihan)
                                <span class="badge bg-success">Sudah</span>
                            @else
                                <span class="badge bg-danger">Belum</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('siswa.edit', $item->nisn) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('siswa.destroy', $item->nisn) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger btn-delete-siswa" onclick="return confirm('Yakin anda menghapus data ini ?')"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                            <a href="{{ route('siswa.show', $item->nisn) }}" class="btn btn-info btn-sm"><i class="bi bi-info"></i> Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $siswa->firstItem() }} to {{ $siswa->lastItem() }} of {{ $siswa->total() }} results
            </div>
            <div class="d-flex justify-between">
                {{ $siswa->links() }}
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        window.onload = () => {
            // document.querySelectorAll('.btn-delete-siswa').forEach(button => {
            //     button.addEventListener('click', (e) => {
            //         e.preventDefault()
            //         let form = e.currentTarget.closest('form')
            //         Swal.fire({
            //             title: 'Apakah anda yakin?',
            //             text: "Data yang dihapus tidak dapat dikembalikan!",
            //             icon: 'warning',
            //             showCancelButton: true,
            //             confirmButtonColor: '#d33',
            //             cancelButtonColor: '#3085d6',
            //             confirmButtonText: 'Ya, Hapus!',
            //             cancelButtonText: 'Batal'
            //         }).then((result) => {
            //             if (result.isConfirmed) {
            //                 form.submit();
            //             }
            //         });
            //     })
            // });
            //     Swal.fire({
            //         icon: 'success',
            //         title: 'Berhasil!',
            //         text: "",
            //         showConfirmButton: false,
            //         timer: 2000
            //     });
        }
    </script>
@endpush
