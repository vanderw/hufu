<?php
/**
 * This file is part of webman.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    walkor<walkor@workerman.net>
 * @copyright walkor<walkor@workerman.net>
 * @link      http://www.workerman.net/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

use Webman\Route;
use app\controller\api\LoginController;
use app\controller\admin\DashboardController;
use app\controller\FrontendController;
use Webman\Http\Request;

// Fallback Route
Route::any('/', function (Request $request) {
    return response('Welcome to Hufu Authenticator Scaffold');
});

// User-Facing Views
Route::get('/app/{app_id}/login', [FrontendController::class, 'login']);

Route::group('/api/login', function () {
    Route::post('/register', [LoginController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::post('/reset-password', [LoginController::class, 'resetPassword']);
    Route::post('/change-password', [LoginController::class, 'changePassword']);
    Route::post('/verify', [LoginController::class, 'verify']);

    // OAuth integrations
    Route::get('/oauth/{method}', [LoginController::class, 'oauthRedirect']);
    Route::get('/oauth/{method}/callback', [LoginController::class, 'oauthCallback']);
});

use app\controller\admin\OrganizationController;
use app\controller\admin\AppController;
use app\controller\admin\AdminUserController;
use app\middleware\AdminAuth;

Route::group('/admin', function () {
    // Authentication (Unprotected by middleware logic handled inside process)
    Route::get('/login', [AdminUserController::class, 'login']);
    Route::post('/login', [AdminUserController::class, 'doLogin']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Admin User Profile
    Route::get('/profile', [AdminUserController::class, 'profile']);
    Route::post('/profile/update', [AdminUserController::class, 'updateProfile']);
    Route::post('/profile/password', [AdminUserController::class, 'updatePassword']);
    Route::post('/logout', [AdminUserController::class, 'logout']);

    Route::get('/organizations', [OrganizationController::class, 'index']);
    Route::post('/organizations/store', [OrganizationController::class, 'store']);
    Route::post('/organizations/delete', [OrganizationController::class, 'delete']);
    
    Route::get('/apps', [AppController::class, 'index']);
    Route::post('/apps/store', [AppController::class, 'store']);
    Route::post('/apps/delete', [AppController::class, 'delete']);

    Route::get('/users', [\app\controller\admin\UserController::class, 'index']);
    Route::post('/users/store', [\app\controller\admin\UserController::class, 'store']);
    Route::post('/users/toggle', [\app\controller\admin\UserController::class, 'toggleStatus']);
    Route::post('/users/delete', [\app\controller\admin\UserController::class, 'delete']);

    Route::get('/settings', [\app\controller\admin\SettingController::class, 'index']);
    Route::post('/settings/update', [\app\controller\admin\SettingController::class, 'update']);
})->middleware([AdminAuth::class]);
