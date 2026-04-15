<?php
namespace app\controller\admin;

use support\Log;
use support\Request;
use support\Response;
use app\model\Organization;

class OrganizationController
{
    public function index(Request $request): Response
    {
        $organizations = Organization::orderBy('created_at', 'desc')->get();
        return view('admin/organizations/index', ['organizations' => $organizations]);
    }

    public function store(Request $request): Response
    {
        $id = $request->post('id');
        $name = $request->post('name');
        if (empty($name)) {
            return redirect('/admin/organizations');
        }

        if ($id) {
            $org = Organization::find($id);
            if ($org) {
                $org->update([
                    'name' => $name,
                    'description' => $request->post('description', ''),
                ]);
                Log::info("Organization updated: {$name} (ID: {$org->id})");
            } else {
                Log::warning("Organization update failed: ID {$id} not found.");
            }
        } else {
            $org = Organization::create([
                'name' => $name,
                'description' => $request->post('description', ''),
                'status' => 1
            ]);
            Log::info("New organization created: {$name} (ID: {$org->id})");
        }

        return redirect('/admin/organizations');
    }

    public function delete(Request $request): Response
    {
        $id = $request->post('id');
        if ($id) {
            Organization::destroy($id);
            Log::info("Organization deleted: ID {$id}");
        }
        return redirect('/admin/organizations');
    }
}
