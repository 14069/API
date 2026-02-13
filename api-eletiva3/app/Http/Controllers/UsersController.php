<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index()
    {
        return response()->json(User::all());
    }

    public function store(Request $request) {

        $user = User::create([
            "name"=>$request->input("name"),
            "email"=>$request->input("email"),
            "password"=>$request->input("password"),
        ]);

        return response()->json($user, 201);

    }

    public function update(Request $request, User $user) {
        $user->update($request->all()); 
        return $user;
    }

    public function remove(User $user) {
        $user->delete();
        return response()->json(['message' => 'Removido com sucesso']);
    }
}