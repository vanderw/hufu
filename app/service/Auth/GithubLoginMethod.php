<?php
namespace app\service\Auth;

use app\model\User;
use app\model\UserOauthAccount;
use GuzzleHttp\Client;

class GithubLoginMethod extends GeneralLoginMethod
{
    // Hardcoded credentials for scaffold MVP
    private const CLIENT_ID = 'SC_GITHUB_CLIENT_ID';
    private const CLIENT_SECRET = 'SC_GITHUB_CLIENT_SECRET';

    public static function code(): string
    {
        return 'github';
    }

    public function name(): string
    {
        return 'GitHub';
    }

    public function sort(): int
    {
        return 20;
    }

    public function getAuthUrl(string $redirectUri, array $state = []): ?string
    {
        $stateParams = http_build_query($state);
        $url = "https://github.com/login/oauth/authorize?";
        $url .= http_build_query([
            'client_id' => self::CLIENT_ID,
            'redirect_uri' => $redirectUri,
            'scope' => 'read:user user:email',
            'state' => $stateParams
        ]);

        return $url;
    }

    public function register(array $payload): User
    {
        // For OAuth, registration is inherently bundled into login Upsert logic.
        return $this->login($payload);
    }

    public function login(array $payload): User
    {
        $code = $payload['code'] ?? null;
        $appId = $payload['app_id'] ?? null;
        $orgId = $payload['org_id'] ?? null;

        if (empty($code)) {
            throw new \Exception("Authorization Code from GitHub is missing.");
        }

        $client = new Client();
        
        // 1. Swap Code for Access Token
        $tokenResponse = $client->post('https://github.com/login/oauth/access_token', [
            'headers' => ['Accept' => 'application/json'],
            'form_params' => [
                'client_id' => self::CLIENT_ID,
                'client_secret' => self::CLIENT_SECRET,
                'code' => $code,
            ]
        ]);

        $tokenData = json_decode($tokenResponse->getBody(), true);
        if (!isset($tokenData['access_token'])) {
            throw new \Exception("Failed to exchange access token with GitHub.");
        }

        $accessToken = $tokenData['access_token'];

        // 2. Fetch User Object
        $userResponse = $client->get('https://api.github.com/user', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
            ]
        ]);

        $githubUser = json_decode($userResponse->getBody(), true);
        $githubId = (string)($githubUser['id'] ?? '');
        $email = $githubUser['email'] ?? ($githubUser['login'] . '@github.local');

        if (empty($githubId)) {
            throw new \Exception("Could not extract Github Account ID.");
        }

        // 3. Upsert Logic
        // Check if oauth account is bound
        $oauthAccount = UserOauthAccount::where('login_method_code', self::code())
            ->where('platform_account_id', $githubId)
            ->first();

        if ($oauthAccount) {
            // Already logged in before
            $user = $oauthAccount->user;
        } else {
            // Register a new internal bound User Record safely
            $user = User::create([
                'email' => $email,
                'name' => $githubUser['name'] ?? $githubUser['login'],
                'nickname' => $githubUser['login'] ?? null,
                'avatar' => $githubUser['avatar_url'] ?? null,
                'app_id' => $appId,
                'organization_id' => $orgId,
                'register_method_code' => self::code(),
                'status' => 1,
            ]);

            UserOauthAccount::create([
                'user_id' => $user->id,
                'login_method_code' => self::code(),
                'platform_account_id' => $githubId,
                'access_token' => $accessToken,
                'raw_data' => $githubUser,
            ]);
        }

        return $user;
    }
}
