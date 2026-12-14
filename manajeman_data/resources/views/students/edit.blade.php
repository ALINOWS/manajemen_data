@extends('layouts.app')

@section('title', 'Ubah Data Siswa')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('students.index') }}">Data siswa</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
        <span aria-hidden="true">/</span>
        <span>Ubah</span>
    </div>
    <section class="page-heading compact-heading">
        <div>
            <p class="eyebrow">PERBARUI INFORMASI</p>
            <h1>Ubah data siswa</h1>
            <p class="heading-copy">Perbarui informasi untuk {{ $student->name }}.</p>
        </div>
    </section>

    <section class="content-card form-card">
        <div class="form-intro">
            <span class="required-note"><span aria-hidden="true">*</span> Wajib diisi</span>
        </div>
        @include('students.partials.form', [
            'student' => $student,
            'action' => route('students.update', $student),
            'method' => 'PUT',
            'submitLabel' => 'Simpan perubahan',
        ])
    </section>
@endsection
