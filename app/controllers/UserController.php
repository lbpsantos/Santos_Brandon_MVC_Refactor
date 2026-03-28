<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Helpers\FlashMessage;
use App\Helpers\Redirect;
use App\Helpers\Validator;

/**
 * User controller handling user management and password changes
 */
class UserController extends Controller
{
    /**
     * Lists all users (admin only)
     */
    public function index(): void
    {
        $this->requireAdmin();

        $userModel = new User($this->getDb());
        $result = $userModel->read();

        $flash = FlashMessage::get();

        $this->render('users/list', [
            'users' => $result['users'] ?? [],
            'flash' => $flash,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Shows the new user form (admin only)
     */
    public function new(): void
    {
        $this->requireAdmin();

        $error = '';
        $formData = [];
        $userModel = new User($this->getDb());
        $accountTypes = $userModel->getAccountTypes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $accountType = $_POST['account_type'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $currentUser = $this->auth->getCurrentUser();
            $result = $userModel->create($username, $accountType, $password, $confirmPassword, $currentUser['id']);

            if ($result['success']) {
                FlashMessage::success('User created successfully!');
                Redirect::to('index.php?controller=user&action=index');
            } else {
                $error = $result['error'];
                $formData = ['username' => $username, 'account_type' => $accountType];
            }
        }

        $this->render('users/new', [
            'error' => $error,
            'formData' => $formData,
            'accountTypes' => $accountTypes,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Shows the edit user form (admin only)
     */
    public function edit(): void
    {
        $this->requireAdmin();

        $userId = $_GET['id'] ?? '';
        $idValidation = Validator::validateId($userId);

        if (!$idValidation['valid']) {
            FlashMessage::error('Invalid user selected.');
            Redirect::to('index.php?controller=user&action=index');
        }

        $id = $idValidation['value'];
        $userModel = new User($this->getDb());
        $readResult = $userModel->read(['id' => $id]);

        if (!$readResult['success']) {
            FlashMessage::error($readResult['error']);
            Redirect::to('index.php?controller=user&action=index');
        }

        $userToEdit = $readResult['user'];
        $accountTypes = $userModel->getAccountTypes();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $accountType = $_POST['account_type'] ?? '';

            $currentUser = $this->auth->getCurrentUser();
            $result = $userModel->update($id, $username, $accountType, $currentUser['id']);

            if ($result['success']) {
                FlashMessage::success('User updated successfully!');
                Redirect::to('index.php?controller=user&action=index');
            } else {
                $error = $result['error'];
            }
        }

        $this->render('users/edit', [
            'user' => $userToEdit,
            'error' => $error,
            'accountTypes' => $accountTypes,
            'currentUser' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Deletes a user (admin only)
     */
    public function delete(): void
    {
        $this->requireAdmin();

        $userId = $_GET['id'] ?? '';
        $idValidation = Validator::validateId($userId);

        if (!$idValidation['valid']) {
            FlashMessage::error('Invalid user selected.');
            Redirect::to('index.php?controller=user&action=index');
        }

        $id = $idValidation['value'];
        $userModel = new User($this->getDb());
        $result = $userModel->delete($id);

        if ($result['success']) {
            FlashMessage::success('User deleted successfully!');
        } else {
            FlashMessage::error($result['error']);
        }

        Redirect::to('index.php?controller=user&action=index');
    }

    /**
     * Shows the change password form
     */
    public function changePassword(): void
    {
        $this->requireLogin();

        $error = '';
        $currentUser = $this->auth->getCurrentUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $userModel = new User($this->getDb());
            $result = $userModel->changePassword($currentUser['id'], $currentPassword, $newPassword, $confirmPassword);

            if ($result['success']) {
                FlashMessage::success('Password changed successfully!');
                Redirect::toHome();
            } else {
                $error = $result['error'];
            }
        }

        $this->render('users/change_password', [
            'error' => $error,
            'user' => $currentUser
        ]);
    }
}
