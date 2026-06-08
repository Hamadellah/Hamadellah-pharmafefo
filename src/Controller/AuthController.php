<?php

namespace App\Controller;

use App\Repository\UserRepository;

/**
 * AuthController - handles login and logout.
 *
 * A controller only: reads the request, calls repositories, then loads a view.
 * There is no SQL here and no HTML here.
 */
class AuthController
{
    /**
     * Show the login form.
     */
    public function showLogin(): void
    {
        // If already logged in, go straight to the dashboard.
        if (currentUser() !== null) {
            redirect('/dashboard');
        }
        viewPlain('auth/login');
    }

    /**
     * Check the email + password and start the session.
     */
    public function login(): void
    {
        verifyCsrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userRepository = new UserRepository();
        $user = $userRepository->findByEmail($email);

        // password_verify() compares the typed password with the stored hash.
        if ($user === null || !password_verify($password, $user->getPassword())) {
            setFlash('danger', 'Email ou mot de passe incorrect.');
            redirect('/login');
        }

        // Save the useful user info in the session.
        $_SESSION['user'] = [
            'id'        => $user->getId(),
            'full_name' => $user->getFullName(),
            'email'     => $user->getEmail(),
            'role'      => $user->getRole(),
        ];

        setFlash('success', 'Bienvenue ' . $user->getFullName() . ' !');
        redirect('/dashboard');
    }

    /**
     * Log the user out and destroy the session.
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        redirect('/login');
    }
}
