<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserRequest;
use App\Http\Requests\Api\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', User::class);

        $authUser = $request->user();

        $admins = User::query()->where('id', '!=', $authUser->id)->when(! $authUser->is_protected, fn ($query) => $query->where('role','sub'))->orderBy('fullname')->paginate(10);

        $admins->getCollection()->transform(fn (User $user) => $this->formatUser($user));

        return response()->json([
            'data' => $admins,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $role = $validated['role'];
        $isProtected = (bool) ($validated['is_protected'] ?? false);

        Gate::authorize('create', [User::class, $role, $isProtected]);

        if ($role === 'sub' && $isProtected) {
            throw ValidationException::withMessages([
                'is_protected' => 'Sub admins cannot be protected.',
            ]);
        }

        $admin = User::create([
            'fullname' => $validated['fullname'],
            'matricule' => $validated['matricule'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $role,
            'is_protected' => $role === 'super' ? $isProtected : false,
        ]);

        return response()->json([
            'message' => 'Admin created successfully.',
            'data' => $this->formatUser($admin),
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, User $admin): JsonResponse
    {
        $authUser = $request->user();

        if ($authUser->id === $admin->id) {
            throw ValidationException::withMessages([
                'admin' => 'Use the profile page to view your own account.',
            ]);
        }

        Gate::authorize('view', $admin);

        if (! $authUser->is_protected && $admin->role !== 'sub') {
            abort(403, 'You can only view sub admins.');
        }

        return response()->json([
            'data' => $this->formatUser($admin),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $admin): JsonResponse
    {
        $authUser = $request->user();
        $validated = $request->validated();

        if ($authUser->id === $admin->id) {
            throw ValidationException::withMessages([
                'admin' => 'Use the profile page to update your own account.'
            ]);
        }

        Gate::authorize('update', $admin);

        if (! $authUser->is_protected) {
            if ($admin->role !== 'sub') {
                abort(403, 'You can only manage sub admins.');
            }
            if (isset($validated['role']) && $validated['role'] !== 'sub') {
                abort(403, 'You are not authorized to change sub admins role.');
            }
            if (array_key_exists('is_protected', $validated)) {
                abort(403, 'You are not authorized to protect an admin.');
            }
        }

        $nextRole = $validated['role'] ?? $admin->role;
        $nextProtected = array_key_exists('is_protected', $validated) ? (bool) $validated['is_protected'] : $admin->is_protected;

        if ($nextRole === 'sub' && $nextProtected) {
            throw ValidationException::withMessages([
                'is_protected' => 'Sub admins cannot be protected.',
            ]);
        }

        if (
            $admin->is_protected
            && ($nextProtected === false || $nextRole !== 'super')
            && $this->protectedAdminsCount() <= 1
        ) {
            abort(422, 'At least one protected admin must remain.');
        }
//
//         $protectedCount = User::query()->where('is_protected', true)->count();
//
//         $willRemoveProtection = $admin->is_protected && ($nextProtected === false || $nextRole !== 'super');
//
//         if ($willRemoveProtection && $protectedCount <= 1) {
//             abort(422, 'At least one protected admin must remain.');
//         }

        $admin->fullname = $validated['fullname'] ?? $admin->fullname;
        $admin->matricule = $validated['matricule'] ?? $admin->matricule;
        $admin->email = $validated['email'] ?? $admin->email;
        $admin->password = $validated['password'] ?? $admin->password;
        $admin->role = $validated['role'] ?? $admin->role;
        $admin->is_protected = $validated['is_protected'] ?? $admin->is_protected;
        $admin->save();

        return response()->json([
            'message' => 'Admin updated successfully.',
            'data' => $this->formatUser($admin),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $admin): JsonResponse
    {
        $authUser = $request->user();

        if ($authUser->id === $admin->id) {
            throw ValidationException::withMessages([
                'admin' => 'Use the profile page to delete your own account.',
            ]);
        }

        Gate::authorize('delete', $admin);

        if ($admin->is_protected && $this->protectedAdminsCount() <= 1) {
            abort(422, 'At least one protected admin must remain.');
        }

//         if ($admin->is_protected) {
//             $protectedCount = User::query()->where('is_protected', true)->count();
//
//             if ($protectedCount <= 1) {
//                 abort(422, 'At least one protected admin must remain.');
//             }
//         }

        $admin->delete();

        return response()->json([
            'message' => 'Admin deleted successfully.',
        ]);
    }

    private function protectedAdminsCount() : int
    {
        return User::query()->where('is_protected', true)->count();
    }

    private function formatUser (User $user): array
    {
        return [
            'id' => $user->id,
            'fullname' => $user->fullname,
            'matricule' => $user->matricule,
            'email' => $user->email,
            'role' => $user->role,
            'is_protected' => $user->is_protected,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];
    }
}
