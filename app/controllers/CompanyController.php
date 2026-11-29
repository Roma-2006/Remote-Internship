<?php

class CompanyController extends Controller
{
    private Post $postModel;

    public function __construct()
    {
        $this->postModel = new Post();
    }

    public function change_password()
    {
        $this->view("company/change_password", [

        ]);
    }
    
    
    /* CANDIDATE PROFILE */
    public function profile()
{
    $userId = $_SESSION['user']['id'] ?? null;

    if (!$userId) {
        header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
        exit;
    }

    $userModel = new User();
    $user = $userModel->getUserById($userId);

    if (!$user) {
        die('User not found.');
    }

    $this->view('company/profile', [
        'user' => $user
    ]);
}
    public function create_post()
    {
        $companyId = $_SESSION['user']['id'] ?? null;
        $role      = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$companyId || $role !== 'company') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title       = trim($_POST['title'] ?? '');
            $gigType     = strtolower(trim($_POST['gig_type'] ?? 'hourly'));
            $budget      = trim($_POST['budget'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (!in_array($gigType, ['fixed', 'hourly'], true)) {
                $gigType = 'hourly';
            }

            if ($title === '' || $budget === '' || $description === '') {
                $error = 'Please fill in all required fields.';
            } else {
               
                $created = $this->postModel->createPost(
                    $companyId,
                    $title,
                    $gigType,
                    $budget,
                    $description,
                    'pending'
                );

                if ($created) {
                    header('Location: ' . rtrim(BASE_URL, '/') . '/company/my_posts');
                    exit;
                } else {
                    $error = 'Failed to create post.';
                }
            }
        }

        $this->view("company/create_post", [
            'error' => $error
        ]);
    }

    public function my_posts()
    {
        $companyId = $_SESSION['user']['id'] ?? null;

        if (!$companyId) {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        $posts = $this->postModel->getPostsByCompany($companyId);

        $this->view("company/my_posts", [
            'posts' => $posts
        ]);
    }
}