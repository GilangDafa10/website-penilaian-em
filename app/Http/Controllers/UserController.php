<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['search' => 'nullable|string|max:100', 'role' => 'nullable|integer|exists:roles,id']);
        $search = trim($filters['search'] ?? '');
        $users = User::with(['jabatan', 'role'])
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->leftJoin('jabatans', 'users.id_jabatan', '=', 'jabatans.id_jabatan')
            ->when($search !== '', fn ($query) => $query->where(fn ($names) => $names
                ->where('users.nama', 'like', '%'.$search.'%')->orWhere('users.nim', 'like', '%'.$search.'%')))
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('users.role_id', $role))
            ->orderBy('roles.id')->orderBy('jabatans.bidang')->orderBy('jabatans.divisi')
            ->orderBy('users.id_user')->select('users.*')->paginate(20)->withQueryString();

        return Inertia::render('UserControl/Index', [
            'users' => $users,
            'roles' => Role::all(),
            'jabatans' => Jabatan::orderBy('bidang')->orderBy('divisi')->orderBy('nama_jabatan')->get(),
            'openCreate' => $request->boolean('create'),
            'filters' => ['search' => $search, 'role' => $filters['role'] ?? null],
        ]);
    }

    public function create()
    {
        return redirect()->route('userControl.index', ['create' => 1]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:20|unique:users,nim',
            'nama' => 'required|string|max:100',
            'password' => 'required|string|min:6|max:255',
            'role_id' => 'required|integer|exists:roles,id',
            'id_jabatan' => 'nullable|integer|exists:jabatans,id_jabatan',
            'return_context' => 'sometimes|array:search,role,page',
            'return_context.search' => 'nullable|string|max:100',
            'return_context.role' => 'nullable|integer|exists:roles,id',
            'return_context.page' => 'nullable|integer|min:1|max:2147483647',
        ]);
        $context = array_filter($data['return_context'] ?? [], fn ($value) => $value !== null && $value !== '');
        unset($data['return_context']);
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('userControl.index', $context)
            ->with('success', 'Pengguna berhasil ditambahkan.')
            ->with('toast_id', (string) Str::uuid());
    }

    public function edit(string $id_user)
    {
        return Inertia::render('UserControl/Edit', [
            'user' => User::with('jabatan', 'role')->findOrFail($id_user),
            'jabatans' => Jabatan::all(),
            'roles' => Role::all(),
        ]);
    }

    public function update(Request $request, string $id_user)
    {
        $existing = User::findOrFail($id_user);
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => ['required', 'string', 'max:20', Rule::unique('users', 'nim')->ignore($existing)],
            'password' => 'nullable|string|min:6|max:255',
            'id_jabatan' => 'nullable|integer|exists:jabatans,id_jabatan',
            'role_id' => 'required|integer|exists:roles,id',
            'return_context' => 'sometimes|array:search,role,page',
            'return_context.search' => 'nullable|string|max:100',
            'return_context.role' => 'nullable|integer|exists:roles,id',
            'return_context.page' => 'nullable|integer|min:1|max:2147483647',
        ]);

        $context = array_filter($data['return_context'] ?? [], fn ($value) => $value !== null && $value !== '');
        unset($data['return_context']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        DB::transaction(function () use ($id_user, $data) {
            // Serialize changes that could remove the final Admin.
            Role::where('nama_role', 'Admin')->lockForUpdate()->first();
            $user = User::with('role')->lockForUpdate()->findOrFail($id_user);

            if ((int) $data['role_id'] !== (int) $user->role_id) {
                $this->assertAnotherAdminExists($user);
            }

            $user->update($data);
        });

        return redirect()->route('userControl.index', $context)
            ->with('success', 'Pengguna berhasil diperbarui.')
            ->with('toast_id', (string) Str::uuid());
    }

    public function destroy(Request $request, string $id_user)
    {
        DB::transaction(function () use ($request, $id_user) {
            Role::where('nama_role', 'Admin')->lockForUpdate()->first();
            $user = User::with('role')->lockForUpdate()->findOrFail($id_user);

            if ($request->user()->is($user)) {
                throw ValidationException::withMessages(['error' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
            }

            $this->assertAnotherAdminExists($user);
            $user->delete();
        });

        return redirect()->route('userControl.index')
            ->with('success', 'Pengguna berhasil dihapus.')
            ->with('toast_id', (string) Str::uuid());
    }

    private function assertAnotherAdminExists(User $user): void
    {
        if ($user->role?->nama_role === 'Admin'
            && ! User::where('role_id', $user->role_id)->whereKeyNot($user->getKey())->exists()) {
            throw ValidationException::withMessages(['error' => 'Admin terakhir tidak dapat dihapus atau diubah menjadi role lain.']);
        }
    }
}
