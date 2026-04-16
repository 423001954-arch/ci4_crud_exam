<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends BaseController {
    
    // 1. Show the Registration Form
    public function register() {
        return view('auth/register');
    }

    // 2. Save the new user to the database
    public function store() {
        $userModel = new UserModel();
        
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            // We hash the password so even if the DB is hacked, it's unreadable
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $userModel->save($data);
        return redirect()->to('/login')->with('success', 'Registration successful! Please login.');
    }

    // 3. Show the Login Form
    public function login() {
        return view('auth/login');
    }

    // 4. Verify the user credentials
    public function authenticate() {
        $session = session();
        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $userModel->where('email', $email)->first();

        if($user && password_verify($password, $user['password'])) {
            // "Logging in" means saving user info into the Session 
            $session->set('user', $user); 
            return redirect()->to('/profile');
        } else {
            return redirect()->back()->with('error', 'Invalid login credentials');
        }
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}