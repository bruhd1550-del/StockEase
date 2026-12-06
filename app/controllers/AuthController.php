<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->render('auth/login', ['title' => 'Sign in']);
    }

    public function login(): void
    {
        \verify_csrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = (new UserModel())->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            \flash('error', 'The email or password is incorrect.');
            \redirect('login');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $user['id'], 'name' => $user['name'], 'email' => $user['email']];
        \redirect('');
    }

    public function logout(): void
    {
        \verify_csrf();
        $_SESSION = [];
        session_destroy();
        \redirect('login');
    }
}
