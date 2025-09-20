<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class ProfileController extends Controller{

    public function updateaccount()
    {
        $user = Auth::user();
        if (!session()->has('userlogin')) {
            session(['userlogin' => 0]);
        }
        return view('Auth.updateaccount', compact('user'));
    }
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = Auth::user();

        if ($user->avatar && file_exists(public_path($user->avatar)) && !str_contains($user->avatar, 'default')) {
            unlink(public_path($user->avatar));
        }

        $file = $request->file('avatar');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = 'uploads/images/users/' . $filename;
        $file->move(public_path('uploads/images/users'), $filename);

        $user->avatar = $path;
        /** @var \App\Models\User $user */
        $user->save();

        return redirect()->back()->with('success', 'Ảnh đại diện đã được cập nhật!');
    }
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tbluser', 'username')->ignore($user->userid, 'userid'),
            ],
            'email' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tbluser', 'email')->ignore($user->userid, 'userid'),
            ],
            'phonenumber' => 'nullable|string|max:20',
            'new_password' => 'nullable|string|min:6',
            'confirm_password' => 'nullable|string|same:new_password',
        ], [
            'confirm_password.same' => 'Mật khẩu xác nhận không khớp với mật khẩu mới.',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
        ]);

        $user->name = $request->name;
        $user->address = $request->address;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phonenumber = $request->phonenumber;

        // Nếu có nhập mật khẩu mới, thì hash và cập nhật
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }
        /** @var \App\Models\User $user */
        $user->save();

        return redirect()->back()->with('success', 'Cập nhật tài khoản thành công!');
    }

}
?>