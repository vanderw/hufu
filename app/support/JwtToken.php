<?php
namespace app\support;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use app\model\User;

class JwtToken
{
    /**
     * Should be loaded from ENV or config, but we hardcode a scaffold secret temporarily.
     */
    private const SECRET = 'hufu_super_secret_jwt_encryption_key_2026_xyz';
    private const ALGO = 'HS256';

    /**
     * Generate a signed JWT for a given User instance
     * 
     * @param User $user
     * @param int|null $appId
     * @param int|null $organizationId
     * @return string
     */
    public static function generateToken(User $user, ?int $appId = null, ?int $organizationId = null): string
    {
        $issuedAt = time();
        $expire = $issuedAt + 86400; // 24-hours

        $payload = [
            'iat' => $issuedAt,
            'exp' => $expire,
            'sub' => $user->id,
            'app_id' => $appId,
            'org_id' => $organizationId,
            'email' => $user->email,
        ];

        return JWT::encode($payload, self::SECRET, self::ALGO);
    }

    /**
     * Decode and verify a token string
     * 
     * @param string $token
     * @return object
     * @throws \Exception If verification fails or expired
     */
    public static function decodeToken(string $token): object
    {
        return JWT::decode($token, new Key(self::SECRET, self::ALGO));
    }
}
