@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('agenda.index') }}" class="btn btn-secondary me-3">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <h2 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Agenda
                </h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-calendar-check"></i> Form Edit Agenda
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('agenda.update', $a->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="judul" class="form-label">
                                        <i class="bi bi-tag"></i> Judul Agenda <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" rows="3" required placeholder="Masukkan judul agenda">{{ old('judul', $a->judul) }}</textarea>
                                    @error('judul')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">
                                        <i class="bi bi-text-paragraph"></i> Keterangan <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="5" required placeholder="Masukkan keterangan agenda">{{ old('keterangan', $a->keterangan) }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Update
                                    </button>
                                    <a href="{{ route('agenda.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
