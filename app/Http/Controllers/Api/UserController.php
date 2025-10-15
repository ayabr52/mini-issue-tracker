<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return User::all();
    }

    public function userWithCompleteIssue()
{
    return User::withCount([
        'issues as completed_issues_count' => fn($q) => $q->where('status', 'closed')
    ])->get();
}

// Create multiple users
    public function store(Request $request)
{
    $payload = is_array($request->all()) && array_is_list($request->all())
        ? $request->all()
        : [$request->all()];

    $users = collect($payload)->map(function ($data) {
        $validated = validator($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,member',
        ])->validate();

        return User::create($validated);
    });

    return response()->json($users, 201);
}


    public function show(User $user)
    {
        return $user;
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'role' => 'nullable|string|in:admin,member',
        ]);

        $user->update($validated);

        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(null, 204);
    }
}

