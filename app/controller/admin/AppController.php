<?php
namespace app\controller\admin;

use support\Log;
use support\Request;
use support\Response;
use app\model\App;

use app\model\Organization;

class AppController
{
    public function index(Request $request): Response
    {
        $apps = App::with(['organization', 'loginMethods'])->orderBy('created_at', 'desc')->get();
        $organizations = Organization::orderBy('name', 'asc')->get();
        return view('admin/apps/index', [
            'apps' => $apps,
            'organizations' => $organizations
        ]);
    }

    public function store(Request $request): Response
    {
        $id = $request->post('id');
        $name = $request->post('name');
        $organization_id = $request->post('organization_id');
        $methods = $request->post('methods', []);
        
        if (empty($name) || empty($organization_id)) {
            return redirect('/admin/apps');
        }

        if ($id) {
            $app = App::find($id);
            if (!$app) {
                Log::warning("App update failed: App not found. ID: {$id}");
                return redirect('/admin/apps');
            }
            $app->update([
                'organization_id' => $organization_id,
                'name' => $name,
            ]);
            Log::info("App updated: {$name} (ID: {$app->id})");
        } else {
            $app = App::create([
                'organization_id' => $organization_id,
                'name' => $name,
                'app_secret' => bin2hex(random_bytes(32)),
                'status' => 1
            ]);
            Log::info("New app created: {$name} (ID: {$app->id}) in Organization ID: {$organization_id}");
        }

        // Sync App Login Methods
        \app\model\AppLoginMethod::where('app_id', $app->id)->delete();
        foreach ($methods as $code => $config) {
            if (!empty($config['enabled'])) {
                unset($config['enabled']);
                
                \app\model\AppLoginMethod::create([
                    'app_id' => $app->id,
                    'login_method_code' => strtolower($code),
                    'login_method_params' => $config,
                    'is_enabled' => true
                ]);
            }
        }
        Log::info("App login methods synced for App ID: {$app->id}");

        return redirect('/admin/apps');
    }

    public function delete(Request $request): Response
    {
        $id = $request->post('id');
        if ($id) {
            App::destroy($id);
            Log::info("App deleted: ID {$id}");
        }
        return redirect('/admin/apps');
    }
}
