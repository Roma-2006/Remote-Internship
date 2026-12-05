<?php
require_once "../app/helpers/Auth.php";
class AdminController extends Controller
{
    private User $userModel;

    public function __construct()
    {
            Auth::requireRole('admin');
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

        // Validation
        if ($this->userModel->emailExists($email)) {
            $errors['email'] = 'This email is already registered.';
        }
        if ($this->userModel->usernameExists($username)) {
            $errors['username'] = 'This username is already taken.';
        }
        if ($password !== $confirm) {
            $errors['confirmpassword'] = 'Passwords do not match.';
        }

        // الصورة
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
            $this->userModel->createUser(
                $fname, $lname, $username, $email, $phone, $password, $role, $photoUrl
            );

            header('Location: ' . rtrim(BASE_URL, '/') . '/admin/users');
            exit;
        }
    }

    $this->view('admin/add_user', ['errors' => $errors, 'old' => $old]);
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