<?php
require_once "../app/helpers/Auth.php";
class AdminController extends Controller
{
    private User $userModel;
    private Post $postModel;
    public function __construct()
    {
        Auth::requireRole('admin');
        $this->userModel = new User();
        $this->postModel = new Post();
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

    // public function storeUser()
    // {
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $firstName = trim($_POST['first_name'] ?? '');
    //         $lastName  = trim($_POST['last_name'] ?? '');
    //         $username  = trim($_POST['username'] ?? '');
    //         $email     = trim($_POST['email'] ?? '');
    //         $phone     = trim($_POST['phone'] ?? '');
    //         $password  = $_POST['password'] ?? '123456';
    //         $role      = trim($_POST['role'] ?? 'candidate');
    //         $photoUrl = null;
    //           if (!empty($_FILES['profile_pic']['name'])) {
    //             require_once '../app/helpers/Upload.php';
    //               try {
    //                     $upload   = new Upload($_FILES['profile_pic'], ['jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'uploads/img/');
    //                      $photoUrl = $upload->save();
    //                      } catch (Exception $e) {
    //                             $error = $e->getMessage();
    //                                            }
    //                                       }
    //         if ($firstName !== '' && $email !== '') {
    //             $this->userModel->createUser(
    //                 $firstName,
    //                 $lastName,
    //                 $username,
    //                 $email,
    //                 $phone,
    //                 $password,
    //                 $role,
    //                 $photoUrl
    //             );
    //         }
    //     }

    //     header('Location: ' . rtrim(BASE_URL, '/') . '/admin/users');
    //     exit;
    // }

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
        $postModel = new Post();

        $totalUsers = $this->userModel->getTotalUsers();
        $totalCompanies = $this->userModel->getTotalCompanies();
        $totalInternships = $postModel->getTotalInternships();
        $pendingPosts = $postModel->getPendingPostsCount();

        $this->view("admin/dashboard", [
            'totalUsers' => $totalUsers,
            'totalCompanies' => $totalCompanies,
            'totalInternships' => $totalInternships,
            'pendingPosts' => $pendingPosts
        ]);
    }

    // ADD_USER
  public function add_user()
{
    $errors = [];
    $old    = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = $_POST;

        $fname    = trim($_POST['fname'] ?? '');
        $lname    = trim($_POST['lname'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirmpassword'] ?? '';
        $role     = strtolower(trim($_POST['role'] ?? 'candidate'));

        if (!in_array($role, ['admin', 'company', 'candidate'], true)) {
            $role = 'candidate';
        }

        /* Validation */
        if ($this->userModel->emailExists($email)) {
            $errors['email'] = 'This email is already registered.';
        }
        if ($this->userModel->usernameExists($username)) {
            $errors['username'] = 'This username is already taken.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 5) {
            $errors['password'] = 'Password must be at least 5 characters.';
        }

        if ($confirm === '') {
            $errors['confirmpassword'] = 'Please confirm your password.';
        } elseif ($password !== $confirm) {
            $errors['confirmpassword'] = 'Passwords do not match.';
        }

        /* Profile image */
        $photoUrl = null;
        if (!$errors && !empty($_FILES['profile_pic']['name'])) {
            require_once '../app/helpers/Upload.php';
            try {
                $upload   = new Upload($_FILES['profile_pic'], ['jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'uploads/img/');
                $photoUrl = $upload->save();
            } catch (Exception $e) {
                $errors['profile_pic'] = $e->getMessage();
            }
        }

        if (!$errors) {
            $this->userModel->createUser($fname, $lname, $username, $email, $phone, $password, $role, $photoUrl);
            header('Location: ' . rtrim(BASE_URL, '/') . '/admin/users');
            exit;
        }
    }

    // يتنفذ في GET وفي POST لو فيه أخطاء
    $this->view('admin/add_user', ['errors' => $errors, 'old' => $old]);
}
    /* edit_post */
  
public function edit_post($id = 0)
{
    $post = (new Post())->getPostById((int) $id);

    if (!$post) {
        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/admin_post');
        exit;
    }

    $this->view('admin/edit_post', ['post' => $post, 'errors' => []]);
}

/* UPDATE POST (AJAX) */
public function updatePost($id)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
    }

    $title       = trim($_POST['title'] ?? '');
    $gigType     = $_POST['gig_type'] ?? '';
    $budget      = $_POST['budget'] ?? '';
    $description = trim($_POST['description'] ?? '');

    $errors = [];
    if ($title === '')                                  $errors[] = 'Title is required.';
    if (!in_array($gigType, ['hourly', 'fixed'], true)) $errors[] = 'Invalid gig type.';
    if (!is_numeric($budget) || $budget < 0)            $errors[] = 'Budget must be a valid number.';
    if ($description === '')                            $errors[] = 'Description is required.';

    if ($errors) {
        $this->json(['success' => false, 'errors' => $errors], 422);
    }

    $postModel = new Post();
    if (!$postModel->getPostById((int) $id)) {
        $this->json(['success' => false, 'errors' => ['Post not found.']], 404);
    }

    $postModel->updatePostByAdmin((int) $id, [
        'title' => $title, 'gig_type' => $gigType,
        'budget' => $budget, 'description' => $description,
    ]);

    $this->json(['success' => true, 'post' => [
        'id' => (int) $id, 'title' => $title, 'gig_type' => $gigType,
        'budget' => $budget, 'description' => $description,
    ]]);
}

    /* admin_post */
    public function admin_post()
    {
        $postModel = new Post();
        $posts = $postModel->getAllPostsByStatus('pending');

        $this->view("admin/admin_post", [
            'posts' => $posts
        ]);
    }
    /* approvePost */
    public function approvePost($id)
    {
        $postModel = new Post();
        $postModel->updatePostStatus((int) $id, 'approved');
        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/admin_post');
        exit;
    }
    /* refusePost */
    public function refusePost($id)
    {
        $postModel = new Post();
        $postModel->updatePostStatus((int) $id, 'refused');
        header('Location: ' . rtrim(BASE_URL, '/') . '/admin/admin_post');
        exit;
    }
  
   /* DELETE POST (AJAX) */
public function deletePost($id)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
    }

    $ok = (new Post())->deletePost((int) $id);

    $this->json($ok ? ['success' => true] : ['success' => false, 'message' => 'Could not delete.'], $ok ? 200 : 500);
}
/* VIEW USER (AJAX) */
public function viewUser($id)
{
    $user = $this->userModel->getUserById((int) $id);

    if (!$user) {
        $this->json(['success' => false, 'message' => 'User not found.'], 404);
    }

    $this->json(['success' => true, 'user' => $user]);
}

/* UPDATE USER (AJAX) */
public function updateUser($id)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
    }

    $id       = (int) $id;
    $existing = $this->userModel->getUserById($id);
    if (!$existing) {
        $this->json(['success' => false, 'errors' => ['user' => 'User not found.']], 404);
    }

    $fname    = trim($_POST['fname'] ?? '');
    $lname    = trim($_POST['lname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $role     = strtolower(trim($_POST['role'] ?? ''));
    $password = $_POST['password'] ?? '';

    $errors = [];
    if ($fname === '')    $errors['fname'] = 'First name is required.';
    if ($lname === '')    $errors['lname'] = 'Last name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email.';
    } elseif ($this->userModel->emailExistsForOther($email, $id)) {
        $errors['email'] = 'This email is already registered.';
    }
    if ($username === '') {
        $errors['username'] = 'Username is required.';
    } elseif ($this->userModel->usernameExistsForOther($username, $id)) {
        $errors['username'] = 'This username is already taken.';
    }
    if (!in_array($role, ['admin', 'company', 'candidate'], true)) {
        $errors['role'] = 'Invalid role.';
    }
    // الباسورد اختياري: لو كتبته لازم 5 على الأقل
    if ($password !== '' && strlen($password) < 5) {
        $errors['password'] = 'Password must be at least 5 characters.';
    }

    // منع الأدمن من تغيير دور نفسه (عشان ما يفقدش صلاحياته)
    if ($id === (int) $_SESSION['user']['id'] && $role !== 'admin') {
        $errors['role'] = 'You cannot change your own role.';
    }

    // الصورة (اختيارية)
    $photoUrl = null;
    if (!$errors && !empty($_FILES['profile_pic']['name'])) {
        require_once '../app/helpers/Upload.php';
        try {
            $upload   = new Upload($_FILES['profile_pic'], ['jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'uploads/img/');
            $photoUrl = $upload->save();
        } catch (Exception $e) {
            $errors['profile_pic'] = $e->getMessage();
        }
    }

    if ($errors) {
        $this->json(['success' => false, 'errors' => $errors], 422);
    }

    $this->userModel->updateUser($id, $fname, $lname, $username, $email, $phone, $role, $photoUrl, $password ?: null);

    $this->json(['success' => true, 'user' => [
        'id' => $id, 'name' => $fname . ' ' . $lname, 'username' => $username,
        'email' => $email, 'phone' => $phone, 'role' => $role,
    ]]);
}

}
