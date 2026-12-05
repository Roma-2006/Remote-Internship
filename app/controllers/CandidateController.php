<?php
require_once "../app/helpers/Auth.php";

class CandidateController extends Controller
{
    private SavedPost $savedPostModel;

    public function __construct()
    {
        Auth::requireRole('candidate');
        $this->savedPostModel = new SavedPost();
    }

    /* CANDIDATE PROFILE */
    public function profile()
    {
        $userId = (int) $_SESSION['user']['id'];

        $user = (new User())->getUserById($userId);

        if (!$user) {
            die('User not found.');
        }

        $this->view('candidate/profile', ['user' => $user]);
    }

    /* VIEW SAVED POSTS */
    public function saved_posts()
    {
        $posts = $this->savedPostModel->getSavedPosts((int) $_SESSION['user']['id']);

        $this->view('candidate/saved_posts', ['posts' => $posts]);
    }

    /* SAVE / UNSAVE (AJAX) */
    public function toggleSave($postId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $candidateId = (int) $_SESSION['user']['id'];
        $postId      = (int) $postId;

        if ($this->savedPostModel->isSaved($candidateId, $postId)) {
            $this->savedPostModel->unsavePost($candidateId, $postId);
            $this->json(['success' => true, 'saved' => false]);
        }

        $this->savedPostModel->savePost($candidateId, $postId);
        $this->json(['success' => true, 'saved' => true]);
    }

    /* APPLY (AJAX) */
    public function submitApplication($postId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $message = trim($_POST['message'] ?? '');
        if ($message === '') {
            $this->json(['success' => false, 'message' => 'Please write your application message.'], 422);
        }

        $post = (new Post())->getPostById((int) $postId);
        if (!$post || $post['status'] !== 'approved') {
            $this->json(['success' => false, 'message' => 'This post is not available.'], 404);
        }

        try {
            (new Proposal())->createProposal((int) $postId, (int) $_SESSION['user']['id'], $message);
            $this->json(['success' => true, 'message' => 'Application sent.']);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $this->json(['success' => false, 'message' => 'You have already applied for this post.'], 409);
            }
            $this->json(['success' => false, 'message' => 'Something went wrong.'], 500);
        }
    }

    /* MY APPLICATIONS */
    public function my_applications()
    {
        $applications = (new Proposal())->getByCandidate((int) $_SESSION['user']['id']);

        $this->view('candidate/my_applications', ['applications' => $applications]);
    }

    /* CHANGE PASSWORD (AJAX) */
    public function change_password()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId  = (int) $_SESSION['user']['id'];
            $current = $_POST['current_password'] ?? '';
            $new     = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $userModel = new User();
            $hash      = $userModel->getPasswordHash($userId);
            $errors    = [];

            if (!$hash || !password_verify($current, $hash)) {
                $errors['current_password'] = 'Current password is incorrect.';
            }
            if (strlen($new) < 6) {
                $errors['new_password'] = 'New password must be at least 6 characters.';
            } elseif ($new === $current) {
                $errors['new_password'] = 'New password must be different.';
            }
            if ($new !== $confirm) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }

            if ($errors) {
                $this->json(['success' => false, 'errors' => $errors], 422);
            }

            $userModel->updatePassword($userId, $new);
            session_regenerate_id(true);
            $this->json(['success' => true, 'message' => 'Password changed successfully.']);
        }

        $this->view('candidate/change_password', ['errors' => []]);
    }

    /* UPDATE PROFILE PHOTO */
    public function updatePhoto()
    {
        $profileUrl = rtrim(BASE_URL, '/') . '/candidate/profile';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $profileUrl);
            exit;
        }

        $userId = (int) $_SESSION['user']['id'];

        if (empty($_FILES['profile_pic']['name'])) {
            $_SESSION['flash_error'] = 'Please choose an image.';
            header('Location: ' . $profileUrl);
            exit;
        }

        require_once '../app/helpers/Upload.php';

        try {
            $upload  = new Upload($_FILES['profile_pic'], ['jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'uploads/img/');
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

        header('Location: ' . $profileUrl);
        exit;
    }
}