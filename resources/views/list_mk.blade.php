@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #FFD700;
            font-family: 'Inter', sans-serif;
            text-align: center;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .courses-container {
            max-width: 800px;
            width: 100%;
            background: #FFFDF0;
            border: 3px solid #FFD700;
            border-radius: 24px;
            padding: 40px 30px;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            color: #B8860B;
            font-size: 32px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .divider {
            width: 60px;
            height: 3px;
            background: #FFD700;
            margin: 25px auto;
            border-radius: 3px;
        }

        .alert-success {
            background: rgba(255, 215, 0, 0.1);
            color: #5a3e36;
            padding: 16px 20px;
            border-radius: 16px;
            margin: 15px 0;
            border: 2px solid #FFD700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 4px 10px rgba(255, 215, 0, 0.15);
        }

        .alert-danger {
            background: rgba(255, 87, 87, 0.1);
            color: #5a3e36;
            padding: 16px 20px;
            border-radius: 16px;
            margin: 15px 0;
            border: 2px solid #FF5757;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 4px 10px rgba(255, 87, 87, 0.15);
        }

        .btn-add {
            background: rgba(255, 215, 0, 0.2);
            color: #B8860B;
            padding: 12px 24px;
            border-radius: 16px;
            border: 2px solid #FFD700;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(255, 215, 0, 0.15);
            transition: all 0.3s ease;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background: rgba(255, 215, 0, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 215, 0, 0.25);
            color: #B8860B;
        }

        .course-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .course-table thead {
            background: rgba(255, 215, 0, 0.2);
        }

        .course-table th {
            color: #B8860B;
            padding: 16px;
            border-bottom: 2px solid #FFD700;
            font-weight: 600;
            font-size: 16px;
        }

        .course-table td {
            padding: 16px;
            border-bottom: 1px solid rgba(255, 215, 0, 0.3);
            color: #5a3e36;
        }

        .course-table tbody tr:hover {
            background: rgba(255, 215, 0, 0.05);
            transform: scale(1.01);
            transition: 0.3s;
        }

        .course-name { text-align: left; font-weight: 500; }

        .sks-badge {
            background: rgba(255, 215, 0, 0.2);
            color: #B8860B;
            padding: 6px 12px;
            border-radius: 12px;
            border: 1px solid #FFD700;
            font-weight: 600;
            display: inline-block;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-edit {
            background: rgba(255, 215, 0, 0.2);
            color: #B8860B;
            padding: 8px 16px;
            border-radius: 12px;
            border: 1px solid #FFD700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: rgba(255, 215, 0, 0.3);
            transform: translateY(-1px);
        }

        .btn-delete {
            background: rgba(255, 87, 87, 0.1);
            color: #FF5757;
            padding: 8px 16px;
            border-radius: 12px;
            border: 1px solid #FF5757;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: rgba(255, 87, 87, 0.2);
            transform: translateY(-1px);
        }

        .empty-state {
            padding: 40px 20px;
            color: #B8860B;
            font-style: italic;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.7;
        }

        @media (max-width: 768px) {
            .courses-container { padding: 30px 20px; max-width: 95%; }
            .page-title { font-size: 28px; }
            .course-table { font-size: 14px; }
            .course-table th, .course-table td { padding: 12px 8px; }
            .action-buttons { flex-direction: column; gap: 8px; }
        }

        @media (max-width: 480px) {
            .course-table thead { display: none; }
            .course-table tr {
                display: block; margin-bottom: 20px;
                background: rgba(255, 215, 0, 0.05);
                border-radius: 12px; padding: 15px;
            }
            .course-table td {
                display: block; text-align: center;
                border: none; padding: 8px 0;
            }
            .course-table td:before {
                content: attr(data-label);
                font-weight: 600; color: #B8860B;
                display: block; margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="courses-container">
        <h1 class="page-title">Daftar Mata Kuliah</h1>
        <div class="divider"></div>

        @if(session('success'))
            <div class="alert-success">
                <i class="fa fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-danger">
                <i class="fa fa-times-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('mata_kuliah.create') }}" class="btn-add">
            <i class="fa fa-plus-circle"></i> Tambah Mata Kuliah
        </a>

        <table class="course-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mks as $index => $mk)
                <tr>
                    <td data-label="No">{{ $index + 1 }}</td>
                    <td data-label="Nama" class="course-name">{{ $mk->nama_mk }}</td>
                    <td data-label="SKS"><span class="sks-badge">{{ $mk->sks }}</span></td>
                    <td data-label="Aksi">
                        <div class="action-buttons">
                            <a href="{{ route('mata_kuliah.edit', $mk->uuid) }}" class="btn-edit">
                                <i class="fa fa-pen"></i> Edit
                            </a>
                            <form action="{{ route('mata_kuliah.destroy', $mk->uuid) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-state">
                        <i class="fa fa-book-open"></i><br>
                        Belum ada data mata kuliah
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
@endsection
