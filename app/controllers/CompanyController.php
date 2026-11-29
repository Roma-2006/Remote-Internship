<?php

class CompanyController extends Controller
{
public function change_password()
    {
      

        $this->view("company/change_password", [
            
        ]);
    }


    public function create_post()
    {
      

        $this->view("company/create_post", [
            
        ]);
    }

    public function my_posts()
    {
      

        $this->view("company/my_posts", [
            
        ]);
    }

    public function profile()
    {
      

        $this->view("company/profile", [
            
        ]);
    }

        public function proposals()
    {
      

        $this->view("company/proposals", [
            
        ]);
    }

 
}