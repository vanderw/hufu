<?php

namespace app\controller\api;

use support\Log;
use support\Request;
use support\Response;

class LoginController
{
    /**
     * Standard JSON envelope wrapper
     */
    protected function jsonResponse(int $code, string $msg, array $data = []): Response
    {
        return json([
            'code' => $code,
            'msg'  => $msg,
            'data' => $data,
        ]);
    }

    public function register(Request $request): Response
    {
        try {
            $payload = $request->post();
            
            // Hardcode email/password method for MVP Phase 4
            $authMethod = new \app\service\Auth\EmailPasswordLoginMethod(null);
            $user = $authMethod->register($payload);
            
            Log::info("New user registered: {$user->email} (ID: {$user->id}) for App ID: " . ($payload['app_id'] ?? 'N/A'));

            return $this->jsonResponse(0, 'Registration successful', [
                'user' => $user->toArray()
            ]);
        } catch (\Exception $e) {
            Log::error("Registration failed: " . $e->getMessage(), ['payload' => $request->post()]);
            return $this->jsonResponse(1, $e->getMessage());
        }
    }

    public function login(Request $request): Response
    {
        try {
            $payload = $request->post();
            $appId = $payload['app_id'] ?? null;
            
            $authMethod = new \app\service\Auth\EmailPasswordLoginMethod(null);
            $user = $authMethod->login($payload);
            
            $token = \app\support\JwtToken::generateToken($user, (int)$appId);
            
            Log::info("User login successful: {$user->email} (ID: {$user->id}) for App ID: {$appId}");

            return $this->jsonResponse(0, 'Login successful', [
                'token' => $token,
                'user' => $user->toArray()
            ]);
        } catch (\Exception $e) {
            Log::error("Login failed: " . $e->getMessage(), ['email' => $request->post('email'), 'app_id' => $request->post('app_id')]);
            return $this->jsonResponse(1, $e->getMessage());
        }
    }

    public function logout(Request $request): Response
    {
        return $this->jsonResponse(0, 'Logout endpoint scaffolded');
    }

    public function resetPassword(Request $request): Response
    {
        return $this->jsonResponse(0, 'Reset password endpoint scaffolded');
    }

    public function changePassword(Request $request): Response
    {
        return $this->jsonResponse(0, 'Change password endpoint scaffolded');
    }

    public function verify(Request $request): Response
    {
        $appId = ltrim($request->post('app_id', ''), '#'); // Clean up any '#' from UI copy-pastes
        $appSecret = $request->post('app_secret');
        $token = $request->post('token');

        if (empty($appId) || empty($appSecret) || empty($token)) {
            return $this->jsonResponse(1, 'Missing required verification parameters.');
        }

        // Validate App Entity explicitly linking the cryptographic secret securely
        $app = \app\model\App::where('id', $appId)
            ->where('app_secret', $appSecret)
            ->where('status', 1)
            ->first();

        if (!$app) {
            Log::warning("Token verification failed: Invalid App ID or Secret. App ID: {$appId}");
            return $this->jsonResponse(1, 'Invalid Application Context or Cryptographic Secret.');
        }

        try {
            // Unpack cryptographically utilizing predefined HMAC setup natively
            $payload = \app\support\JwtToken::decodeToken($token);

            // Establish Cross-Tenant verification bounding limits explicitly 
            if ((int)($payload->app_id) !== (int)$appId) {
                Log::warning("Token verification failed: App ID mismatch. Token App ID: {$payload->app_id}, Requested App ID: {$appId}");
                return $this->jsonResponse(1, 'Access Token functionally conflicts with this SaaS Application boundary.');
            }

            // Surface explicit verified Native Model details
            $user = \app\model\User::find($payload->user_id);
            if (!$user || $user->status === 0) {
                Log::warning("Token verification failed: User not found or disabled. User ID: {$payload->user_id}");
                return $this->jsonResponse(1, 'User bound explicitly to this token representation is structurally unbound or disabled.');
            }

            Log::info("Token verified successfully for User ID: {$user->id}, App ID: {$appId}");

            return $this->jsonResponse(0, 'Token successfully verified & active', [
                'user' => $user->toArray(),
                'iat'  => $payload->iat,
                'exp'  => $payload->exp,
            ]);

        } catch (\Exception $e) {
            Log::error("Token verification failed: " . $e->getMessage());
            return $this->jsonResponse(1, 'Token cryptographic parsing failed natively: ' . $e->getMessage());
        }
    }

    public function oauthRedirect(Request $request, string $method)
    {
        if ($method !== 'github') {
            return $this->jsonResponse(1, 'Unsupported OAuth method');
        }

        $authMethod = new \app\service\Auth\GithubLoginMethod(null);
        $callbackUri = 'http:' . $request->url() . '/callback'; 
        
        $url = $authMethod->getAuthUrl($callbackUri, ['app_id' => $request->get('app_id', 1)]);

        if (!$url) {
            return $this->jsonResponse(1, 'Method does not support redirection');
        }

        return redirect($url);
    }

    public function oauthCallback(Request $request, string $method): Response
    {
        if ($method !== 'github') {
            return $this->jsonResponse(1, 'Unsupported OAuth method');
        }

        try {
            $authMethod = new \app\service\Auth\GithubLoginMethod(null);
            
            $stateArray = [];
            parse_str($request->get('state', ''), $stateArray);
            
            $payload = [
                'code' => $request->get('code'),
                'app_id' => $stateArray['app_id'] ?? null,
                'org_id' => null,
            ];
            
            $user = $authMethod->login($payload);
            $token = \app\support\JwtToken::generateToken($user, (int)($payload['app_id']));
            
            return $this->jsonResponse(0, 'OAuth Login successful', [
                'token' => $token,
                'user' => $user->toArray()
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse(1, $e->getMessage());
        }
    }
}
