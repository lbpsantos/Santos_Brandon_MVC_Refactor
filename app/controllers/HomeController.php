<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\FlashMessage;

/**
 * Home controller displaying the main dashboard
 */
class HomeController extends Controller
{
    /**
     * Shows the home page
     */
    public function index(): void
    {
        // Require user to be logged in
        $this->requireLogin();

        $user = $this->auth->getCurrentUser();
        $flash = FlashMessage::get();

        $this->render('home/index', [
            'user' => $user,
            'flash' => $flash
        ]);
    }
}
