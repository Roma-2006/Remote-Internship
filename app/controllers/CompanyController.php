
<?php
require_once "../app/helpers/Auth.php";
class CompanyController extends Controller
{
    private Post $postModel;
     private $db;
    public function __construct()
    {
        Auth::requireRole('company');
        $this->postModel = new Post();
    }
public function index()
    {
        header('Location: ' . BASE_URL . 'company/my_posts');
        exit;
    }

   public function change_password()
{
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId  = (int) $_SESSION['user']['id'];
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $userModel = new User();
        $hash      = $userModel->getPasswordHash($userId);

        if (!$hash || !password_verify($current, $hash)) {
            $errors['current_password'] = 'Current password is incorrect.';
        }
        if (strlen($new) < 6) {
            $errors['new_password'] = 'New password must be at least 6 characters.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'New password must be different from the current one.';
        }
        if ($new !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (!$errors) {
            $userModel->updatePassword($userId, $new);
            session_regenerate_id(true);

            $_SESSION['flash_success'] = 'Password changed successfully.';
            header('Location: ' . rtrim(BASE_URL, '/') . '/company/profile');
            exit;
        }
    }

    $this->view('company/change_password', ['errors' => $errors]);
}
    /* COMPANY PROFILE */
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
        $role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$companyId || $role !== 'company') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $gigType = strtolower(trim($_POST['gig_type'] ?? 'hourly'));
            $budget = trim($_POST['budget'] ?? '');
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



public function updatePost($id)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
    }

    $companyId   = (int) $_SESSION['user']['id'];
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

    $ok = $this->postModel->updatePostByCompany((int) $id, $companyId, [
        'title' => $title, 'gig_type' => $gigType,
        'budget' => $budget, 'description' => $description,
    ]);

    if (!$ok) {
        $this->json(['success' => false, 'errors' => ['Post not found or not yours.']], 404);
    }

    $this->json(['success' => true, 'post' => [
        'id' => (int) $id, 'title' => $title, 'gig_type' => $gigType,
        'budget' => $budget, 'description' => $description,
    ]]);
}

public function deletePost($id)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
    }

    $ok = $this->postModel->deletePostByCompany((int) $id, (int) $_SESSION['user']['id']);

    $this->json(
        $ok ? ['success' => true] : ['success' => false, 'message' => 'Post not found or not yours.'],
        $ok ? 200 : 404
    );
}


    public function applicants()
    {
        $companyId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$companyId || $role !== 'company') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        $proposalModel = new Proposal();

        $applicants = $proposalModel->getApplicantsByCompany($companyId);

        $this->view("company/proposals", [
            'applicants' => $applicants
        ]);
    }

    public function updateApplicationStatus($proposalId)
    {
        $companyId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$companyId || $role !== 'company') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/company/applicants');
            exit;
        }

        $status = $_POST['status'] ?? '';

        $proposalModel = new Proposal();

        $updated = $proposalModel->updateProposalStatus(
            $proposalId,
            $companyId,
            $status
        );

        if (!$updated) {
            die('This application has already been processed or does not exist.');
        }

        header('Location: ' . rtrim(BASE_URL, '/') . '/company/applicants');
        exit;
    }
    public function updatePhoto()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL . 'company/profile');
        exit;
    }

    $userId = (int) $_SESSION['user']['id'];

    if (empty($_FILES['profile_pic']['name'])) {
        $_SESSION['flash_error'] = 'Please choose an image.';
        header('Location: ' . BASE_URL . 'company/profile');
        exit;
    }

    require_once '../app/helpers/Upload.php';

    try {
        $upload = new Upload($_FILES['profile_pic'], ['jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'uploads/img/');
        $newPath = $upload->save();

        $userModel = new User();
        $old = $userModel->getUserById($userId)['profile_image'] ?? '';

        $userModel->updateProfilePic($userId, $newPath);

        // امسح القديمة لو مش الـ default
        if ($old && $old !== 'uploads/img/default.png') {
            $oldFile = __DIR__ . '/../../public/' . $old;
            if (is_file($oldFile)) {
                unlink($oldFile);
            }
        }

        $_SESSION['flash_success'] = 'Profile picture updated.';
    } catch (Exception $e) {
        $_SESSION['flash_error'] = $e->getMessage();
    }

    header('Location: ' . BASE_URL . 'company/profile');
    exit;
}
public function getPasswordHash(int $id): ?string
{
    $stmt = $this->db->prepare("SELECT password FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $hash = $stmt->fetchColumn();
    return $hash !== false ? $hash : null;
}

public function updatePassword(int $id, string $newPassword): bool
{
    $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
    return $stmt->execute([
        ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ':id'       => $id,
    ]);
}
}
