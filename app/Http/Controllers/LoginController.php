<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;


class LoginController extends Controller
{
    public function showLoginForm(){

        // Already logged in → don't show login again; go back to last intended/last page.
        if (session()->has('member_id')) {
            $intended = session('url.intended') ?: session('last_page');
            return redirect($intended ?: route('dashboard'));
        }

        return view('auth.login');
    }

    public function loginCheck(Request $request){
        // return $request;
        $email = strtolower($request->email);
        if ($user = Member::where('email',$email)->first()) {
            // dd("ok");
//            $passInfo = PasswordChange::where('customer_id',$customer->id)->first();
//            $confirm = isset($passInfo) ? $passInfo->confirmation : '';
                if(Hash::check($request->password, $user->password)) {
                            $roleName = $user->role ? $user->role->name : $user->role_name;

                            $logged_in_data = session([
                                'member_name' => $user->full_name,
                                'member_id' => $user->id,
                                'email'=> $email,
                                'role'=> $user->role_id,
                                'role_name'=> $roleName,
                                'user_status'=> $user->status,
                                'profile'=> $user->photo,
                                'phone'=> $user->phone_no,
                                'address'=> $user->address,

                            ]);
                            // return view('home.dashboard');
                            if ($user->status != 1) {
                                session()->flush();
                                return redirect('/')->with('error', 'Your account is not active, Please contact with manager.');
                            }

                            // Remember Me: persistent cookie + token so session-expiry/login restores this account.
                            if ($request->boolean('remember')) {
                                $token = Str::random(60);
                                $user->remember_token = $token;
                                $user->save();
                                Cookie::queue(Cookie::make('remember_member', $user->id.'|'.$token, 60 * 24 * 30));
                            }

                            return redirect()->intended(route('dashboard')); // back to last intended page, else dashboard
                    }

                        else {
                            return back()->with('error','Wrong Password');
                        }
    }
        else {
            return back()->with('error','Please give the valid email');

        }
              
        
     }
                

    public function userLogout(){
        // Clear remember-me token + cookie
        $mid = session()->get('member_id');
        if ($mid) { Member::where('id', $mid)->update(['remember_token' => null]); }
        $forget = session()->flush();
        Cookie::queue(Cookie::forget('remember_member'));
        // dd($forget);
        return redirect('/');
    }
}
