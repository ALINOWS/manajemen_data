@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">RUANG ADMINISTRASI</p>
            <h1>Data siswa</h1>
            <p class="heading-copy">Kelola informasi siswa dalam satu tempat yang rapi dan mudah dicari.</p>
        </div>
        <a class="button button-primary" href="{{ route('students.create') }}">
            <span class="button-plus" aria-hidden="true">+</span> Tambah siswa
        </a>
    </section>

    <section class="summary-card" aria-label="Ringkasan data">
        <div class="summary-icon" aria-hidden="true">S</div>
        <div>
            <p class="summary-label">Total siswa terdaftar</p>
            <p class="summary-value">{{ number_format($studentCount, 0, ',', '.') }} <span>siswa</span></p>
        </div>
        <p class="summary-note">Data dapat diperbarui kapan saja</p>
    </section>

    <section class="content-card">
        <div class="list-toolbar">
            <div>
                <h2>Daftar siswa</h2>
                <p class="muted">{{ $students->total() }} data ditemukan</p>
            </div>
            <form class="search-form" method="GET" action="{{ route('students.index') }}" role="search">
                <label class="sr-only" for="student-search">Cari nama, NIS, email, atau nomor telepon</label>
                <span class="search-icon" aria-hidden="true"></span>
                <input id="student-search" name="search" type="search" value="{{ $search }}" placeholder="Cari nama, NIS, email...">
                @if ($search !== '')
                    <a class="clear-search" href="{{ route('students.index') }}" aria-label="Hapus pencarian">&times;</a>
                @endif
                <button class="button button-search" type="submit">Cari</button>
            </form>
        </div>

        @if ($students->count() > 0)
            <div class="table-wrap">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th scope="col">Siswa</th>
                            <th scope="col">NIS</th>
                            <th scope="col">Jenis kelamin</th>
                            <th scope="col">Kontak</th>
                            <th scope="col" class="action-column">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>
                                    <a class="student-name" href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
                                    <span class="student-email">{{ $student->email }}</span>
                                </td>
                                <td><span class="nis-value">{{ $student->nis }}</span></td>
                                <td>
                                    <span class="gender-badge {{ $student->gender === 'Perempuan' ? 'badge-pink' : 'badge-blue' }}">
                                        <span class="badge-dot" aria-hidden="true"></span>{{ $student->gender }}
                                    </span>
                                </td>
                                <td>{{ $student->phone }}</td>
                                <td class="row-actions">
                                    <a class="text-action" href="{{ route('students.show', $student) }}">Detail</a>
                                    <a class="text-action" href="{{ route('students.edit', $student) }}">Ubah</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($students->hasPages())
                <nav class="pagination" aria-label="Navigasi halaman">
                    <span>Halaman {{ $students->currentPage() }} dari {{ $students->lastPage() }}</span>
                    <div class="pagination-actions">
                        @if ($students->onFirstPage())
                            <span class="page-link disabled" aria-disabled="true">Sebelumnya</span>
                        @else
                            <a class="page-link" href="{{ $students->previousPageUrl() }}">Sebelumnya</a>
                        @endif
                        @if ($students->hasMorePages())
                            <a class="page-link" href="{{ $students->nextPageUrl() }}">Berikutnya</a>
                        @else
                            <span class="page-link disabled" aria-disabled="true">Berikutnya</span>
                        @endif
                    </div>
                </nav>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-icon" aria-hidden="true">S</div>
                @if ($search !== '')
                    <h3>Siswa tidak ditemukan</h3>
                    <p>Coba kata kunci lain atau hapus pencarian untuk melihat semua data.</p>
                    <a class="button button-secondary" href="{{ route('students.index') }}">Tampilkan semua siswa</a>
                @else
                    <h3>Belum ada data siswa</h3>
                    <p>Mulai dengan menambahkan data siswa pertama ke dalam daftar.</p>
                    <a class="button button-primary" href="{{ route('students.create') }}">Tambah siswa pertama</a>
                @endif
            </div>
        @endif
    </section>
@endsection
