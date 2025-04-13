<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ClientRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\ClientResource;
use App\Http\Resources\PersonneResource;
use App\Http\Resources\UserResource;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends BaseController
{
    public function register(ClientRequest $request) : JsonResponse{
        $validatedData = $request->validate(array_merge($request->rules(), [
            'password' => 'required|string|min:8|confirmed',
        ]));
        try {
            DB::Transaction(function () use ($validatedData, &$user, &$client) {
                $email = Str::of(strtolower($validatedData['prenom_client']) . '.' . strtolower($validatedData['nom_client']) . '@domain.fr')->ascii();
                $rules = ['email_client' => 'unique:users,email'];
                $input = ['email_client' => $email];
                if(!Validator::make($input, $rules, ['unique' => 'L\'adresse mail est déjà utilisée'])->passes()) {
                    throw new \Exception('Email already exists.');
                }
                $user = User::create([
                    'nom' => $validatedData['nom_client'],
                    'prenom' => $validatedData['prenom_client'],
                    'email' => $email,
                    'password' => Hash::make($validatedDataUser['password']),
                ]);
                $client = Client::create([
                    'nom_client' => $validatedData['nom_client'],
                    'prenom_client' => $validatedData['prenom_client'],
                    'adresse_client' => $validatedData['adresse_client'],
                    'code_postal_client' => $validatedData['code_postal_client'],
                    'ville_client' => $validatedData['ville_client'],
                    'user_id' => $user->id,
                ]);
            });
        }catch (\Exception $e){
            DB::rollBack();
            return $this->sendError('Error.', ['error' => $e->getMessage()], 422);
        }

        $success['token'] = $user->createToken('auth_token')->plainTextToken;
        $success['token_type'] = 'Bearer';
        $success['client'] = new ClientResource($client);

        return $this->sendResponse($success, 'Personne register successfully.');
    }

    /**
     * Handle the login request.
     *
     * @param Request $request The incoming request instance.
     * @return JsonResponse The response containing the authentication token or error message.
     */
    public function login(Request $request): JsonResponse {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }

        $user = Auth::user();
        $success['user'] = new UserResource($user);
        $success['token'] = $user->createToken('auth_token')->plainTextToken;
        $success['token_type'] = 'Bearer';

        return $this->sendResponse($success, 'User login successfully.');
    }

    /**
     * Get the authenticated user's information.
     *
     * @param Request $request The incoming request instance.
     * @return JsonResponse The response containing the authenticated user's information.
     */
    public function me(Request $request): JsonResponse {
        $client = $request->user()->client;
        if ($client) {
            $success['client'] = new ClientResource($client);
            return $this->sendResponse($success, 'Client information.');
        }
        $success['user'] = new UserResource(Auth::user());
        return $this->sendResponse($success, 'User information.');
    }

    /**
     * Handle the logout request.
     *
     * @return JsonResponse The response confirming the user has been logged out.
     */
    public function logout(): JsonResponse {
        auth()->user()->tokens()->delete();
        return $this->sendResponse([], 'Logged out successfully.');
    }

    /**
     * Get the authenticated user's information.
     *
     * @param Request $request The incoming request instance.
     * @return JsonResponse The response containing the authenticated user's information.
     */
    public function refresh() {
        $success['token'] = Auth::user()->createToken('auth_token')->plainTextToken;
        $success['token_type'] = 'Bearer';
        $success['user'] = Auth::user();
        return $this->sendResponse($success, 'User token refresh information.');
    }
}
