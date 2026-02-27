<?php

namespace App\Models;


use App\Models\DeploymentCheck;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name', 
        'owner_email', 
        'release_date'
    ];


    public function deployment_checks(): HasMany
    {
        return $this->hasMany(DeploymentCheck::class);
    }


}
