<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\DriverPunchIn;
use Illuminate\Support\Facades\Validator;
use App\Mail\SendOtpMail;
use App\Mail\ForgotpasswordMail;
use Illuminate\Support\Facades\Mail;
use Hash;
use DB;
class AuthController extends Controller
{    
    public function forgotPassword(Request $request){
         $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 422,'message' => $validator->errors(), 'data'  =>[] ], 422);
        }
        
        if($user = User::where('email',$request->email)->first()){
            
            $token = $request->email.'@@'.$user->id;
            $mailData = [
                'title' => 'Reset Password Link',
                'body' => 'Reset Password Link is :',
                'link' => url('reset-password/'.base64_encode($token)),
            ];
        
        if(Mail::to($request->email)->send(new ForgotpasswordMail($mailData))){
            return response()->json(['status' => 200,'message' => "We've sent a password reset link to your registered email address.", 'data'  =>[]],200);
        }else{
            return response()->json(['status' => 200,'message' => 'Internal Server Error.', 'otp'  =>''],200);
        }
            
        }else{
            return response()->json(['status' => 422,'message' => 'Please Enter your valid email'], 422);
        }
    }
    

    public function loginWithEmail(Request $request){
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 422, 'message' => $validator->errors(), 'data' => []], 422);
        }

        $user = Admin::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['status' => 200, 'message' => 'Invalid credentials.', 'data' => []], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['status' => 200, 'message' => 'Login successful.', 'access_token' => $token, 'token_type' => 'Bearer','data' => $user]);  
    }
    
    public function login(Request $request){
        
        $validator = Validator::make($request->all(), [
            'mobile'   => 'required_without:email|nullable|string',
            'email'    => 'required_without:mobile|nullable|string',
            'password' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => 422, 'message' => $validator->errors(), 'data' => []], 422);
        }

        $identifier = trim((string) ($request->input('mobile') ?: $request->input('email')));
        if ($identifier === '') {
            return response()->json(['status' => 422, 'message' => 'Mobile number or email is required.', 'data' => []], 422);
        }
    
        $user = Admin::whereIn('role_id', [2, 3])
            ->where('is_hidden', 0)
            ->where(function($q) use ($identifier) {
                $q->where('phone', $identifier)->orWhere('email', $identifier);
            })->first();
    
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['status' => 401, 'message' => 'Invalid mobile number/email or password.', 'data' => []], 401);
        }

        if ((string) $user->status !== '1') {
            return response()->json(['status' => 403, 'message' => 'Your account is inactive. Please contact Admin.', 'data' => []], 403);
        }

        Admin::where('id', $user->id)->update(['last_login' => now()]);
        $user->last_login = now();
    
        // Create Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;
        
        $isActivePunch = DriverPunchIn::where('user_id', $user->id)
            ->whereDate('created_at', date('Y-m-d'))
            ->whereNull('punch_out_time')
            ->exists();
        $user->panch_in_status = $isActivePunch ? "active" : "inactive";
        
        return response()->json([ 'status' => 200, 'message' => 'Login successful.', 'access_token' => $token, 'token_type' => 'Bearer', 'data' => $user], 200);
    }


    public function logout(Request $request)
    {
        $user = $request->user('sanctum') ?? $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
            return response()->json(['status' => 200, 'message' => 'Logout successful.', 'data' => []], 200);
        }

        return response()->json(['status' => 401, 'message' => 'Token expired or unauthenticated.', 'data' => []], 401);
    }
    
    
    // public function teacherProfile(Request $request){
    //     $validator = Validator::make($request->all(), [
    //         'user_id' => 'required|integer',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => 422,'message' => $validator->errors(), 'data'  =>[]], 422);
    //     }
        
    //     $result = Admin::join('district','admins.district_id','district.id')
    //                     ->join('villages','admins.village_id','villages.id')
    //                     ->join('ward','admins.ward_id','ward.id')
    //                 ->where('admins.id',$request->user_id)->first(['admins.*','district.district_name','villages.village_name','ward.ward_name']);
    //     if($result){
    //         return response()->json(['status' => 200,'message' => 'M-pin Updated Successfully.', 'data'  =>$result],200);
    //     }else{
    //         return response()->json(['status' => 200,'message' => 'Internal Server Error.', 'data'  =>[]],200);
    //     }
    // }
    
    // public function setMPin(Request $request){
    //     $validator = Validator::make($request->all(), [
    //         'm_pin' => 'required|integer|max_digits:6',
    //         'user_id' => 'required|integer',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => 422,'message' => $validator->errors(), 'data'  =>[]], 422);
    //     }
        
    //     $result = Admin::where('id',$request->user_id)->update(['m_pin' => $request->m_pin]);
    //     if($result){
    //         return response()->json(['status' => 200,'message' => 'M-pin Updated Successfully.', 'data'  =>[]],200);
    //     }else{
    //         return response()->json(['status' => 200,'message' => 'Internal Server Error.', 'data'  =>[]],200);
    //     }
    // }

    public function updateProfile(Request $request){
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer',
            'name'     => 'required|string',
            'email'    => "required|email|unique:users,email,$request->customer_id", // Email id not change
            'phone'    => 'required|integer|digits:10',
            'self_photo' => 'nullable|file|mimes:jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 422,'message' => $validator->errors(), 'data'  =>[]], 422);
        }
        
        $data = array(
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
        );
            
        if ($request->hasFile('self_photo')) {
            $sample_file = $request->file('self_photo');
            $file_name = $this->rand_string(14) . '.' . $sample_file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/shopkeeper');
            $sample_file->move($destinationPath, $file_name);
            $data['image'] = $file_name;
        }

        $result = User::where('id',$request->customer_id)->update($data);
        if($result){
            return response()->json(['status' => 200,'message' => 'Profile Updated Successfully.', 'data'  =>[]],200);
        }else{
            return response()->json(['status' => 200,'message' => 'Internal Server Error.', 'data'  =>[]],200);
        }
    }


    public function adminContact(Request $request) {
        $admin = DB::table('admins')->where('role_id', 1)->first(['phone', 'email']);
        $site_contact = DB::table('settings')->where('slug', 'site_contact')->first();
        
        $contact = $admin && !empty($admin->phone) ? $admin->phone : ($site_contact ? $site_contact->value : '');
        
        return response()->json([
            'status' => 200,
            'message' => 'Admin contact fetched successfully.',
            'data' => [
                'phone' => $contact,
                'email' => $admin ? $admin->email : ''
            ]
        ], 200);
    }

}
