<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $query = User::with('expenses');

        if (request()->has('all') || request()->query('paginate') === 'false') {
            return UserResource::collection($query->get());
        }

        return UserResource::collection($query->paginate(15));
    }

    public function store(StoreUserRequest $request)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        $user->load('expenses');

        Cache::forget('total_users');

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    public function show(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $user->load('expenses');
        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        $user->load('expenses');

        return new UserResource($user);
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $user->delete();

        Cache::forget('total_users');
        Cache::forget('total_expenses');
        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');

        return response()->noContent();
    }
}
