<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $members = User::query()
            ->where('role', 'siswa')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('student_number', 'like', "%{$search}%")
                        ->orWhere('class_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search'));
    }

    public function create(): View
    {
        return view('admin.members.create', ['member' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMember($request);
        $profilePhoto = $validated['profile_photo'] ?? null;
        unset($validated['profile_photo']);

        $member = User::create([
            ...$validated,
            'role' => 'siswa',
        ]);

        if ($profilePhoto) {
            $member->storeProfilePhoto($profilePhoto);
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data user berhasil ditambahkan.');
    }

    public function edit(User $member): View
    {
        abort_unless($member->isStudent(), 404);

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->isStudent(), 404);

        $validated = $this->validateMember($request, $member);
        $profilePhoto = $validated['profile_photo'] ?? null;
        unset($validated['profile_photo']);

        $member->update([
            ...$validated,
            'role' => 'siswa',
        ]);

        if ($profilePhoto) {
            $member->storeProfilePhoto($profilePhoto);
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $member): RedirectResponse
    {
        abort_unless($member->isStudent(), 404);

        if ($member->borrowings()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'User tidak bisa dihapus karena masih memiliki pinjaman aktif.');
        }

        $member->deleteProfilePhoto();
        $member->delete();

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data user berhasil dihapus.');
    }

    private function validateMember(Request $request, ?User $member = null): array
    {
        $passwordRules = $member
            ? ['nullable', 'confirmed', 'min:6']
            : ['required', 'confirmed', 'min:6'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($member?->id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($member?->id),
            ],
            'student_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'student_number')->ignore($member?->id),
            ],
            'class_name' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'password' => $passwordRules,
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }
}
