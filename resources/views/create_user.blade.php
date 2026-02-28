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
      text-align: center;
      padding: 20px;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      max-width: 500px;
      width: 100%;
      margin: 20px auto;
      background: #FFFDF0;
      border: 3px solid #FFD700;
      border-radius: 24px;
      padding: 40px 30px;
      box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
    }

    .title {
      font-family: 'Playfair Display', serif;
      color: #B8860B;
      font-size: 32px;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .form-group {
      margin-bottom: 25px;
      text-align: left;
    }

    .form-label {
      display: block;
      font-weight: 600;
      color: #5a3e36;
      margin-bottom: 8px;
      font-size: 18px;
    }

    .form-input {
      width: 100%;
      padding: 15px;
      border: 2px solid #FFD700;
      border-radius: 12px;
      background: rgba(255, 215, 0, 0.1);
      font-family: 'Inter', sans-serif;
      font-size: 16px;
      color: #5a3e36;
      transition: all 0.3s ease;
    }

    .form-input:focus {
      outline: none;
      border-color: #B8860B;
      box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.2);
      background: rgba(255, 215, 0, 0.15);
    }

    .form-select {
      width: 100%;
      padding: 15px;
      border: 2px solid #FFD700;
      border-radius: 12px;
      background: rgba(255, 215, 0, 0.1);
      font-family: 'Inter', sans-serif;
      font-size: 16px;
      color: #5a3e36;
      cursor: pointer;
      transition: all 0.3s ease;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23B8860B' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 16px;
    }

    .form-select:focus {
      outline: none;
      border-color: #B8860B;
      box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.2);
      background-color: rgba(255, 215, 0, 0.15);
    }

    .submit-btn {
      width: 100%;
      padding: 16px;
      background: #FFD700;
      border: none;
      border-radius: 12px;
      color: #5a3e36;
      font-size: 18px;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .submit-btn:hover {
      background: #E6C200;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .submit-btn:active {
      transform: translateY(0);
      box-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
    }

    .icon-container {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .form-icon {
      width: 80px;
      height: 80px;
      background: #FFD700;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      font-size: 40px;
      color: white;
      box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
      border: 3px solid white;
    }

    .info-text {
      color: #B8860B;
      margin-top: 25px;
      font-size: 15px;
      padding: 12px;
      background: rgba(255, 215, 0, 0.1);
      border-radius: 12px;
      border-left: 3px solid #FFD700;
    }

    @media (max-width: 480px) {
      .form-container {
        padding: 30px 20px;
        max-width: 90%;
      }
      
      .title {
        font-size: 28px;
      }
      
      .form-icon {
        width: 70px;
        height: 70px;
        font-size: 35px;
      }
    }
</style>

<div class="page-center">
    <div class="form-container fade-in">
        <div class="form-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        
        <h1 class="title">Tambah Pengguna Baru</h1>
        
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-input" placeholder="Masukkan nama lengkap" required>
            </div>
            
            <div class="form-group">
                <label for="npm" class="form-label">NPM</label>
                <input type="text" id="npm" name="npm" class="form-input" placeholder="Masukkan NPM" required>
            </div>
            
            <div class="form-group">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select name="kelas_id" id="kelas_id" class="form-select" required>
                    <option value="">Pilih Kelas</option>
                    @foreach ($kelas as $kelasItem)
                        <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn submit-btn">
                <i class="fas fa-save"></i> Simpan Data
            </button>
        </form>
        
        <p class="info-text">
            Pastikan data yang dimasukkan sudah benar sebelum disimpan.
        </p>
    </div>
</div>
@endsection