<?php
namespace app\middleware;

use Webman\MiddlewareInterface;
use Webman\Http\Response;
use Webman\Http\Request;

class AdminAuth implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        $session = $request->session();
        $adminId = $session->get('admin_id');

        // Check if admin is logged in
        if (!$adminId && !in_array($request->path(), ['/admin/login'])) {
            return redirect('/admin/login');
        }

        return $handler($request);
    }
}
