<?php

class Auth
{
  
    private static array $home = [
        'admin'     => 'admin/dashboard',
        'company'   => 'company/my_posts',
        'candidate' => 'candidate/saved_posts',
    ];

    public static function login(array $user): void
    {
        session_regenerate_id(true);

        $role = strtolower((string) $user['role']);

        $_SESSION['user'] = [
            'id'         => $user['id'],
            'username'   => $user['username'] ?? '',
            'role'       => $role,
            'first_name' => $user['first_name'] ?? '',
            'last_name'  => $user['last_name'] ?? '',
            'email'      => $user['email'] ?? '',
        ];
        $_SESSION['role']       = $role;
        $_SESSION['first_name'] = $user['first_name'] ?? '';
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function role(): ?string
    {
        return $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? null);
    }

    public static function requireRole(string|array $roles): void
    {
        $role = self::role();

      
        if (!$role) {
            self::go('auth/login');
        }

        if (!in_array($role, (array) $roles, true)) {
            self::go(self::$home[$role] ?? 'auth/login');
        }
    }

    private static function go(string $path): void
    {
        header('Location: ' . rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'));
        exit;
    }
}