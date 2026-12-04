
<?php

class CandidateController extends Controller
{
    private SavedPost $savedPostModel;

    public function __construct()
    {
        $this->savedPostModel = new SavedPost();
    }

    public function apply_modal()
    {
        $this->view("candidate/apply_modal", []);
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

        $this->view('candidate/profile', [
            'user' => $user
        ]);
    }

    /* APPLY FOR A POST */
    public function apply($postId)
    {
        $candidateId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$candidateId || $role !== 'candidate') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        $this->view("candidate/apply_modal", [
            'postId' => $postId
        ]);
    }

    /* SUBMIT APPLICATION */
    public function submitApplication($postId)
    {
        $candidateId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$candidateId || $role !== 'candidate') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/');
            exit;
        }

        $message = trim($_POST['message'] ?? '');

        if ($message === '') {
            die('Please enter your application message.');
        }

        $proposalModel = new Proposal();

        try {
            $proposalModel->createProposal($postId, $candidateId, $message);

            header('Location: ' . rtrim(BASE_URL, '/') . '/');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                die('You have already applied for this post.');
            }

            die('Something went wrong. Please try again.');
        }
    }

    /* VIEW SAVED POSTS */
    public function saved_posts()
    {
        $candidateId = $_SESSION['user']['id'] ?? null;

        if (!$candidateId) {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        $posts = $this->savedPostModel->getSavedPosts($candidateId);

        $this->view("candidate/saved_posts", [
            'posts' => $posts
        ]);
    }

    /* SAVE A POST */
    public function savePost($postId)
    {
        $candidateId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? '');

        if (!$candidateId || $role !== 'candidate') {
            header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login');
            exit;
        }

        try {
            $this->savedPostModel->savePost($candidateId, $postId);
        } catch (PDOException $e) {
            // The post is already saved
        }

        header('Location: ' . rtrim(BASE_URL, '/') . '/');
        exit;
    }
}
