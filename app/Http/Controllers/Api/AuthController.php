<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends BaseController
{
    public function register(ClientRequest $request){
        $validatedData = $request->validated();

        try {
            DB::Transaction(function () use ($validatedData, &$user, &$client) {
                $email = Str::of(strtolower($validatedData['prenom']) . '.' . strtolower($validatedData['nom']) . '@domain.fr')->ascii();
                $rules = ['email' => 'unique:users,email'];
                $input = ['email' => $email];
                if(!Validator::make($input, $rules, ['unique' => 'L\'adresse mail est déjà utilisée'])->passes()) {
                    throw new \Exception('Email already exists.');
                }
                $user = User::create([
                    'nom' => $validatedData['nom'],
                    'prenom' => $validatedData['prenom'],
                    'email' => $email,
                    'password' => Hash::make($validatedData['password']),
                ]);
                $client = Client::create([
                    'nom' => $validatedData['nom'],
                    'prenom' => $validatedData['prenom'],
                    'adresse' => $validatedData['adresse'],
                    'code_postal' => $validatedData['code_postal'],
                    'ville' => $validatedData['ville'],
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
}
