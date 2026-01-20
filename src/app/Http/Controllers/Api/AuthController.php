<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use App\Exceptions\UnauthorizedException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Exception;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Registra um novo usuário
     * POST /api/register
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->register($request->validated());
            
            return response()->json([
                'message' => 'Usuário criado com sucesso',
                'user' => [
                    'id' => $result['user']->id,
                    'name' => $result['user']->name,
                    'email' => $result['user']->email,
                ],
                'access_token' => $result['token'],
                'token_type' => 'Bearer',
            ], Response::HTTP_CREATED);
        } catch (Exception $e) {
            return $this->handleException($e, 'Erro ao registrar usuário');
        }
    }

    /**
     * Autentica um usuário e retorna um token
     * POST /api/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login(
                $request->email,
                $request->password
            );
            
            return response()->json([
                'message' => 'Login realizado com sucesso',
                'user' => [
                    'id' => $result['user']->id,
                    'name' => $result['user']->name,
                    'email' => $result['user']->email,
                ],
                'access_token' => $result['token'],
                'token_type' => 'Bearer',
            ], Response::HTTP_OK);
        } catch (UnauthorizedException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_UNAUTHORIZED);
        } catch (Exception $e) {
            return $this->handleException($e, 'Erro ao realizar login');
        }
    }

    /**
     * Retorna os dados do usuário autenticado
     * GET /api/user
     */
    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'user' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ]
        ], Response::HTTP_OK);
    }

    /**
     * Revoga todos os tokens do usuário (logout)
     * POST /api/logout
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $this->authService->logout($request->user());
            
            return response()->json([
                'message' => 'Logout realizado com sucesso'
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->handleException($e, 'Erro ao realizar logout');
        }
    }

    /**
     * Trata exceções e retorna resposta JSON adequada
     *
     * @param Exception $e
     * @param string $defaultMessage
     * @return JsonResponse
     */
    private function handleException(Exception $e, string $defaultMessage): JsonResponse
    {
        $code = $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR;
        
        if ($code >= 400 && $code < 600) {
            return response()->json([
                'message' => $e->getMessage() ?: $defaultMessage,
                'error' => config('app.debug') ? $e->getMessage() : null
            ], $code);
        }

        return response()->json([
            'message' => $defaultMessage,
            'error' => config('app.debug') ? $e->getMessage() : 'Erro interno do servidor'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
