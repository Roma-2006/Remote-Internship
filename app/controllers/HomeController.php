<?php
require_once "../app/helpers/Auth.php";

class HomeController extends Controller
{
    public function index()
    {
        $postModel = new Post();
        $posts = $postModel->getAllPosts();

        $q    = trim($_GET['q'] ?? '');
        $date = $_GET['date'] ?? '';

        $posts = array_filter($posts, function ($p) use ($q, $date) {
            if ($q !== '' && stripos((string) ($p['title'] ?? ''), $q) === false && stripos((string) ($p['company'] ?? ''), $q) === false) {
                return false;
            }
            if ($date !== '' && (string) ($p['created_at'] ?? '') !== $date) {
                return false;
            }
            return true;
        });

        
        $savedIds = [];
        $applied  = [];
        if (Auth::role() === 'candidate') {
            $uid      = (int) $_SESSION['user']['id'];
            $savedIds = (new SavedPost())->getSavedIds($uid);
            $applied  = (new Proposal())->getAppliedPostIds($uid);
        }

        $this->view('home/feed', compact('posts', 'q', 'date', 'savedIds', 'applied'));
    }
}