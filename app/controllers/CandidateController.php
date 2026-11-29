<?php

class CandidateController extends Controller
{
public function apply_modal()
    {
      

        $this->view("candidate/apply_modal", [
            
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

    $this->view('candidate/profile', [
        'user' => $user
    ]);
}

    public function saved_posts()
    {
      

        $this->view("candidate/saved_posts", [
            
        ]);
    }



    

 
}