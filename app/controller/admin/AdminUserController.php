<?php
namespace app\controller\admin;

use support\Request;
use support\Response;
use support\Log;
use app\model\AdminUser;

class AdminUserController
{
    public function login(Request $request): Response
    {
        if ($request->session()->get('admin_id')) {
            return redirect('/admin/dashboard');
        }
        return view('admin/login');
    }

    public function doLogin(Request $request): Response
    {
        $username = $request->post('username');
        $password = $request->post('password');

        $admin = AdminUser::where('username', $username)->first();
        if (!$admin || !password_verify($password, $admin->password)) {
            Log::warning("Failed admin login attempt for username: {$username}");
            return view('admin/login', ['error' => 'Invalid username or password']);
        }

        if ($admin->status === 0) {
            Log::warning("Attempted login to disabled admin account: {$username}");
            return view('admin/login', ['error' => 'This account has been disabled']);
        }

        $request->session()->set('admin_id', $admin->id);
        $request->session()->set('admin_username', $admin->username);
        
        Log::info("Admin logged in: {$username} (ID: {$admin->id})");
        return redirect('/admin/dashboard');
    }

    public function profile(Request $request): Response
    {
        $adminId = $request->session()->get('admin_id');
        $admin = AdminUser::find($adminId);
        if (!$admin) {
            return redirect('/admin/login');
        }
        return view('admin/profile', ['admin' => $admin]);
    }

    public function updateProfile(Request $request): Response
    {
        $username = $request->post('username');
        if (!$username) {
            return redirect('/admin/profile');
        }

        $adminId = $request->session()->get('admin_id');
        $admin = AdminUser::find($adminId);
        if ($admin) {
            $admin->username = $username;
            $admin->save();
            $request->session()->set('admin_username', $admin->username);
            Log::info("Admin profile updated for user ID: {$admin->id}");
        }

        return redirect('/admin/profile');
    }

    public function updatePassword(Request $request): Response
    {
        $password = $request->post('password');
        $confirm = $request->post('password_confirmation');

        if ($password && $password === $confirm) {
            $adminId = $request->session()->get('admin_id');
            $admin = AdminUser::find($adminId);
            if ($admin) {
                $admin->password = password_hash($password, PASSWORD_BCRYPT);
                $admin->save();
                Log::info("Admin password updated for user ID: {$admin->id}");
            }
        }

        return redirect('/admin/profile');
    }

    public function logout(Request $request): Response
    {
        $username = $request->session()->get('admin_username');
        $request->session()->flush();
        Log::info("Admin logged out: {$username}");
        return redirect('/admin/login');
    }
}
