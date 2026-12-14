@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('students.index') }}">Data siswa</a>
        <span aria-hidden="true">/</span>
        <span>Tambah siswa</span>
    </div>
    <section class="page-heading compact-heading">
        <div>
            <p class="eyebrow">DATA SISWA BARU</p>
            <h1>Tambah siswa</h1>
            <p class="heading-copy">Lengkapi informasi berikut untuk mendaftarkan siswa.</p>
        </div>
    </section>

    <section class="content-card form-card">
        <div class="form-intro">
            <span class="required-note"><span aria-hidden="true">*</span> Wajib diisi</span>
        </div>
        @include('students.partials.form', [
            'student' => $student,
            'action' => route('students.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan data siswa',
        ])
    </section>
@endsection
