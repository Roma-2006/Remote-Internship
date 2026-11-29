<?php

class AdminController extends Controller
{
    public function users()
    {
      

        $this->view("admin/users", [
            
        ]);
    }

   public function dashboard()
    {
      

        $this->view("admin/dashboard", [
            
        ]);
    }

   public function add_user()
    {
      

        $this->view("admin/add_user", [
            
        ]);
    }

       public function edit_post()
    {
      

        $this->view("admin/edit_post", [
            
        ]);
    }
}
