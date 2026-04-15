<?php
namespace app\model;

use support\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;
    
    protected $table = 'organizations';

    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    public function apps()
    {
        return $this->hasMany(App::class, 'organization_id', 'id');
    }
}
