<?php
namespace App\Controllers;

use App\Models\UserModel;

class Register extends BaseController {
    public function index() {
        return view('register');
    }

    public function save() {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        // Hash password before saving
        $data = [
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        $userModel->insert($data);

        return redirect()->to('/login')->with('success', 'Account created successfully! Please log in.');
    }
}
