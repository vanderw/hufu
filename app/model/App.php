<?php
namespace app\model;

use support\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class App extends Model
{
    use SoftDeletes;
    
    protected $table = 'apps';

    protected $fillable = [
        'organization_id',
        'name',
        'app_secret',
        'description',
        'status',
    ];

    protected $hidden = [
        'app_secret',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public function loginMethods()
    {
        return $this->hasMany(AppLoginMethod::class, 'app_id', 'id');
    }
}
