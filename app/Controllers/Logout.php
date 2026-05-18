<?php
namespace App\Controllers;

class Logout extends BaseController {
    public function index() {
        // Destroy session
        session()->destroy();

        // Redirect to login
        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }
}
