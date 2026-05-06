<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthMutator
{
    /**
     * @param  array<string, mixed>  $args
     *
     * @throws ValidationException
     */
    public function register($_, array $args): array
    {
        $validated = Validator::make($args, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ])->validate();

        $user = User::query()->create($validated);
        $token = $user->createToken('graphql')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     *
     * @throws ValidationException
     */
    public function login($_, array $args): array
    {
        $validated = Validator::make($args, [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ])->validate();

        if (! Auth::attempt($validated)) {
            throw ValidationException::withMessages([
                'credentials' => 'Invalid credentials provided.',
            ]);
        }

        /** @var User $user */
        $user = User::query()->where('email', $validated['email'])->firstOrFail();
        $token = $user->createToken('graphql')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user,
        ];
    }
}
