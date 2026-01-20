<?php

namespace App\Services;

use App\Models\User;
use App\Exceptions\UnauthorizedException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class AuthService
{
    /**
     * Registra um novo usuário
     *
     * @param array $data
     * @return array ['user' => User, 'token' => string]
     * @throws Exception
     */
    public function register(array $data): array
    {
        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token,
            ];
        } catch (Exception $e) {
            Log::error('Erro ao registrar usuário: ' . $e->getMessage());
            throw new Exception('Erro ao registrar usuário', 500, $e);
        }
    }

    /**
     * Autentica um usuário e retorna token
     *
     * @param string $email
     * @param string $password
     * @return array ['user' => User, 'token' => string]
     * @throws Exception
     */
    public function login(string $email, string $password): array
    {
        try {
            $user = User::where('email', $email)->first();

            if (!$user || !Hash::check($password, $user->password)) {
                throw new UnauthorizedException();
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token,
            ];
        } catch (UnauthorizedException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('Erro ao realizar login: ' . $e->getMessage());
            throw new Exception('Erro ao realizar login', 500, $e);
        }
    }

    /**
     * Revoga o token atual do usuário
     *
     * @param User $user
     * @return void
     * @throws Exception
     */
    public function logout(User $user): void
    {
        try {
            $user->currentAccessToken()->delete();
        } catch (Exception $e) {
            Log::error('Erro ao realizar logout: ' . $e->getMessage());
            throw new Exception('Erro ao realizar logout', 500, $e);
        }
    }
}
