<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->userModel  = new UserModel();
        $this->kelasModel = new Kelas();
    }

    // FORM CREATE USER
    public function create()
    {
        $data = [
            'title' => 'Create User',
            'kelas' => $this->kelasModel->getKelas(),
        ];

        return view('create_user', $data);
    }

    // LIST USER
    public function index()
    {
        $data = [
            'title' => 'List User',
            'users' => $this->userModel->getUser(),
        ];

        return view('list_user', $data);
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $this->userModel->create([
            'nama'     => $request->nama,
            'nim'      => $request->npm, // ✅ mapping sesuai modul
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->route('user.index');
    }
}
