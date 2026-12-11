<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = Role::tryFrom($request->query('role', '')) ?? Role::Teacher;
        $year = Setting::currentYear();

        return view('users.index', [
            'role' => $role,
            'users' => User::where('role', $role)
                ->with([
                    'classrooms' => fn($query) => $query->where('academic_year', $year),
                    'teachings' => fn($query) => $query->whereRelation('classroom', 'academic_year', $year)->with('subject:id,name'),
                    'children',
                ])
                ->when($request->query('q'), fn($query, $term) => $query->where(fn($query) => $query
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")))
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->paginate(50)
                ->withQueryString(),
        ]);
    }

    public function create(Request $request)
    {
        return view('users.form', [
            'user' => new User(['role' => Role::tryFrom($request->query('role', '')) ?? Role::Teacher]),
        ]);
    }

    public function store(Request $request)
    {
        $user = User::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::enum(Role::class)],
            'password' => ['required', 'string', 'min:8'],
        ]));

        return redirect()->route('users.index', ['role' => $user->role->value])->with('status', "{$user->name} added.");
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user->load([
            'children',
            'classrooms',
            'teachings' => fn($query) => $query->whereRelation('classroom', 'academic_year', Setting::currentYear())->with('subject:id,name', 'classroom:id,name'),
        ])]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in($user->is($request->user()) ? [Role::Admin->value] : array_column(Role::cases(), 'value'))],
            'password' => ['nullable', 'string', 'min:8'],
        ], ['role.in' => "You can't change your own role."]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index', ['role' => $user->role->value])->with('status', "{$user->name} saved.");
    }

    // No hard deletes: a deactivated account keeps its history but can't log in or use the app.
    public function toggleActive(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', "You can't deactivate your own account.");
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', $user->is_active ? "{$user->name} can log in again." : "{$user->name} is deactivated.");
    }
}
