<?php

/**
 * Front controller - serves as the entry point for the entire application.
 * Routes requests to appropriate controllers and actions.
 */

require_once __DIR__ . '/../config/config.php';

// Prevent browser caching of authenticated pages for security
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\SubjectController;
use App\Controllers\ProgramController;
use App\Controllers\UserController;
use App\Helpers\FlashMessage;

// Get request parameters
$controller = isset($_GET['controller']) ? strtolower(trim($_GET['controller'])) : 'home';
$action = isset($_GET['action']) ? strtolower(trim($_GET['action'])) : 'index';

// Route the request to the appropriate controller and action
try {
    switch ($controller) {
        case 'auth':
            $ctrl = new AuthController();
            if ($action === 'login') {
                $ctrl->login();
            } elseif ($action === 'logout') {
                $ctrl->logout();
            } else {
                $ctrl->login();
            }
            break;

        case 'home':
            $ctrl = new HomeController();
            if ($action === 'index') {
                $ctrl->index();
            } else {
                $ctrl->index();
            }
            break;

        case 'subject':
            $ctrl = new SubjectController();
            if ($action === 'index') {
                $ctrl->index();
            } elseif ($action === 'new') {
                $ctrl->new();
            } elseif ($action === 'edit') {
                $ctrl->edit();
            } elseif ($action === 'delete') {
                $ctrl->delete();
            } else {
                $ctrl->index();
            }
            break;

        case 'program':
            $ctrl = new ProgramController();
            if ($action === 'index') {
                $ctrl->index();
            } elseif ($action === 'new') {
                $ctrl->new();
            } elseif ($action === 'edit') {
                $ctrl->edit();
            } elseif ($action === 'delete') {
                $ctrl->delete();
            } else {
                $ctrl->index();
            }
            break;

        case 'user':
            $ctrl = new UserController();
            if ($action === 'index') {
                $ctrl->index();
            } elseif ($action === 'new') {
                $ctrl->new();
            } elseif ($action === 'edit') {
                $ctrl->edit();
            } elseif ($action === 'delete') {
                $ctrl->delete();
            } elseif ($action === 'changepassword') {
                $ctrl->changePassword();
            } else {
                $ctrl->index();
            }
            break;

        default:
            // Unknown controller, redirect to home
            header('Location: index.php');
            exit;
    }
} catch (\Exception $e) {
    // Log error and display user-friendly message
    FlashMessage::error('An error occurred: ' . $e->getMessage());
    header('Location: index.php');
    exit;
}
