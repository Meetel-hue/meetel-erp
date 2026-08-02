<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth.login', ['title' => 'Login'], 'layouts.guest');
    }

    public function login(): void
    {
        $username = trim((string) $this->input('username'));
        $password = (string) $this->input('password');

        $user = User::findByUsername($username);

        if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password_hash'])) {
            $this->flash('error', 'Invalid credentials or inactive account.');
            $_SESSION['old']['username'] = $username;
            $this->redirect('/login');
        }

        Auth::login($user);
        ActivityLog::log((int) $user['id'], 'auth', 'login', 'User logged in');

        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::log((int) $user['id'], 'auth', 'logout', 'User logged out');
        }
        Auth::logout();
        $this->redirect('/login');
    }
}
