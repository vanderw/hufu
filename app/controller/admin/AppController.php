<?php
namespace app\controller\admin;

use support\Request;
use support\Response;
use app\model\App;

use app\model\Organization;

class AppController
{
    public function index(Request $request): Response
    {
        $apps = App::with('organization')->orderBy('created_at', 'desc')->get();
        $organizations = Organization::orderBy('name', 'asc')->get();
        return view('admin/apps/index', [
            'apps' => $apps,
            'organizations' => $organizations
        ]);
    }

    public function store(Request $request): Response
    {
        $name = $request->post('name');
        $organization_id = $request->post('organization_id');
        $methods = $request->post('methods', []);
        
        if (empty($name) || empty($organization_id)) {
            return redirect('/admin/apps'); // Minimal scaffold defense
        }

        $app = App::create([
            'organization_id' => $organization_id,
            'name' => $name,
            'app_secret' => bin2hex(random_bytes(32)), // Supreme security mapping 64-char string
            'status' => 1
        ]);

        // Inject App Login Methods
        foreach ($methods as $code => $config) {
            if (!empty($config['enabled'])) {
                // Ensure 'enabled' boolean isn't stored in parameters json natively
                unset($config['enabled']);
                
                \app\model\AppLoginMethod::create([
                    'app_id' => $app->id,
                    'login_method_code' => strtoupper($code),
                    'login_method_params' => $config, // Auto casts to json via Model
                    'is_enabled' => true
                ]);
            }
        }

        return redirect('/admin/apps');
    }

    public function delete(Request $request): Response
    {
        $id = $request->post('id');
        if ($id) {
            App::destroy($id);
        }
        return redirect('/admin/apps');
    }
}
