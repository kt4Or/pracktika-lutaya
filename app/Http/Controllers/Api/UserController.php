<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // Получение всех пользователей
    public function index()
    {
        return response()->json(User::all());
    }

    // Создание нового пользователя
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => ['required', Password::defaults()],
            'status' => 'required|string' 
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
        ]);

        return response()->json(['message' => 'Пользователь создан', 'user' => $user], 201);
    }

    // Обновление данных пользователя (кроме пароля)
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'email' => 'string|email|unique:users,email,' . $user->id,
            'status' => 'string'
        ]);

        $user->update($validated);
        return response()->json(['message' => 'Данные обновлены', 'user' => $user]);
    }

    // Изменение пароля
    public function changePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        return response()->json(['message' => 'Пароль успешно изменен']);
    }

    // Удаление пользователя
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Вы не можете удалить сами себя'], 403);
        }
        
        $user->delete();
        return response()->json(['message' => 'Пользователь удален']);
    }
}
