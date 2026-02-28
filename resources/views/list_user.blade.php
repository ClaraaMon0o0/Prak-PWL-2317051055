@extends('layouts.app')

@section('content')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #FFD700;
        font-family: 'Inter', sans-serif;
        padding: 20px;
        min-height: 100vh;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 25px 30px;
        background: #FFFDF0;
        border-radius: 20px;
        border: 3px solid #FFD700;
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
    }

    .title-container {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .title-icon {
        width: 60px;
        height: 60px;
        background: #FFD700;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
        border: 3px solid white;
    }

    .title {
        font-family: 'Playfair Display', serif;
        color: #B8860B;
        font-size: 36px;
        font-weight: 600;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    .add-button {
        padding: 14px 28px;
        background: #FFD700;
        border: none;
        border-radius: 12px;
        color: #5a3e36;
        font-size: 16px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .add-button:hover {
        background: #E6C200;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .table-container {
        background: #FFFDF0;
        border-radius: 20px;
        border: 3px solid #FFD700;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
        margin-bottom: 30px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table thead {
        background: linear-gradient(135deg, #FFD700, #E6C200);
    }

    .table th {
        padding: 20px;
        text-align: left;
        color: #5a3e36;
        font-weight: 600;
        font-size: 16px;
        border-bottom: 2px solid #FFD700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table tbody tr {
        border-bottom: 1px solid rgba(255, 215, 0, 0.3);
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: rgba(255, 215, 0, 0.1);
        transform: scale(1.01);
    }

    .table td {
        padding: 18px 20px;
        color: #5a3e36;
        font-size: 16px;
    }

    .badge {
        display: inline-block;
        padding: 6px 14px;
        background: rgba(255, 215, 0, 0.2);
        border-radius: 8px;
        font-weight: 500;
        border: 1px solid #FFD700;
        color: #5a3e36;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #B8860B;
    }

    .empty-icon {
        font-size: 60px;
        margin-bottom: 20px;
        color: #FFD700;
    }

    .empty-state h3 {
        font-size: 24px;
        margin-bottom: 10px;
        font-family: 'Playfair Display', serif;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #FFFDF0;
        padding: 25px;
        border-radius: 16px;
        border: 3px solid #FFD700;
        text-align: center;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-number {
        font-size: 36px;
        font-weight: 700;
        color: #B8860B;
        margin-bottom: 10px;
        font-family: 'Playfair Display', serif;
    }

    .stat-label {
        color: #5a3e36;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .action-btn {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .edit-btn {
        background: rgba(255, 215, 0, 0.2);
        color: #B8860B;
        border: 1px solid #FFD700;
    }

    .edit-btn:hover {
        background: #FFD700;
        color: white;
    }

    .delete-btn {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid #dc3545;
    }

    .delete-btn:hover {
        background: #dc3545;
        color: white;
    }

    .footer {
        text-align: center;
        color: #B8860B;
        padding: 20px;
        font-size: 14px;
        background: #FFFDF0;
        border-radius: 16px;
        border: 2px solid #FFD700;
        margin-top: 30px;
    }

    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        
        .title-container {
            flex-direction: column;
            gap: 15px;
        }
        
        .table {
            display: block;
            overflow-x: auto;
        }
        
        .table th,
        .table td {
            padding: 12px 15px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="container">
    <div class="header">
        <div class="title-container">
            <div class="title-icon">
                <i class="fas fa-users"></i>
            </div>
            <h1 class="title">Daftar Pengguna</h1>
        </div>
        
        <a href="{{ route('user.create') }}" class="add-button">
            <i class="fas fa-user-plus"></i>
            Tambah Pengguna Baru
        </a>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number">{{ $users->count() }}</div>
            <div class="stat-label">Total Pengguna</div>
        </div>
        
        @if($users->count() > 0)
        <div class="stat-card">
            <div class="stat-number">
                {{ $users->unique('nama_kelas')->count() }}
            </div>
            <div class="stat-label">Kelas Terdaftar</div>
        </div>
        @endif
    </div>

    <div class="table-container">
        @if($users->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 30%;">Nama</th>
                    <th style="width: 20%;">NPM</th>
                    <th style="width: 25%;">Kelas</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td><span class="badge">#{{ $user->id }}</span></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; background: rgba(255, 215, 0, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #B8860B;">
                                <i class="fas fa-user"></i>
                            </div>
                            <strong>{{ $user->nama }}</strong>
                        </div>
                    </td>
                    <td>{{ $user->npm }}</td>
                    <td>
                        <span style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 215, 0, 0.1); padding: 6px 12px; border-radius: 8px; border: 1px solid #FFD700;">
                            <i class="fas fa-graduation-cap"></i>
                            {{ $user->nama_kelas ?? 'Tidak ada kelas' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('user.edit', $user->id) }}" class="action-btn edit-btn">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users-slash"></i>
            </div>
            <h3>Belum Ada Data Pengguna</h3>
            <p style="margin-bottom: 20px; color: #5a3e36;">Mulai dengan menambahkan pengguna baru</p>
            <a href="{{ route('user.create') }}" class="add-button">
                <i class="fas fa-user-plus"></i>
                Tambah Pengguna Pertama
            </a>
        </div>
        @endif
    </div>
<script>
    // Animasi hover untuk tabel
    document.addEventListener('DOMContentLoaded', function() {
        const tableRows = document.querySelectorAll('.table tbody tr');
        
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
        
        // Tambahkan konfirmasi untuk delete
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>

@endsection