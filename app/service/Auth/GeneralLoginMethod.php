<?php
namespace app\service\Auth;

use app\model\User;
use app\model\AppLoginMethod;

abstract class GeneralLoginMethod
{
    /**
     * @var AppLoginMethod|null The configured params for a specific App
     */
    protected ?AppLoginMethod $config;

    public function __construct(?AppLoginMethod $config = null)
    {
        $this->config = $config;
    }

    /**
     * Unique string identifier for this login method (e.g. 'email_password', 'github')
     * 
     * @return string
     */
    abstract public static function code(): string;

    /**
     * Display name for the login method
     * 
     * @return string
     */
    abstract public function name(): string;

    /**
     * Sort order priority in the UI
     * 
     * @return int
     */
    abstract public function sort(): int;

    /**
     * Determine and construct an optional OAuth redirection URI if this method requires browser flow 
     * 
     * @param string $redirectUri
     * @param array $state Optional state payload parameters
     * @return string|null
     */
    public function getAuthUrl(string $redirectUri, array $state = []): ?string
    {
        return null; // By default, methodologies do not require URL Redirection
    }

    /**
     * Process registration request
     * 
     * @param array $payload The raw POST data or requested payload
     * @return User
     * @throws \Exception
     */
    abstract public function register(array $payload): User;

    /**
     * Process login request
     * 
     * @param array $payload The raw POST data or requested payload
     * @return User
     * @throws \Exception
     */
    abstract public function login(array $payload): User;
}
