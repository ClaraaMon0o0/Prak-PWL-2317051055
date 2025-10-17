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

        .courses-container {
            max-width: 800px;
            width: 100%;
            margin: 20px auto;
            background: #FFFDF0;
            border: 3px solid #FFD700;
            border-radius: 24px;
            padding: 40px 30px;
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

        .course-table tbody tr {
            transition: all 0.3s ease;
        }

        .course-table tbody tr:hover {
            background: rgba(255, 215, 0, 0.05);
            transform: scale(1.01);
        }

        .course-name {
            text-align: left;
            font-weight: 500;
        }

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
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            background: rgba(255, 215, 0, 0.3);
            transform: translateY(-1px);
            color: #B8860B;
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
            cursor: pointer;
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

        .icon {
            color: #FFD700;
            font-size: 16px;
            text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
        }

        @media (max-width: 768px) {
            .courses-container {
                padding: 30px 20px;
                max-width: 95%;
            }
            
            .page-title {
                font-size: 28px;
            }
            
            .course-table {
                font-size: 14px;
            }
            
            .course-table th,
            .course-table td {
                padding: 12px 8px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn-edit,
            .btn-delete {
                justify-content: center;
                padding: 6px 12px;
            }
        }

        @media (max-width: 480px) {
            .course-table thead {
                display: none;
            }
            
            .course-table tr {
                display: block;
                margin-bottom: 20px;
                background: rgba(255, 215, 0, 0.05);
                border-radius: 12px;
                padding: 15px;
            }
            
            .course-table td {
                display: block;
                text-align: center;
                border: none;
                padding: 8px 0;
            }
            
            .course-table td:before {
                content: attr(data-label);
                font-weight: 600;
                color: #B8860B;
                display: block;
                margin-bottom: 5px;
            }
            
            .action-buttons {
                flex-direction: row;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="courses-container">
        {{-- Judul Halaman --}}
        <h1 class="page-title">
            <i class="fas fa-book me-2"></i>Daftar Mata Kuliah
        </h1>

        <div class="divider"></div>

        {{-- Notifikasi --}}
        <div class="alert-success">
            <i class="fas fa-check-circle icon"></i>
            <strong>Sukses!</strong> Data berhasil disimpan.
        </div>

        <div class="alert-danger">
            <i class="fas fa-exclamation-triangle icon"></i>
            <strong>Gagal!</strong> Terjadi kesalahan.
        </div>

        {{-- Tombol Tambah --}}
        <a href="#" class="btn-add">
            <i class="fas fa-plus-circle"></i>
            Tambah Mata Kuliah
        </a>

        {{-- Tabel Mata Kuliah --}}
        <table class="course-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="course-name">Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td data-label="No">1</td>
                    <td data-label="Nama Mata Kuliah" class="course-name">Pemrograman Web</td>
                    <td data-label="SKS"><span class="sks-badge">3</span></td>
                    <td data-label="Aksi">
                        <div class="action-buttons">
                            <a href="#" class="btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button class="btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td data-label="No">2</td>
                    <td data-label="Nama Mata Kuliah" class="course-name">Basis Data</td>
                    <td data-label="SKS"><span class="sks-badge">3</span></td>
                    <td data-label="Aksi">
                        <div class="action-buttons">
                            <a href="#" class="btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button class="btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td data-label="No">3</td>
                    <td data-label="Nama Mata Kuliah" class="course-name">Jaringan Komputer</td>
                    <td data-label="SKS"><span class="sks-badge">2</span></td>
                    <td data-label="Aksi">
                        <div class="action-buttons">
                            <a href="#" class="btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button class="btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- State Kosong --}}
        <!--
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <div>Belum ada data mata kuliah</div>
        </div>
        -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alert setelah 3 detik
        setTimeout(() => {
            document.querySelectorAll('.alert-success, .alert-danger').forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 3000);

        // Konfirmasi hapus
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Yakin ingin menghapus data ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>