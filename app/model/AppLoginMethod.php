<?php
namespace app\model;

use support\Model;

class AppLoginMethod extends Model
{
    protected $table = 'app_login_methods';

    protected $fillable = [
        'app_id',
        'login_method_code',
        'login_method_params',
        'is_enabled',
    ];

    protected $casts = [
        'login_method_params' => 'json',
        'is_enabled' => 'boolean',
    ];

    public function app()
    {
        return $this->belongsTo(App::class, 'app_id', 'id');
    }
}
