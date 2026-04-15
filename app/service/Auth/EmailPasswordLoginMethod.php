<?php
namespace app\service\Auth;

use app\model\User;

class EmailPasswordLoginMethod extends GeneralLoginMethod
{
    public static function code(): string
    {
        return 'email_password';
    }

    public function name(): string
    {
        return 'Email & Password';
    }

    public function sort(): int
    {
        return 10;
    }

    public function register(array $payload): User
    {
        $email = $payload['email'] ?? '';
        $password = $payload['password'] ?? '';
        $appId = $payload['app_id'] ?? null;
        $orgId = $payload['org_id'] ?? null;

        if (empty($email) || empty($password)) {
            throw new \Exception("Email and password are required.");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email format.");
        }

        // Check if an account already exists for this app boundary
        $exists = User::where('email', $email)->where('app_id', $appId)->exists();
        if ($exists) {
            throw new \Exception("Email already registered for this app.");
        }

        // Persist User
        $user = User::create([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'app_id' => $appId,
            'organization_id' => $orgId,
            'register_method_code' => self::code(),
            'status' => 1,
        ]);

        return $user;
    }

    public function login(array $payload): User
    {
        $email = $payload['email'] ?? '';
        $password = $payload['password'] ?? '';
        $appId = $payload['app_id'] ?? null;

        if (empty($email) || empty($password)) {
            throw new \Exception("Email and password are required.");
        }

        $user = User::where('email', $email)->where('app_id', $appId)->first();
        if (!$user) {
            throw new \Exception("Account not found.");
        }

        if (!password_verify($password, $user->password)) {
            throw new \Exception("Incorrect password.");
        }

        return $user;
    }
}
