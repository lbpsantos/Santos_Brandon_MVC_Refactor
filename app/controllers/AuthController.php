<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Helpers\FlashMessage;
use App\Helpers\Redirect;

/**
 * Authentication controller handling login and logout
 */
class AuthController extends Controller
{
    /**
     * Shows the login form
     */
    public function login(): void
    {
        // Prevent logged-in users from accessing login page
        if ($this->auth->isLoggedIn()) {
            Redirect::toHome();
        }

        $error = '';
        $usernameValue = trim($_POST['username'] ?? '');
        $flash = FlashMessage::get();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            
            if ($usernameValue === '' || $password === '') {
                $error = 'Username and password are required.';
            } else {
                $loginResult = Auth::login($usernameValue, $password, $this->getDb());
                
                if ($loginResult['success']) {
                    FlashMessage::success('Welcome back!');
                    Redirect::toHome();
                } else {
                    $error = $loginResult['error'];
                }
            }
        }

        $this->render('auth/login', [
            'error' => $error,
            'usernameValue' => $usernameValue,
            'flash' => $flash
        ]);
    }

    /**
     * Logs out the current user
     */
    public function logout(): void
    {
        Auth::logout();
        FlashMessage::success('You have been logged out.');
        Redirect::toLogin();
    }
}
