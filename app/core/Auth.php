<?php

namespace App\Core;

/**
 * Authentication and authorization handler following PSR-1 conventions.
 * Manages login, logout, session checks, and role-based access control.
 */
class Auth
{
    /**
     * Logs in a user with their credentials.
     * 
     * @param string $username
     * @param string $password
     * @param \mysqli $connection
     * @return array ['success' => bool, 'error' => string, 'user' => array|null]
     */
    public static function login(string $username, string $password, \mysqli $connection): array
    {
        $username = trim($username);
        $password = trim($password);

        if ($username === '' || $password === '') {
            return ['success' => false, 'error' => 'Username and password are required.', 'user' => null];
        }

        try {
            $stmt = $connection->prepare('SELECT id, username, password, account_type FROM users WHERE username = ?');
            if (!$stmt) {
                return ['success' => false, 'error' => 'Unable to process login right now.', 'user' => null];
            }

            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->bind_result($userId, $dbUsername, $hash, $accountType);

            if ($stmt->fetch() && password_verify($password, $hash)) {
                $stmt->close();

                // Successful login: regenerate session and store user data
                Session::regenerateId(true);
                Session::set('user_id', $userId);
                Session::set('username', $dbUsername);
                Session::set('account_type', $accountType);
                Session::set('logged_in', true);

                return [
                    'success' => true,
                    'error' => '',
                    'user' => [
                        'id' => $userId,
                        'username' => $dbUsername,
                        'account_type' => $accountType
                    ]
                ];
            }

            $stmt->close();
            return ['success' => false, 'error' => 'Invalid username or password.', 'user' => null];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => 'Unable to process login right now.', 'user' => null];
        }
    }

    /**
     * Logs out the current user.
     * 
     * @return void
     */
    public static function logout(): void
    {
        Session::destroy();
        
        // Clear session cookie explicitly to prevent browser back button cache
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
    }

    /**
     * Checks if a user is logged in.
     * 
     * @return bool
     */
    public static function isLoggedIn(): bool
    {
        return Session::has('user_id');
    }

    /**
     * Gets the current user's data.
     * 
     * @return array|null User data or null if not logged in
     */
    public static function getCurrentUser(): ?array
    {
        if (!self::isLoggedIn()) {
            return null;
        }

        return [
            'id' => Session::get('user_id'),
            'username' => Session::get('username'),
            'account_type' => Session::get('account_type'),
        ];
    }

    /**
     * Checks if the current user has a specific role.
     * 
     * @param string|array $roles Single role or array of roles
     * @return bool
     */
    public static function hasRole($roles): bool
    {
        if (!self::isLoggedIn()) {
            return false;
        }

        $userRole = Session::get('account_type');
        $rolesArray = is_array($roles) ? $roles : [$roles];

        return in_array($userRole, $rolesArray, true);
    }

    /**
     * Checks if the user is an admin.
     * 
     * @return bool
     */
    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    /**
     * Checks if the user is staff or admin.
     * 
     * @return bool
     */
    public static function isStaffOrAdmin(): bool
    {
        return self::hasRole(['admin', 'staff']);
    }

    /**
     * Checks if the user can manage the catalog (subjects and programs).
     * 
     * @return bool
     */
    public static function canManageCatalog(): bool
    {
        return self::hasRole(['admin', 'staff']);
    }
}
