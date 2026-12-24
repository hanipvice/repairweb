<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        return view('user_management.index');
    }

    public function loadData(Request $request)
    {
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $dir    = $request->input('order.0.dir', 'desc');

        $query = User::query();

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%");
            });
        }

        $totalData     = User::count();
        $totalFiltered = $query->count();

        $users = $query->orderBy('id', $dir)->offset($start)->limit($limit)->get();

        $data = [];
        foreach ($users as $user) {
            if ($user->role === 'administrator') {
                $roleBadge = '<span class="badge badge-danger">Administrator</span>';
            } elseif ($user->role === 'staff') {
                $roleBadge = '<span class="badge badge-success">Staff</span>';
            } elseif ($user->role === 'teknisi') {
                $roleBadge = '<span class="badge badge-warning">Teknisi</span>';
            } else {
                $roleBadge = '<span class="badge badge-info">Viewer</span>';
            }

            $isSelf = $user->id === Auth::id();
            $actions = '<a href="' . route('user-management.edit', $user->id) . '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>';
            if (!$isSelf) {
                $actions .= ' <button class="btn btn-sm btn-danger btn-delete" data-id="' . $user->id . '"><i class="fas fa-trash"></i> Hapus</button>';
            }

            $data[] = [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'role'       => $roleBadge,
                'created_at' => $user->created_at ? $user->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') : '-',
                'Action'     => $actions,
            ];
        }

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => intval($totalData),
            'recordsFiltered' => intval($totalFiltered),
            'data'            => $data,
        ]);
    }

    public function create()
    {
        return view('user_management.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:6|confirmed',
            'role'                  => 'required|in:administrator,staff,teknisi,viewer',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('user-management')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user_management.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6|confirmed',
            'role'     => 'required|in:administrator,staff,teknisi,viewer',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Jika user mengedit datanya sendiri, refresh sesi agar perubahan role langsung berlaku
        if ($user->id === Auth::id()) {
            Auth::login($user);
        }

        return redirect()->route('user-management')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if ($id == Auth::id()) {
            return response()->json(['error' => 'Anda tidak dapat menghapus akun sendiri.'], 422);
        }

        User::findOrFail($id)->delete();
        return response()->json(['success' => 'User berhasil dihapus.']);
    }
}
