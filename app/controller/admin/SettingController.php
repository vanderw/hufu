<?php
namespace app\controller\admin;

use support\Request;
use support\Response;
use app\model\Setting;

class SettingController
{
    public function index(Request $request): Response
    {
        // Extract native key-values effectively bypassing verbose iterators naturally
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin/settings/index', ['settings' => $settings]);
    }

    public function update(Request $request): Response
    {
        $postData = $request->post();
        
        foreach ($postData as $key => $val) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $val, 'description' => 'Configured by Admin Panel']
            );
        }

        return redirect('/admin/settings');
    }
}
