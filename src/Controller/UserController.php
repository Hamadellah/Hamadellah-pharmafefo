<?php

namespace App\Controller;

use App\Entity\User;
use App\Enum\Role;
use App\Repository\UserRepository;

/**
 * UserController - manage users (ADMIN only).
 */
class UserController
{
    /**
     * List all users.
     */
    public function index(): void
    {
        requireRole(['ADMIN']);

        $userRepository = new UserRepository();
        view('users/index', [
            'pageTitle' => 'Utilisateurs',
            'users'     => $userRepository->findAll(),
        ]);
    }

    /**
     * Show the "new user" form.
     */
    public function create(): void
    {
        requireRole(['ADMIN']);

        view('users/create', [
            'pageTitle' => 'Nouvel utilisateur',
            'roles'     => Role::cases(),   // the list of allowed roles
        ]);
    }

    /**
     * Save a new user (password is hashed before saving).
     */
    public function store(): void
    {
        requireRole(['ADMIN']);
        verifyCsrf();

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'PREPARATEUR';

        if ($fullName === '' || $email === '' || $password === '') {
            setFlash('danger', 'Tous les champs sont obligatoires.');
            redirect('/users/create');
        }

        $userRepository = new UserRepository();

        // Do not allow two users with the same email.
        if ($userRepository->findByEmail($email) !== null) {
            setFlash('danger', 'Cet email est deja utilise.');
            redirect('/users/create');
        }

        $user = new User();
        $user->setFullName($fullName);
        $user->setEmail($email);
        // password_hash() turns the plain password into a secure hash.
        $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
        $user->setRole($role);

        $userRepository->create($user);

        setFlash('success', 'Utilisateur cree avec succes.');
        redirect('/users');
    }

    /**
     * Show the "edit user" form.
     */
    public function edit(): void
    {
        requireRole(['ADMIN']);

        $id = (int) ($_GET['id'] ?? 0);
        $userRepository = new UserRepository();
        $user = $userRepository->findById($id);

        if ($user === null) {
            setFlash('danger', 'Utilisateur introuvable.');
            redirect('/users');
        }

        view('users/edit', [
            'pageTitle' => 'Modifier utilisateur',
            'user'      => $user,
            'roles'     => Role::cases(),
        ]);
    }

    /**
     * Save the changes of an existing user.
     * If a new password is typed, it is updated (hashed); otherwise it stays.
     */
    public function update(): void
    {
        requireRole(['ADMIN']);
        verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $userRepository = new UserRepository();
        $user = $userRepository->findById($id);

        if ($user === null) {
            setFlash('danger', 'Utilisateur introuvable.');
            redirect('/users');
        }

        $user->setFullName(trim($_POST['full_name'] ?? ''));
        $user->setEmail(trim($_POST['email'] ?? ''));
        $user->setRole($_POST['role'] ?? 'PREPARATEUR');
        $userRepository->update($user);

        // Optional password change.
        $newPassword = $_POST['password'] ?? '';
        if ($newPassword !== '') {
            $userRepository->updatePassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
        }

        setFlash('success', 'Utilisateur mis a jour.');
        redirect('/users');
    }

    /**
     * Delete a user (an admin cannot delete their own account).
     */
    public function delete(): void
    {
        requireRole(['ADMIN']);
        verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id === (int) currentUser()['id']) {
            setFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
            redirect('/users');
        }

        $userRepository = new UserRepository();
        $userRepository->delete($id);

        setFlash('success', 'Utilisateur supprime.');
        redirect('/users');
    }
}
