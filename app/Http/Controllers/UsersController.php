<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Http\Requests\User\Store;
use App\Http\Requests\User\Update;

class UsersController extends Controller
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $users = $this->service->showAllUsers();

        return view('Pages.Users.index', compact('users'));
    }

    public function create()
    {
        return view('Pages.Users.create');
    }

    public function edit($id)
    {
        try {
            $details = $this->service->getUserDetails($id);

            return view('Pages.Users.edit', compact('details'));
        } catch (\Throwable $e) {
            return redirect()->route('users.index')->with('error', 'Unable to load user details. Please try again.');
        }
    }

    public function store(Store $request)
    {
        try {
            $this->service->store($request->validated());

            return redirect()->route('users.index')->with('success', 'User created successfully.');
        } catch (\Throwable $e) {
            return back()->withInput($request->except(['password', 'password_confirmation']))->with('error', 'Unable to create user. Please try again.');
        }
    }

    public function update(Update $request, $id)
    {
        try {
            $this->service->update($request->validated(), $id);

            return redirect()->route('users.index')->with('success', 'User updated successfully.');
        } catch (\Throwable $e) {
            return back()->withInput($request->except(['password', 'password_confirmation']))->with('error', 'Unable to update user. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $user = $this->service->getUserDetails($id);

            $user->delete();

            return redirect()->route('users.index')->with('success', 'User deleted successfully.');
        } catch (\Throwable $e) {
            return redirect()->route('users.index')->with('error', 'Unable to delete user. Please try again.');
        }
    }
}
