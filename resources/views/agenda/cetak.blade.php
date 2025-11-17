<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Agenda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { font-size: 12px; }
        }
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
    </style>
</head>
<body onload="window.print()">

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="header">
                <div class="row mb-3">
                    <div class="col-6 text-start">
                        <h4 class="mb-1">PT. SISTEM AGENDA INDONESIA</h4>
                        <p class="mb-0 small">Jl. Teknologi No. 123, Jakarta Selatan</p>
                        <p class="mb-0 small">Telp: (021) 12345678 | Email: info@sistemagenda.com</p>
                    </div>
                    <div class="col-6 text-end">
                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjRjNGNEY2Ii8+Cjx0ZXh0IHg9IjUwIiB5PSI1NSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjQwIiBmaWxsPSIjNjM3NDg5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5TQTwvdGV4dD4KPC9zdmc+" alt="Logo" style="width: 60px; height: 60px;">
                    </div>
                </div>

                <div class="text-center mb-3">
                    <h2 class="mb-2">LAPORAN DATA AGENDA</h2>
                    <p class="mb-0">Periode: {{ now()->format('F Y') }}</p>
                </div>

                <div class="row">
                    <div class="col-6 text-start">
                        <p class="mb-1"><strong>Dicetak Tanggal:</strong> {{ now()->format('d F Y') }}</p>
                        <p class="mb-1"><strong>Waktu Cetak:</strong> {{ now()->format('H:i:s') }}</p>
                        <p class="mb-0"><strong>Dicetak Oleh:</strong> {{ auth()->user()->name ?? 'Administrator' }}</p>
                    </div>
                    <div class="col-6 text-end">
                        <p class="mb-1"><strong>Total Data:</strong> {{ $data->count() }} agenda</p>
                        <p class="mb-1"><strong>Status:</strong> Final</p>
                        <p class="mb-0"><strong>Versi:</strong> 1.0</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="">
                        <tr>
                            <th class="text-center" style="width: 5%; font-weight: bold;">No</th>
                            <th style="width: 25%; font-weight: bold;">Judul Agenda</th>
                            <th style="width: 50%; font-weight: bold;">Keterangan</th>
                            <th style="width: 20%; font-weight: bold;">Tanggal Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $d)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $d->judul }}</td>
                            <td>{{ $d->keterangan }}</td>
                            <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Tidak ada data agenda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <p class="mb-0">Total Agenda: <strong>{{ $data->count() }}</strong></p>
            </div>
        </div>
    </div>
</div>

<div class="no-print text-center mt-4">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Cetak
    </button>
    <button onclick="window.close()" class="btn btn-secondary">
        <i class="bi bi-x-circle"></i> Tutup
    </button>
</div>

</body>
</html>
