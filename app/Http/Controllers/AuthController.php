<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class AuthController extends Controller{
    public function login()
    {
        if (!session()->has('userlogin')) {
            session(['userlogin' => 0]);
            session(['checklogin' => 0]);
            session(['last_login_attempt'=> 0]) ;
        }
        return view('Auth.login');
    }

    public function checklogin(Request $request)
    {
        $lockoutTime = 5 * 60;
        if (session("checklogin")>5 && (now()->timestamp - session('last_login_attempt') < $lockoutTime)) {
            $remaining = $lockoutTime - (now()->timestamp - session('last_login_attempt'));
            return back()->withErrors([
                'username' => 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau ' . ceil($remaining / 60) . ' phút.'
            ]);
        }
        if(session("userlogin")>5){
            $secret = '6LcvRjcrAAAAACXcAfdZLBMlHbAdxiVzyK48ySiS';
            $response = request('g-recaptcha-response');
            $remoteip = $request->ip();
            $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$remoteip");
            $data = json_decode($verify);
            if(!$data->success){
                return back()->withErrors(['username' => 'Vui lòng xác thực bạn không phải người máy!']);
            }
        }
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];
        $user=User::where('username','=',$request->username)->first();
        if($user!=null){
            session(['last_login_attempt' => now()->timestamp]);
            if (auth()->attempt($credentials)) {
                $user = auth()->user();
                if ($user->isactive == 0) {
                    auth()->logout();
                    session(['userlogin' => session('userlogin') + 1]);
                    return back()->withErrors(['username' => 'Tài khoản của bạn đã bị khóa vui lòng liên hệ admin.']);
                }
                session(['checklogin' =>0]);
                $request->session()->regenerate();
                session(['userlogin' => session('userlogin') - 1]);
                return redirect()->intended('/');
            }
            session(['checklogin' => session('checklogin') + 1]);
            return back()->withErrors(['username' => 'Sai tài khoản hoặc mật khẩu.']);
        }
        session(['userlogin' => session('userlogin') + 1]);
        return back()->withErrors(['username' => 'Sai tài khoản hoặc mật khẩu.']);
        
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('login');
    }
    public function register()
    {
        $user = Auth::user();
        if (!session()->has('userlogin')) {
            session(['userlogin' => 0]);
        }
        return view('Auth.register', compact('user'));
    }
    public function handleRegister(Request $request)
    {
        $user0 = Auth::user();
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tbluser', 'username'),
            ],
            'password' => 'required|min:6',
        ]);

        $user = \App\Models\User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'roleid' => 2, 
            'createddate' => now(),
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công!');
    }
}
?>