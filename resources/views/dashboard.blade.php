@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="bi bi-house-door"></i> Dashboard
            </h2>
            <div class="alert alert-success" role="alert">
                <h4 class="alert-heading">Selamat Datang!</h4>
                <p>Selamat datang di Sistem Agenda. Anda dapat mengelola agenda melalui menu di sebelah kiri.</p>
                <hr>
                <p class="mb-0">Gunakan menu Agenda untuk menambah, mengedit, atau menghapus agenda.</p>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-calendar-event"></i> Agenda
                            </h5>
                            <p class="card-text">Kelola agenda Anda dengan mudah.</p>
                            <a href="{{ route('agenda.index') }}" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i> Lihat Agenda
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-printer"></i> Laporan
                            </h5>
                            <p class="card-text">Cetak laporan agenda.</p>
                            <a href="{{ route('agenda.index') }}#cetak" class="btn btn-success">
                                <i class="bi bi-printer"></i> Cetak Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
