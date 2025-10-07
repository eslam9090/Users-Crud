<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['name' => 'Eslam', 'email' => 'eslam@gmail.com'],
            ['name' => 'Ahmed', 'email' => 'ahmed@gmail.com'],
            ['name' => 'Yakoub', 'email' => 'yakoub@gmail.com'],
        ];

        return view('users', compact('users'));
    }

    public function store(Request $request)
    {
        // No persistence: handled client-side. Stub for API compatibility.
        return response()->json(['ok' => true]);
    }

    public function update(Request $request, string $id)
    {
        return response()->json(['ok' => true]);
    }

    public function destroy(string $id)
    {
        return response()->json(['ok' => true]);
    }
}
