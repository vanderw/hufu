<?php
namespace app\controller\admin;

use support\Request;
use support\Response;
use app\model\User;

class UserController
{
    public function index(Request $request): Response
    {
        $users = User::with(['app', 'organization'])->orderBy('created_at', 'desc')->get();
        return view('admin/users/index', ['users' => $users]);
    }

    public function toggleStatus(Request $request): Response
    {
        $id = $request->post('id');
        if ($id) {
            $user = User::find($id);
            if ($user) {
                $user->status = $user->status === 1 ? 0 : 1;
                $user->save();
            }
        }
        return redirect('/admin/users');
    }

    public function delete(Request $request): Response
    {
        $id = $request->post('id');
        if ($id) {
            User::destroy($id);
        }
        return redirect('/admin/users');
    }

    public function store(Request $request): Response
    {
        $email = $request->post('email');
        $password = $request->post('password');
        $name = $request->post('name');

        if ($email && $password) {
            $user = new User();
            $user->email = $email;
            $user->name = $name;
            $user->password = password_hash($password, PASSWORD_BCRYPT);
            $user->register_method_code = 'SYSTEM_ADMIN';
            $user->status = 1;
            $user->save();
        }

        return redirect('/admin/users');
    }
}
