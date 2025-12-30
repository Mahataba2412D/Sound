<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function Register()
    {
        return view("Authpages.register");
    }

    public function Login()
    {
        return view("Authpages.Login");
    }

    public function Registerdata(Request $req)
    {
      
        if (
            !$req->filled('User_name') ||
            !$req->filled('user_address') ||
            !$req->filled('User_contect') ||
            !$req->filled('User_email') ||
            !$req->filled('user_password')
        ) {
            return redirect()->back()->with("Registererror", "All fields are required");
        }

        $email = trim($req->User_email);

 
        $isExits = User::where("email", $email)->first();
        if ($isExits) {
            return redirect()->back()->with("Registererror", "User Already Exists");
        }

    
        $user = new User();
        $count = User::count();

        $user->name = $req->User_name;
        $user->address = $req->user_address;
        $user->phone = $req->User_contect;
        $user->email = $email;
        $user->password = Hash::make($req->user_password);
        $user->role = $count == 0 ? 1 : 0;

        $user->save();

        // Also save to Register table as per user request
        $register = new Register();
        $register->User_name = $req->User_name;
        $register->user_address = $req->user_address;
        $register->User_contect = $req->User_contect;
        $register->User_email = $email;
        $register->user_password = $user->password; // Saving hashed password
        $register->user_role = $count == 0 ? 'Admin' : 'User';
        $register->save();

        return redirect("/Login")->with("success", "Registration successful. Please login.");
    }

    public function Userlogin(Request $req)
    {
     
        if (!$req->filled('User_email') || !$req->filled('user_password')) {
            return redirect()->back()->with("loginerror", "All fields are required");
        }

        $email = trim($req->User_email);

        if (Auth::attempt(['email' => $email, 'password' => $req->user_password])) {
            return Auth::user()->role == 1
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.home');
        }

        return redirect()->back()->with("loginerror", "Invalid email or password");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/Login');
    }
}






