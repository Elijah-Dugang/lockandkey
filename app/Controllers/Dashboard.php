<?php
namespace App\Controllers;

class Dashboard extends BaseController {
    public function index() {
        // Gatekeeper: check session
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        return view('dashboard');
    }
}
