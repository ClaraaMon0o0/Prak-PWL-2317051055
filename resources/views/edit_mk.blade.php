@extends('layouts.app')

@section('content')
<div class="form-wrapper">
    <div class="form-container">
        <h1 class="page-title">Edit Mata Kuliah</h1>
        <div class="divider"></div>

        {{-- Notifikasi Sukses/Error --}}
        @if (session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check icon"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-danger">
                <i class="fa-solid fa-triangle-exclamation icon"></i> Terdapat kesalahan input!
            </div>
        @endif

        <form action="{{ route('mata_kuliah.update', $mk->uuid) }}" method="POST" class="course-form">
            @csrf
            @method('PUT')

            <div class="mb-3 text-start">
                <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                <input type="text" id="nama_mk" name="nama_mk" class="form-control"
                       value="{{ old('nama_mk', $mk->nama_mk) }}" placeholder="Masukkan nama mata kuliah" required>
            </div>

            <div class="mb-4 text-start">
                <label for="sks" class="form-label">Jumlah SKS</label>
                <input type="number" id="sks" name="sks" class="form-control"
                       value="{{ old('sks', $mk->sks) }}" placeholder="Contoh: 3" min="1" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
                <a href="{{ route('mata_kuliah.index') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tambahkan gaya --}}
<style>
    body {
        background: #FFD700;
        font-family: 'Inter', sans-serif;
    }

    .form-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
        padding: 20px;
    }

    .form-container {
        background: #FFFDF0;
        border: 3px solid #FFD700;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
        padding: 40px 30px;
        width: 100%;
        max-width: 500px;
        text-align: center;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        color: #B8860B;
        font-size: 30px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .divider {
        width: 60px;
        height: 3px;
        background: #FFD700;
        margin: 0 auto 25px auto;
        border-radius: 3px;
    }

    .alert-success, .alert-danger {
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(255, 215, 0, 0.15);
    }

    .alert-success {
        background: rgba(255, 215, 0, 0.15);
        border: 2px solid #FFD700;
        color: #5a3e36;
    }

    .alert-danger {
        background: rgba(255, 87, 87, 0.1);
        border: 2px solid #FF5757;
        color: #5a3e36;
    }

    .icon {
        color: #FFD700;
        font-size: 16px;
    }

    .form-label {
        font-weight: 600;
        color: #B8860B;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #FFD700;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        box-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
        border-color: #FFC107;
    }

    .form-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-submit {
        background: rgba(255, 215, 0, 0.2);
        color: #B8860B;
        border: 2px solid #FFD700;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-submit:hover {
        background: rgba(255, 215, 0, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 215, 0, 0.25);
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.6);
        color: #B8860B;
        border: 2px solid #FFD700;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back:hover {
        background: rgba(255, 215, 0, 0.2);
        transform: translateY(-2px);
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 30px 20px;
        }

        .page-title {
            font-size: 26px;
        }
    }
</style>
@endsection
