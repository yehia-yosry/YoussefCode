<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Termwind\Components\Raw;
class CustomerAuthController extends Controller
{
    public function showRegister(){
        return view('auth.customer-register');
    }

    public function register(Request $request){
        $username = $request->input('username');
        $email = $request->input('email');
        $password = Hash::make($request->input('password'));
        $fname = $request->input('firstname');
        $lname = $request->input('lastname');
        $phone = $request->input('phone');
        $address = $request->input('address');

        $check = DB::select("SELECT COUNT(*) as total FROM CUSTOMER WHERE Username=? OR Email=?", [$username, $email]);

        if($check[0]->total > 0){
            return back()->with('error', "Username or Email already exists. Please try registering with different credentials");
        }

        DB::insert("INSERT INTO CUSTOMER(Username, Password, FirstName, LastName, Email, PhoneNumber, ShippingAddress) VALUES (?,?,?,?,?,?,?)", [$username, $password, $fname, $lname, $email, $phone, $address]);

        return redirect()->route('customer.login');
    }

    public function showLogin(){
        return view('auth.customer-login');
    }


    public function login(Request $request){
        $username = $request->input('username');
        $password = $request->input('password');

        $results = DB::select("SELECT * FROM CUSTOMER WHERE Username=?", [$username]);

        if(count($results) > 0){
            $customer = $results[0];

            if(Hash::check($password, $customer->Password)){
                Auth::guard('web')->loginUsingId($customer->CustomerID);
                return redirect()->route('customer.dashboard');
            }

            return back()->with('error', 'Incorrect Password. Please try again');
        }
        return back()->with('error', 'Invalid Credentials. Please try again or register to proceed');
    }

}
