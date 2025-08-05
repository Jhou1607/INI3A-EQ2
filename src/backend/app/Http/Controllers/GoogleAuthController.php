<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class GoogleAuthController extends Controller
{
    public function loginWithGoogle(Request $request)
    {
        // Configura o certificado SSL para requisições cURL (opcional)
        try {
            $cacertPath = config('ssl.cacert_path');
            if ($cacertPath && file_exists($cacertPath)) {
                curl_setopt_array(curl_init(), [
                    CURLOPT_CAINFO => $cacertPath,
                    CURLOPT_SSL_VERIFYPEER => config('ssl.verify_peer', true),
                    CURLOPT_SSL_VERIFYHOST => config('ssl.verify_peer_name', true) ? 2 : 0,
                ]);
            }
        } catch (\Exception $e) {
            // Ignora erros de configuração SSL
        }

        $validator = Validator::make($request->all(), [
            'google_id' => 'required|string',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'profile_picture' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            // Verifica se o usuário já existe pelo email
            $user = User::where('email', $request->email)->first();
            $isNewUser = false;

            if (!$user) {
                // Cria um novo usuário se não existir
                $user = User::create([
                    'name' => $request->name,
                    'surname' => $request->surname,
                    'email' => $request->email,
                    'google_id' => $request->google_id,
                    'profile_picture' => $request->profile_picture,
                    'password' => Hash::make(uniqid()), // Senha aleatória para usuários Google
                ]);
                $isNewUser = true;
            } else {
                // Atualiza o google_id se o usuário já existir
                $user->update([
                    'google_id' => $request->google_id,
                    'profile_picture' => $request->profile_picture,
                ]);
                $isNewUser = false;
            }

            // Gera o token JWT
            $token = Auth::login($user);

            return response()->json([
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth()->factory()->getTTL() * 60,
                'is_new_user' => $isNewUser,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'surname' => $user->surname,
                    'email' => $user->email,
                    'profile_picture' => $user->profile_picture,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao autenticar com Google',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 