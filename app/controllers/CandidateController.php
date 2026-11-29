<?php

class CandidateController extends Controller
{
public function apply_modal()
    {
      

        $this->view("candidate/apply_modal", [
            
        ]);
    }


    public function profile()
    {
      

        $this->view("candidate/profile", [
            
        ]);
    }

    public function saved_posts()
    {
      

        $this->view("candidate/saved_posts", [
            
        ]);
    }



    

 
}