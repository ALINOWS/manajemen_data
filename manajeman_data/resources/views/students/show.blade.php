@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('students.index') }}">Data siswa</a>
        <span aria-hidden="true">/</span>
        <span>Detail siswa</span>
    </div>

    <section class="detail-hero">
        <div class="student-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}</div>
        <div class="detail-identity">
            <p class="eyebrow">PROFIL SISWA</p>
            <h1>{{ $student->name }}</h1>
            <p class="detail-subtitle">NIS <strong>{{ $student->nis }}</strong></p>
        </div>
        <div class="detail-actions">
            <a class="button button-secondary" href="{{ route('students.index') }}">Kembali</a>
            <a class="button button-primary" href="{{ route('students.edit', $student) }}">Ubah data</a>
        </div>
    </section>

    <section class="content-card detail-card">
        <div class="detail-section-heading">
            <div>
                <h2>Informasi siswa</h2>
                <p class="muted">Data lengkap siswa yang tersimpan di sistem.</p>
            </div>
            <span class="gender-badge {{ $student->gender === 'Perempuan' ? 'badge-pink' : 'badge-blue' }}">
                <span class="badge-dot" aria-hidden="true"></span>{{ $student->gender }}
            </span>
        </div>

        <dl class="detail-grid">
            <div class="detail-item">
                <dt>Nama lengkap</dt>
                <dd>{{ $student->name }}</dd>
            </div>
            <div class="detail-item">
                <dt>Nomor induk siswa</dt>
                <dd>{{ $student->nis }}</dd>
            </div>
            <div class="detail-item">
                <dt>Tempat, tanggal lahir</dt>
                <dd>{{ $student->birth_place }}, {{ $student->birth_date->format('d/m/Y') }}</dd>
            </div>
            <div class="detail-item">
                <dt>Nomor telepon</dt>
                <dd><a href="tel:{{ $student->phone }}">{{ $student->phone }}</a></dd>
            </div>
            <div class="detail-item">
                <dt>Email</dt>
                <dd><a href="mailto:{{ $student->email }}">{{ $student->email }}</a></dd>
            </div>
            <div class="detail-item detail-item-wide">
                <dt>Alamat</dt>
                <dd>{{ $student->address }}</dd>
            </div>
        </dl>

        <div class="detail-footer">
            <span>Terdaftar {{ $student->created_at->format('d/m/Y') }}</span>
            <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Hapus data siswa ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button class="text-action text-danger" type="submit">Hapus data siswa</button>
            </form>
        </div>
    </section>
@endsection
