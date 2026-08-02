<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Role;
use App\Models\User;

class UserController extends Controller
{
    public function index(): void
    {
        $this->view('users.index', [
            'title' => 'Users',
            'users' => User::withRole(),
        ]);
    }

    public function create(): void
    {
        $this->view('users.form', [
            'title' => 'Add User',
            'user' => null,
            'roles' => Role::all('name ASC'),
        ]);
    }

    public function store(): void
    {
        $data = $this->validated();
        if ($data === null) {
            return;
        }

        $data['password_hash'] = password_hash($this->input('password'), PASSWORD_DEFAULT);
        User::insert($data);

        $this->flash('success', 'User created successfully.');
        $this->redirect('/users');
    }

    public function edit(string $id): void
    {
        $user = User::find((int) $id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('/users');
        }

        $this->view('users.form', [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => Role::all('name ASC'),
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->validated(true);
        if ($data === null) {
            return;
        }

        if ($this->input('password')) {
            $data['password_hash'] = password_hash($this->input('password'), PASSWORD_DEFAULT);
        }

        User::update((int) $id, $data);

        $this->flash('success', 'User updated successfully.');
        $this->redirect('/users');
    }

    private function validated(bool $isUpdate = false): ?array
    {
        $v = Validator::make($_POST)
            ->required('name', 'Name')
            ->required('username', 'Username')
            ->required('email', 'Email')
            ->email('email')
            ->required('role_id', 'Role');

        if (!$isUpdate) {
            $v->required('password', 'Password');
        }

        if ($v->fails()) {
            $this->flash('error', implode(' ', $v->errors()));
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/users');
            return null;
        }

        return [
            'name' => $this->input('name'),
            'username' => $this->input('username'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone') ?: null,
            'role_id' => (int) $this->input('role_id'),
            'status' => $this->input('status', 'active'),
        ];
    }
}
