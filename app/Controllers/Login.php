<?php
namespace App\Controllers;

class Login extends BaseController {
    public function index() {
        return view('login');
    }

    public function auth() {
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $userModel = new \App\Models\UserModel();
    $user = $userModel->where('email', $email)->first();

    if ($user && password_verify($password, $user['password'])) {
        // Save user info in session
        session()->set('isLoggedIn', true);
        session()->set('userEmail', $user['email']);

        return redirect()->to('/dashboard');
    } else {
        return redirect()->back()->with('error', 'Invalid login credentials');
    }
}

}
