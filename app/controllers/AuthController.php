<?php

class AuthController extends Controller
{
    private User $userModel;

    // The page everyone goes to after logging in
    private array $redirects = [
        'admin'     => '/',
        'company'   => '/',
        'candidate' => '/',
    ];

    public function __construct()
    {
        $this->userModel = new User();
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'));
        exit;
    }
// If already logged in
    public function login()
    {
        
        $currentRole = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');
        if ($currentRole !== '') {
            $this->redirect($this->redirects[$currentRole] ?? '');
        }

        $error    = '';
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = strtolower(trim($_POST['username'] ?? ''));
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Please enter your username and password.';
            } else {
                $user = $this->userModel->findByUsername($username);

                if (!$user || !password_verify($password, $user['password'])) {
                    $error = 'Incorrect username or password.';
                } else {
                    session_regenerate_id(true);

                    $role = strtolower((string) $user['role']);

                    $_SESSION['user'] = [
                        'id'         => $user['id'],
                        'username'   => $user['username'],
                        'role'       => $role,
                        'first_name' => $user['first_name'],
                        'last_name'  => $user['last_name'],
                        'email'      => $user['email'],
                    ];
                    $_SESSION['username']   = $user['username'];
                    $_SESSION['role']       = $role;
                    $_SESSION['first_name'] = $user['first_name'];

                    $this->redirect($this->redirects[$role] ?? '');
                }
            }
        }

        $this->view('auth/login', compact('error', 'username'));
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('auth/login');
    }
}