<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(RegisterUserRequest $request)
    {
        $validated = $request->validated();

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = $this->userRepository->create([
            'nickname' => $validated['nickname'],
            'avatar' => $avatarPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно зарегистрирован',
            'data' => [
                'id' => $user['id'],
                'nickname' => $user['nickname'],
                'avatar' => $user['avatar'] ? Storage::url($user['avatar']) : null,
                'created_at' => $user['created_at'],
            ],
        ], 201);
    }

    public function index()
    {
        $users = $this->userRepository->getAll();

        return view('users.index', compact('users'));
    }
}
