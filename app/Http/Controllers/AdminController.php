<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with summary statistics and student list.
     */
    public function index(): View
    {
        $students = User::where('role', 'user')->latest()->get();

        $stats = [
            'total_students' => $students->count(),
            'total_sessions' => ChatSession::count(),
            'total_messages' => ChatMessage::count(),
        ];

        return view('admin.students.index', compact('students', 'stats'));
    }

    /**
     * Store a newly created student account (role = user).
     */
    public function storeStudent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Update an existing student account (role = user).
     */
    public function updateStudent(Request $request, int $id): RedirectResponse
    {
        $student = User::findOrFail($id);

        if ($student->id === Auth::id() || $student->role === 'admin') {
            return redirect()
                ->route('admin.students.index')
                ->with('error', 'Aksi ditolak: Anda tidak dapat mengubah akun sendiri atau sesama Admin.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $student->name = $validated['name'];
        $student->email = $validated['email'];

        if (! empty($validated['password'])) {
            $student->password = Hash::make($validated['password']);
        }

        $student->save();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Delete a student account (role = user).
     */
    public function destroyStudent(int $id): RedirectResponse
    {
        $student = User::findOrFail($id);

        if ($student->id === Auth::id() || $student->role === 'admin') {
            return redirect()
                ->route('admin.students.index')
                ->with('error', 'Aksi ditolak: Anda tidak dapat menghapus akun sendiri atau sesama Admin.');
        }

        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
