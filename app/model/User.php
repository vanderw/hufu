<?php
namespace app\model;

use support\Model;

class User extends Model
{
    protected $table = 'users';

    protected $fillable = [
        'organization_id',
        'app_id',
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'nickname',
        'register_method_code',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public function app()
    {
        return $this->belongsTo(App::class, 'app_id', 'id');
    }

    public function oauthAccounts()
    {
        return $this->hasMany(UserOauthAccount::class, 'user_id', 'id');
    }
}
