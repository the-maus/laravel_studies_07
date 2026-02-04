<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function newPage() : View
    {
        return view('new_page');
    }

    public function tests(Request $request) 
    {
        // authenticated user data
        $id = auth()->user()->id;
        // or
        $id = $request->user()->id;

        $username = auth()->user()->email;
        // or
        $username = $request->user()->email;

        echo $username;
    }

    public function newPublicPage() : View
    {
        return view('new_public_page');
    }

    public function logout()
    {
        // log out without POST (clear user from session)
        Auth::logout();

        // invalidate session and regenerate token
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}
