<?php
namespace app\controller\admin;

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
        $name = $request->post('name');
        if (empty($name)) {
            return redirect('/admin/organizations'); // Naive scaffold error handling
        }

        Organization::create([
            'name' => $name,
            'description' => $request->post('description', ''),
            'status' => 1
        ]);

        return redirect('/admin/organizations');
    }

    public function delete(Request $request): Response
    {
        $id = $request->post('id');
        if ($id) {
            Organization::destroy($id);
        }
        return redirect('/admin/organizations');
    }
}
