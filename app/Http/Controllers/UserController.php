<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Exibe o formulário de cadastro de usuário
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Processa os dados do formulário
     */
    public function store(Request $request)
    {
        try {
            // Validação dos dados
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);
            
            // Cria o usuário no banco de dados
            $user = \App\Models\User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => bcrypt($validatedData['password']),
            ]);
            
            // Retorna os dados para serem exibidos em um alert via JavaScript
            return response()->json([
                'success' => true,
                'message' => 'Cadastro realizado com sucesso!',
                'name' => $user->name,
                'email' => $user->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao processar cadastro: ' . $e->getMessage()
            ], 422);
        }
    }
    
    /**
     * Mostra o formulário de edição do usuário
     */
    public function edit()
    {
        $user = auth()->user();
        return view('users.edit', compact('user'));
    }
    
    /**
     * Atualiza os dados do usuário
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        
        try {
            // Validação dos dados
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
                'password' => 'nullable|string|min:8|confirmed',
            ]);
            
            // Atualiza os dados do usuário
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            
            if (!empty($validatedData['password'])) {
                $user->password = bcrypt($validatedData['password']);
            }
            
            $user->save();
            
            return redirect()->route('user.edit')->with('success', 'Perfil atualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erro ao atualizar perfil: ' . $e->getMessage()]);
        }
    }
}
