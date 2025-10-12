<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // If user is already logged in, redirect to dashboard
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login');
    }

    public function loginProcess()
    {
        // Load validation service
        $validation = \Config\Services::validation();

        // Set validation rules
        $validation->setRules([
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ]);

        // Validate input
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Please enter valid email and password');
        }

        // Get input data
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Load user model
        $userModel = new UserModel();

        // Find user by email
        $user = $userModel->where('email', $email)->first();

        // Check if user exists and password is correct
        if ($user && password_verify($password, $user['password'])) {
            // Set session data
            $sessionData = [
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'logged_in' => true
            ];

            session()->set($sessionData);

            return redirect()->to(base_url('dashboard'))->with('success', 'Welcome back!');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password');
        }
    }

    public function logout()
    {
        // Destroy session
        session()->destroy();

        return redirect()->to(base_url('auth'))->with('success', 'You have been logged out successfully');
    }
}
