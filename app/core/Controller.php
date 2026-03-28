<?php

namespace App\Core;

use App\Helpers\Redirect;

/**
 * Base Controller class that all controllers inherit from.
 * Provides common functionality like view rendering and access control.
 */
abstract class Controller
{
    protected Database $db;
    protected Auth $auth;
    protected string $viewPath = '';

    /**
     * Constructor initializes controller dependencies.
     */
    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
        $this->viewPath = dirname(__DIR__) . '/views';
        
        // Prevent caching of authenticated pages for security
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    /**
     * Renders a view file with provided data.
     * 
     * @param string $view Path to view file (relative to views directory)
     * @param array $data Data to pass to the view
     * @return void
     */
    protected function render(string $view, array $data = []): void
    {
        // Extract data to make it available in the view
        extract($data);
        
        // Include the view file
        $viewFile = $this->viewPath . '/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            die("View file not found: {$viewFile}");
        }
        
        include $viewFile;
    }

    /**
     * Redirects to a URL.
     * 
     * @param string $url
     * @return void
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Checks if user is logged in, redirects to login if not.
     * 
     * @return void
     */
    protected function requireLogin(): void
    {
        if (!$this->auth->isLoggedIn()) {
            Redirect::toLogin();
        }
    }

    /**
     * Checks if user is admin, redirects to home if not.
     * 
     * @return void
     */
    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!$this->auth->isAdmin()) {
            Redirect::toHome();
        }
    }

    /**
     * Checks if user can manage catalog, redirects to home if not.
     * 
     * @return void
     */
    protected function requireCatalogAccess(): void
    {
        $this->requireLogin();
        if (!$this->auth->canManageCatalog()) {
            Redirect::toHome();
        }
    }

    /**
     * Gets the database connection.
     * 
     * @return \mysqli
     */
    protected function getDb(): \mysqli
    {
        return $this->db->getConnection();
    }
}
