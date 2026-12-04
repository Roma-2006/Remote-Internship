<?php

class CompanyController extends Controller
{
    private Post $postModel;

    public function __construct()
    {
        $this->postModel = new Post();
    }
public function index()
    {
        header('Location: ' . BASE_URL . 'company/my_posts');
        exit;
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
// عرض فورم التعديل
public function edit_post($id)
{
    $post = $this->postModel->getPostById((int) $id);

    if (!$post) {
        header('Location: ' . BASE_URL . 'admin/dashboard');
        exit;
    }

    $this->view("admin/edit_post", ['post' => $post, 'errors' => []]);
}


// حفظ التعديل
public function updatePost($id)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL . 'admin/dashboard');
        exit;
    }

    $id          = (int) $id;
    $title       = trim($_POST['title'] ?? '');
    $gigType     = $_POST['gig_type'] ?? '';
    $budget      = $_POST['budget'] ?? '';
    $description = trim($_POST['description'] ?? '');

    // Validation
    $errors = [];
    if ($title === '')                                $errors[] = 'Title is required.';
    if (!in_array($gigType, ['hourly', 'fixed'], true)) $errors[] = 'Invalid gig type.';
    if (!is_numeric($budget) || $budget < 0)          $errors[] = 'Budget must be a valid number.';
    if ($description === '')                          $errors[] = 'Description is required.';

    if ($errors) {
        // نرجّع الفورم بالبيانات اللي المستخدم كتبها + الأخطاء
        $post = [
            'id'          => $id,
            'title'       => $title,
            'gig_type'    => $gigType,
            'budget'      => $budget,
            'description' => $description,
        ];
        $this->view("admin/edit_post", ['post' => $post, 'errors' => $errors]);
        return;
    }

    $this->postModel->updatePost($id, [
        'title'       => $title,
        'gig_type'    => $gigType,
        'budget'      => $budget,
        'description' => $description,
    ]);

    header('Location: ' . BASE_URL . 'admin/dashboard'); // غيّره للصفحة اللي فيها لستة البوستات
    exit;
}

}