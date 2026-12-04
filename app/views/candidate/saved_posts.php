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