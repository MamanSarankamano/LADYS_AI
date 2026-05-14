<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Identity;

use App\Domains\Identity\Services\AuthFlowService;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

final class AuthController extends ApiController
{
    public function register(Request $request, AuthFlowService $auth): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'first_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'last_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'phone' => ['sometimes', 'nullable', 'string'],
        ]);

        $user = $auth->register($validated);
        $token = $user->createToken('api')->plainTextToken;

        return $this->ok([
            'user' => $user->load('roles'),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(Request $request, AuthFlowService $auth): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = $auth->attemptLogin($validated);
        $token = $user->createToken('api')->plainTextToken;

        return $this->ok([
            'user' => $user->load('roles'),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->ok(['message' => 'Déconnexion effectuée.']);
    }

    public function me(Request $request): JsonResponse
    {
        return $this->ok($request->user()->load('roles'));
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'first_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'last_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'phone' => ['sometimes', 'nullable', 'string'],
            'preferred_locale' => ['sometimes', 'string', 'max:16'],
            'password' => ['sometimes', 'nullable', 'confirmed', Password::defaults()],
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->fill($validated);
        $user->save();

        return $this->ok($user->fresh()->load('roles'));
    }

    public function updateDiscreteMode(Request $request): JsonResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        $validated = $request->validate([
            'discrete_mode' => ['required', 'boolean'],
        ]);

        $user->discrete_mode = $validated['discrete_mode'];
        $user->save();

        return $this->ok(['discrete_mode' => $user->discrete_mode]);
    }

    public function verifyEmail(Request $request, int $id, string $hash): JsonResponse
    {
        if (! $request->hasValidSignature()) {
            return $this->error('Lien de vérification invalide ou expiré.', 403);
        }

        $user = User::query()->findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return $this->error('Lien de vérification invalide.', 403);
        }

        if ($user->hasVerifiedEmail()) {
            return $this->ok(['message' => 'Email déjà vérifié.']);
        }

        $user->markEmailAsVerified();

        return $this->ok(['message' => 'Email vérifié avec succès.']);
    }

    public function resendVerification(Request $request): JsonResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        if ($user->hasVerifiedEmail()) {
            return $this->ok(['message' => 'Email déjà vérifié.']);
        }

        $user->sendEmailVerificationNotification();

        return $this->ok(['message' => 'Email de vérification renvoyé.']);
    }

    public function forgotPassword(Request $request, AuthFlowService $auth): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $auth->sendPasswordResetLink($validated['email']);

        return $this->ok(['message' => 'Si un compte existe, un email de réinitialisation a été envoyé.']);
    }

    public function resetPassword(Request $request, AuthFlowService $auth): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $auth->resetPassword($validated);

        return $this->ok(['message' => 'Mot de passe mis à jour.']);
    }
}
