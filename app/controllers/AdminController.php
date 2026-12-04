<?php

class AdminController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $this->dashboard();
    }

    public function users()
    {
        $users = $this->userModel->getAllUsers();

        $this->view("admin/users", [
            'users' => $users
        ]);
    }

    public function storeUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName  = trim($_POST['last_name'] ?? '');
            $username  = trim($_POST['username'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            $password  = $_POST['password'] ?? '123456';
            $role      = trim($_POST['role'] ?? 'candidate');

            if ($firstName !== '' && $email !== '') {
                $this->userModel->createUser(
                    $firstName,
                    $lastName,
                    $username,
                    $email,
                    $phone,
                    $password,
                    $role
                );
            }
        }

        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/users');
        exit;
    }

    public function deleteUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
            $this->userModel->deleteUser((int) $_POST['id']);
        }

        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/users');
        exit;
    }

    public function dashboard()
    {
        $this->view("admin/dashboard", []);
    }

    // ADD_USER
    public function add_user()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo '<pre>';
            var_dump($_POST);
            $result = $this->userModel->createUser(
                trim($_POST['fname'] ?? ''),
                trim($_POST['lname'] ?? ''),
                trim($_POST['username'] ?? ''),
                trim($_POST['email'] ?? ''),
                trim($_POST['phone'] ?? ''),
                $_POST['password'] ?? '',
                strtolower(trim($_POST['role'] ?? 'candidate')),
                null
            );
            var_dump('createUser result:', $result);
            echo '</pre>';
            exit;
        }
        $this->view("admin/add_user", []);
    }

    public function edit_post()
    {
        $this->view("admin/edit_post", []);
    }

  public function admin_post()
{
    $postModel = new Post();
    $posts = $postModel->getAllPostsByStatus('pending');

    $this->view("admin/admin_post", [
        'posts' => $posts
    ]);
}

    public function approvePost($id)
    {
        $postModel = new Post();
        $postModel->updatePostStatus((int) $id, 'approved');
        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/admin_post');
        exit;
    }

    public function refusePost($id)
    {
        $postModel = new Post();
        $postModel->updatePostStatus((int) $id, 'refused');
        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/admin_post');
        exit;
    }
    public function deletePost($id)
{
    $postModel = new Post();

    $postModel->deletePost((int) $id);

    header('Location: ' . rtrim(BASE_URL, '/') . '/');
    exit;
}
}