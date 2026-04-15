<?php
namespace app\model;

use support\Model;

class UserOauthAccount extends Model
{
    protected $table = 'user_oauth_accounts';

    protected $fillable = [
        'user_id',
        'login_method_code',
        'platform_account_id',
        'access_token',
        'raw_data',
    ];

    protected $casts = [
        'raw_data' => 'json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
