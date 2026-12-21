<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $log = LogAktivitas::with('user:id_user,nama,role')
            ->when($request->query('id_user'), fn ($x, $id) => $x->where('id_user', $id))
            ->orderByDesc('id_log')
            ->limit(1000)->get();

        return view('admin.log.index', [
            'log'      => $log,
            'userList' => User::orderBy('nama')->get(['id_user', 'nama']),
        ]);
    }
}
