@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

{{-- Judul halaman --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-book"></i>
        Daftar Buku
    </h1>

    <div class="d-flex gap-2">
        <form
            id="bulk-delete-form"
            action="{{ route('buku.bulk-delete') }}"
            method="POST"
        >
            @csrf

            <button
                type="button"
                id="btn-bulk-delete"
                class="btn btn-danger"
            >
                <i class="bi bi-trash"></i>
                Hapus Terpilih
            </button>
        </form>

        <a href="{{ route('buku.export') }}" class="btn btn-success">
            <i class="bi bi-download"></i>
            Export CSV
        </a>

        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Buku
        </a>
    </div>
</div>

{{-- Select All Checkbox --}}
@if ($bukus->count() > 0)
    <div class="card mb-3">
        <div class="card-body">
            <div class="form-check">
                <input
                    type="checkbox"
                    id="select-all"
                    class="form-check-input"
                >

                <label for="select-all" class="form-check-label">
                    Pilih Semua Buku
                </label>
            </div>
        </div>
    </div>
@endif

{{-- Statistik buku --}}
<div class="row mb-4">

    {{-- Total Buku --}}
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">
                            Total Buku
                        </h6>

                        <h2 class="mb-0">
                            {{ $totalBuku }}
                        </h2>
                    </div>

                    <div class="text-primary">
                        <i class="bi bi-book-fill"
                           style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku Tersedia --}}
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">
                            Buku Tersedia
                        </h6>

                        <h2 class="mb-0">
                            {{ $bukuTersedia }}
                        </h2>
                    </div>

                    <div class="text-success">
                        <i class="bi bi-check-circle-fill"
                           style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku Habis --}}
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">
                            Buku Habis
                        </h6>

                        <h2 class="mb-0">
                            {{ $bukuHabis }}
                        </h2>
                    </div>

                    <div class="text-danger">
                        <i class="bi bi-x-circle-fill"
                           style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Search dan Filter Buku Advanced --}}
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="bi bi-search"></i>
            Search dan Filter Buku
        </h5>
    </div>

    <div class="card-body">
        <form action="{{ route('buku.search') }}" method="GET">

            <div class="row g-3">

                {{-- Input Keyword --}}
                <div class="col-md-4">
                    <label for="keyword" class="form-label">
                        Keyword
                    </label>

                    <input
                        type="text"
                        name="keyword"
                        id="keyword"
                        class="form-control"
                        placeholder="Judul, pengarang, atau penerbit"
                        value="{{ $keyword ?? '' }}"
                    >
                </div>

                {{-- Filter Kategori --}}
                <div class="col-md-2">
                    <label for="kategori" class="form-label">
                        Kategori
                    </label>

                    <select
                        name="kategori"
                        id="kategori"
                        class="form-select"
                    >
                        <option value="">
                            Semua Kategori
                        </option>

                        <option
                            value="Programming"
                            {{ isset($kategori) && $kategori == 'Programming' ? 'selected' : '' }}
                        >
                            Programming
                        </option>

                        <option
                            value="Database"
                            {{ isset($kategori) && $kategori == 'Database' ? 'selected' : '' }}
                        >
                            Database
                        </option>

                        <option
                            value="Web Design"
                            {{ isset($kategori) && $kategori == 'Web Design' ? 'selected' : '' }}
                        >
                            Web Design
                        </option>

                        <option
                            value="Networking"
                            {{ isset($kategori) && $kategori == 'Networking' ? 'selected' : '' }}
                        >
                            Networking
                        </option>

                        <option
                            value="Data Science"
                            {{ isset($kategori) && $kategori == 'Data Science' ? 'selected' : '' }}
                        >
                            Data Science
                        </option>
                    </select>
                </div>

                {{-- Filter Tahun --}}
                <div class="col-md-2">
                    <label for="tahun" class="form-label">
                        Tahun
                    </label>

                    <select
                        name="tahun"
                        id="tahun"
                        class="form-select"
                    >
                        <option value="">
                            Semua Tahun
                        </option>

                        @for ($i = date('Y'); $i >= 2000; $i--)
                            <option
                                value="{{ $i }}"
                                {{ isset($tahun) && $tahun == $i ? 'selected' : '' }}
                            >
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Filter Ketersediaan --}}
                <div class="col-md-2">
                    <label for="ketersediaan" class="form-label">
                        Ketersediaan
                    </label>

                    <select
                        name="ketersediaan"
                        id="ketersediaan"
                        class="form-select"
                    >
                        <option value="">
                            Semua
                        </option>

                        <option
                            value="tersedia"
                            {{ isset($ketersediaan) && $ketersediaan == 'tersedia' ? 'selected' : '' }}
                        >
                            Tersedia
                        </option>

                        <option
                            value="habis"
                            {{ isset($ketersediaan) && $ketersediaan == 'habis' ? 'selected' : '' }}
                        >
                            Habis
                        </option>
                    </select>
                </div>

                {{-- Tombol Cari dan Reset --}}
                <div class="col-md-2">
                    <label class="form-label d-none d-md-block">
                        Aksi
                    </label>

                    <div class="d-grid gap-2">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a
                            href="{{ route('buku.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-arrow-clockwise"></i>
                            Reset
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Informasi hasil pencarian --}}
@if (
    !empty($keyword) ||
    !empty($kategori) ||
    !empty($tahun) ||
    !empty($ketersediaan)
)
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>

        Ditemukan
        <strong>{{ $bukus->count() }}</strong>
        data buku.

        @if (!empty($keyword))
            Keyword:
            <strong>{{ $keyword }}</strong>.
        @endif

        @if (!empty($kategori))
            Kategori:
            <strong>{{ $kategori }}</strong>.
        @endif

        @if (!empty($tahun))
            Tahun:
            <strong>{{ $tahun }}</strong>.
        @endif

        @if (!empty($ketersediaan))
            Ketersediaan:
            <strong>
                {{ $ketersediaan == 'tersedia' ? 'Tersedia' : 'Habis' }}
            </strong>.
        @endif
    </div>
@endif

{{-- Daftar buku --}}
@forelse ($bukus as $buku)

    <div class="card mb-3">
        <div class="card-body">

            <div class="row">

                {{-- Icon, checkbox, dan kategori --}}
                <div class="col-md-2">
                    <div class="d-flex justify-content-center align-items-start gap-2">

                        <input
                            type="checkbox"
                            name="buku_ids[]"
                            value="{{ $buku->id }}"
                            class="form-check-input mt-2"
                            form="bulk-delete-form"
                        >

                        <div class="text-center">
                            <i
                                class="bi bi-book text-primary"
                                style="font-size: 4rem;"
                            ></i>

                            <div class="mt-2">
                                <span
                                    class="badge bg-{{
                                        $buku->kategori == 'Programming'
                                            ? 'primary'
                                            : (
                                                $buku->kategori == 'Database'
                                                    ? 'success'
                                                    : (
                                                        $buku->kategori == 'Web Design'
                                                            ? 'info'
                                                            : (
                                                                $buku->kategori == 'Networking'
                                                                    ? 'warning'
                                                                    : 'danger'
                                                            )
                                                    )
                                            )
                                    }}"
                                >
                                    {{ $buku->kategori }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Informasi buku --}}
                <div class="col-md-7">

                    <h4 class="card-title">
                        <a
                            href="{{ route('buku.show', $buku->id) }}"
                            class="text-decoration-none"
                        >
                            {{ $buku->judul }}
                        </a>
                    </h4>

                    <p class="mb-2">
                        <strong>Pengarang:</strong>
                        {{ $buku->pengarang }}
                    </p>

                    <p class="mb-2">
                        <strong>Penerbit:</strong>
                        {{ $buku->penerbit }}
                    </p>

                    <p class="mb-2">
                        <strong>Tahun:</strong>
                        {{ $buku->tahun_terbit }}
                    </p>

                    @if ($buku->isbn)
                        <p class="mb-2">
                            <strong>ISBN:</strong>
                            {{ $buku->isbn }}
                        </p>
                    @endif

                    @if ($buku->deskripsi)
                        <p class="text-muted">
                            {{ Str::limit($buku->deskripsi, 150) }}
                        </p>
                    @endif

                </div>

                {{-- Harga, stok, dan aksi --}}
                <div class="col-md-3 text-end">

                    <h4 class="text-primary mb-3">
                        {{ $buku->harga_format }}
                    </h4>

                    <div class="mb-3">
                        @if ($buku->stok > 0)

                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i>
                                Tersedia
                            </span>

                            <div class="text-muted small mt-1">
                                Stok: {{ $buku->stok }} buku
                            </div>

                        @else

                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle"></i>
                                Habis
                            </span>

                        @endif
                    </div>

                    <div class="d-grid gap-2">

                        <a
                            href="{{ route('buku.show', $buku->id) }}"
                            class="btn btn-info btn-sm text-white"
                        >
                            <i class="bi bi-eye"></i>
                            Detail
                        </a>

                        <a
                            href="{{ route('buku.edit', $buku->id) }}"
                            class="btn btn-warning btn-sm"
                        >
                            <i class="bi bi-pencil"></i>
                            Edit
                        </a>

                        {{-- Delete Button dengan SweetAlert --}}
                        <form
                            action="{{ route('buku.destroy', $buku->id) }}"
                            method="POST"
                            class="d-inline delete-form"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="button"
                                class="btn btn-danger btn-sm w-100 btn-delete"
                                data-judul="{{ $buku->judul }}"
                            >
                                <i class="bi bi-trash"></i>
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>

@empty

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Tidak ada data buku yang ditemukan.
    </div>

@endforelse

{{-- Jumlah data --}}
@if ($bukus->count() > 0)
    <div class="text-center mt-4">
        <p class="text-muted">
            Menampilkan {{ $bukus->count() }} buku.
        </p>
    </div>
@endif

@endsection

@push('scripts')
<script>
    // SweetAlert confirmation untuk delete satu buku
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const form = this.closest('form');
            const judul = this.getAttribute('data-judul');

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus buku "${judul}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Select All Checkbox untuk bulk delete
    document.getElementById('select-all')?.addEventListener('change', function() {
        document.querySelectorAll('input[name="buku_ids[]"]').forEach(cb => {
            cb.checked = this.checked;
        });
    });

    // SweetAlert confirmation untuk bulk delete
    document.getElementById('btn-bulk-delete')?.addEventListener('click', function(e) {
        e.preventDefault();

        const form = document.getElementById('bulk-delete-form');
        const checkedBoxes = document.querySelectorAll('input[name="buku_ids[]"]:checked');
        const totalChecked = checkedBoxes.length;

        if (totalChecked === 0) {
            Swal.fire({
                title: 'Tidak ada buku dipilih',
                text: 'Pilih minimal satu buku terlebih dahulu.',
                icon: 'warning',
                confirmButtonText: 'Oke'
            });

            return;
        }

        Swal.fire({
            title: 'Konfirmasi Hapus Terpilih',
            text: `Apakah Anda yakin ingin menghapus ${totalChecked} buku yang dipilih?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
@endpush