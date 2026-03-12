<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PropertyBooking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegister; 
use App\Mail\ForgotPassword; 


class FrontLoginController extends Controller
{
    public function index(Request $request)
    {   
        if(!checkAuth()){
            return view('websitefrontend.login.login',['pagename' => 'index.php']);
        }else{
            return redirect()->route('index');
        }
    }

    public function signup(Request $request)
    {   
        if(!checkAuth()){
            return view('websitefrontend.login.signup',['pagename' => 'index.php']);
        }else{
            return redirect()->route('index');
        }
    }

    public function register(Request $request)
    {   
        $validate = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|min:6|max:12',
            // 'password' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            
            $checkuser = User::where('email',$request->email)->first();

            if($checkuser){
                return response()->json(['code' => 400, 'message' => 'Email Already Registered']);
            }else{

                $newPassword = Str::random(8);
                $password = hash::make($newPassword);
          
                $data = [
                    'name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'country_code' => $request->country_code,
                    'mobile_no' => $request->mobile,
                    'role' => 'Customer',
                    'password' => $password,
                ];

                Mail::to($request->email)->send(new UserRegister($newPassword, $request->email,$request->name));
                $categorySubmit = User::create($data);
            }

            if ($categorySubmit) {
                return response()->json(['code' => 200, 'message' => 'Registration successful! We have sent a password to your email. Kindly log in with it.', 'url' => $request->uri ?? '']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    
     public function userlogin(Request $request){
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        if (session()->has('slug_uri')) {
            $slug_uri = session('slug_uri');
        }
        elseif (!empty($request->uri)) {
            $slug_uri = $request->uri;
        }
        else {
            $slug_uri = null; 
        }

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        }
        else{
            $user = User::where('email', $request->email)->where('role', 'Customer')->first();
            if(!$user){
                return response()->json(['code' => 400, 'message' => 'Invalid Credentials!']);
            }
            if (is_null($user->password) || $user->password === '') {
                return response()->json(['code' => 400, 'message' => 'Invalid Credentials!']);
            }
            $check = Auth::guard('users')->attempt(['email' => $request->email, 'password' => $request->password]);
            if ($check) {
                $user = Auth::guard('users')->user();
                // if (!$user->email_verified_at) {
                //     return response()->json(['code' => 400, 'message' => 'Email is unverified.']);
                // }
                
                if ($user->status == 0) {
                    Auth::guard('users')->logout();
                    return response()->json(['code' => 400, 'message' => 'Your account is inactive.']);
                }
                
                
                $userData = [
                    'id' => $user->id,
                    // 'admin' => true,
                    'role' => $user->role,
                    'name' => $user->name,
                    'email' => $user->email,
                    'mobile_no' => $user->mobile_no,
                    // 'address' => $user->address,
                    // 'country' => $user->country,
                    // 'city' => $user->city,
                    // 'zip_code' => $user->zip_code
                ];
                session()->put('session_user', $userData);
                return response()->json(['code' => 200, 'message' => 'Login Successful', 'url' => $slug_uri ?? '']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Invalid Credentials!']);
            }

        }
    }

    public function changepassword(Request $request){
        if(checkAuth()){
            $user = User::where('id', Auth::guard('users')->id())->first();
            return view('websitefrontend.login.change-password',['pagename' => 'index.php'],compact('user'));
        }else{
            return redirect()->route('index');
        }
    }

    public function submitpassword(Request $request){
        
        $validate = Validator::make($request->all(), [
            // 'old_password' => 'required',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            
            $user = User::where('id', getuserdetail('id'))->first();
            
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            // Compare old password
            // if (!Hash::check($request->old_password, $user->password)) {
            //     return response()->json(['code' => 400, 'message' => "Old password doesn't match"]);
            // }

            // Update password
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['code' => 200, 'message' => 'Password changed successfully']);
            
        }

    }

    public function forgotpassword(Request $request){   
        $uri = $request->query('uri');
        session(['slug_uri' => $uri]);
        return view('websitefrontend.login.forgot-password',['pagename' => 'index.php']);
    }


    public function submitforgotpassword(Request $request){

        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            // $uniqid = Str::random(9);
            $customerData = User::where('email', $request->email)->where('role', 'Customer')->first();
            if($customerData){
                // Generate a new password
                $newPassword = Str::random(8);
                $customerData->password = hash::make($newPassword);
                $customerData->save();
                // Send the email with the new password
                Mail::to($customerData->email)->send(new ForgotPassword($newPassword, $customerData->email, $customerData->name));
                return response()->json(['code' => 200,'message' => 'We have sent a new password on your email. Please check and proceed further.','url' => $request->uri ?? '']);
            }
            else{
                return response()->json(['code' => 400,'message' => "Email Id doesn't exists"]);
            }
        }

       
    }


    public function usermobileform()
    {
        return view('websitefrontend.login.mobileform'); 
    }


    public function usermobilesubmit(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'mobile_no' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $googleUserData = session('google_user');
            if (!$googleUserData) {
                return response()->json([
                    'code' => 404,
                    'message' => 'No Google user data found in session.'
                ]);
            }

            $user = User::create([
                'name' => $googleUserData['name'],
                'email' => $googleUserData['email'],
                'google_id' => $googleUserData['google_id'],
                'role' => 'Customer',
                'country_code' => $request->country_code,
                'mobile_no' => $request->mobile_no,
            ]);

            session()->forget('google_user');

            Auth::guard('users')->login($user, true);
            $url = session('return_url');
            return response()->json(['code' => 200,'message' => 'Login Successful','url' => $url]);
        }
    }

    // public function myaccount(Request $request)
    // {   
    //     if(checkAuth()){
    //         $user = User::where('id', Auth::guard('users')->id())->first();
    //         return view('websitefrontend.login.my-account',['pagename' => 'index.php'],compact('user'));
    //     }else{
    //         return redirect()->route('index');
    //     }
    // }
    
    public function myaccount(Request $request)
    {   
        if(checkAuth()){
            $user = User::where('id', Auth::guard('users')->id())->first();
            $state_id = DB::table('states_web')->where('name',  $user->state)->first();

            $id =  $user->id;
            $statesData = DB::table('states_web')->get();
            $cityQuery = DB::table('cities_web');

            $cityQuery->when(!empty($state_id), function ($q) use ($id, $state_id) {
                return $q->where('state_id', $state_id->id);
            });
            $citiesData = $cityQuery->orderBy('name')->get();
            return view('websitefrontend.login.my-account',['pagename' => 'index.php'],compact('user','statesData','citiesData'));
          //  return view('websitefrontend.login.my-account',['pagename' => 'index.php'],compact('user'));
        }else{
            return redirect()->route('index');
        }
    }
    
    public function GetCity($id){
        //dd($id);

        $states = DB::table('states_web')->where('name',  $id)->first();
        $city = DB::table('cities_web')->where('state_id',$states->id)->get();
        return response()->json([
            'status' => true,
            'city' => $city,
            'message' => "state in city",
        ], 201);
    }

    public function profilesubmit(Request $request)
    {   
        $validate = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
           // 'state' => 'required',
           // 'city' => 'required',
           
            'state' => 'required_if:country_name,India',
            'city' => 'required_if:country_name,India',
            'state_input' => 'required_unless:country_name,India',
            'city_input' => 'required_unless:country_name,India',
           
           
            'zipcode' => 'required',
            'address' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            
            $state = $request->country_name === "India" ? $request->state : $request->state_input;
           $city = $request->country_name === "India" ? $request->city : $request->city_input;
           
           
            $data = [
                'name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'country_code' => $request->country_code,
                'mobile_no' => $request->mobile,
                //'state' => $request->state,
               // 'city' => $request->city,
               
               'country_name' => $request->country_name,
                'state' => $state,
                'city' => $city,
               
                'zipcode' => $request->zipcode,
                'address' => $request->address,
            ];

            $categorySubmit = User::where('id',Auth::guard('users')->id())->update($data);

            if ($categorySubmit) {
                return response()->json(['code' => 200, 'message' => 'Profile updated successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    public function mybooking(Request $request)
    {   
        if(checkAuth()){
            $user = User::where('id', Auth::guard('users')->id())->first();
            $booking = PropertyBooking::with('home')->where('user_id', Auth::guard('users')->id())->get();
          //  dd($booking);
            return view('websitefrontend.login.my-bookings',['pagename' => 'index.php'],compact('user','booking'));
        }else{
            return redirect()->route('index');
        }
    }

    public function logout()
    {
        Auth::guard('users')->logout(); // Log out the customer
        session()->forget('session_user');
        session()->forget('BookingDetail');
        return redirect('/login')->with('message', 'You have been logged out.');
    }
}
