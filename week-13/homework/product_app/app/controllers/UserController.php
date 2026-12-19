<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;

class UserController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function profile(): void
    {
        $user = Auth::user();
        $this->render('user/profile', [
            'pageTitle' => 'My Profile',
            'user' => $user,
            'errors' => [],
        ]);
    }

    public function updateProfile(): void
    {
        $user = Auth::user();
        $email = trim((string) ($_POST['email'] ?? ''));
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->users->existsEmail($email, (int) $user['id'])) {
            $errors[] = 'This email address is already used by another account.';
        }

        if (!empty($errors)) {
            $user['email'] = $email;
            $this->render('user/profile', [
                'pageTitle' => 'My Profile',
                'user' => $user,
                'errors' => $errors,
            ]);
            return;
        }

        $this->users->updateEmail((int) $user['id'], $email);
        $this->setFlash('success', 'Email updated successfully.');
        $this->redirect('/profile');
    }

    public function showChangePassword(): void
    {
        $this->render('user/change-password', [
            'pageTitle' => 'Change Password',
            'errors' => [],
        ]);
    }

    public function changePassword(): void
    {
        $user = Auth::user();
        $current = (string) ($_POST['current_password'] ?? '');
        $newPass = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if (!password_verify($current, $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        }
        if (strlen($newPass) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        }
        if ($newPass !== $confirm) {
            $errors[] = 'New passwords do not match.';
        }

        if (!empty($errors)) {
            $this->render('user/change-password', [
                'pageTitle' => 'Change Password',
                'errors' => $errors,
            ]);
            return;
        }

        $this->users->updatePassword((int) $user['id'], $newPass);
        $this->setFlash('success', 'Password changed successfully.');
        $this->redirect('/profile');
    }
}
