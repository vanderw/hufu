<?php
namespace app\controller;

use support\Request;
use support\Response;
use app\model\App;

class FrontendController
{
    public function login(Request $request, string $appId): Response
    {
        $app = App::find($appId);
        
        if (!$app || $app->status === 0) {
            return response('Application Context Missing or Disabled.', 404);
        }

        return view('frontend/login', ['app' => $app]);
    }
}
