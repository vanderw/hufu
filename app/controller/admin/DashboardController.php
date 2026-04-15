<?php
namespace app\controller\admin;

use support\Request;
use support\Response;
use app\model\User;
use app\model\App;
use app\model\Organization;

class DashboardController
{
    public function index(Request $request): Response
    {
        $stats = [
            'users_count' => User::count(),
            'apps_count' => App::count(),
            'orgs_count' => Organization::count(),
        ];

        return view('admin/dashboard', ['stats' => $stats]);
    }
}
