<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MobileAuthController extends Controller
{
    /**
     * Authenticate a farm worker for the mobile app.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where(function ($query) use ($credentials) {
                $query->where('username', $credentials['login'])
                    ->orWhere('contact_number', $credentials['login']);
            })
            ->where('role', 'Farm Worker')
            ->first();

        if (! $user || ! $user->is_active || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Invalid farm worker credentials.',
            ]);
        }

        $plainToken = Str::random(80);

        $user->forceFill([
            'api_token' => hash('sha256', $plainToken),
        ])->save();

        return response()->json([
            'token' => $plainToken,
            'user' => $this->userPayload($user),
        ]);
    }

    /**
     * Clear the current mobile token.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $this->userFromToken($request);

        if ($user) {
            $user->forceFill(['api_token' => null])->save();
        }

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    /**
     * Return the authenticated farm worker.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $this->requireFarmWorker($request);

        return response()->json([
            'user' => $this->userPayload($user),
        ]);
    }

    /**
     * Build a small dashboard payload for the farm worker app.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $user = $this->requireFarmWorker($request);

        return response()->json([
            'user' => $this->userPayload($user),
            'summary' => [
                'assigned_plots' => 4,
                'pending_tasks' => 3,
                'completed_today' => 7,
                'crop_health' => 'Good',
            ],
            'tasks' => [
                [
                    'title' => 'Inspect sugarcane field A',
                    'time' => '8:00 AM',
                    'status' => 'Pending',
                ],
                [
                    'title' => 'Record soil moisture',
                    'time' => '10:30 AM',
                    'status' => 'Pending',
                ],
                [
                    'title' => 'Upload pest monitoring notes',
                    'time' => '2:00 PM',
                    'status' => 'Pending',
                ],
            ],
        ]);
    }

    private function requireFarmWorker(Request $request): User
    {
        $user = $this->userFromToken($request);

        if (! $user || ! $user->is_active || $user->role !== 'Farm Worker') {
            abort(response()->json(['message' => 'Unauthenticated.'], 401));
        }

        return $user;
    }

    private function userFromToken(Request $request): ?User
    {
        $token = $request->bearerToken();

        if (! $token) {
            return null;
        }

        return User::where('api_token', hash('sha256', $token))->first();
    }

    /**
     * @return array<string, mixed>
     */
    private function userPayload(User $user): array
    {
        return [
            'user_id' => $user->user_id,
            'full_name' => $user->full_name,
            'username' => $user->username,
            'role' => $user->role,
            'contact_number' => $user->contact_number,
        ];
    }
}
