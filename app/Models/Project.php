<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ["slug", "title", "year", "synopsis", "description", "features", "cover", "images", "url_to_code", "url_to_project"];
    use HasFactory;

    public function roles(){
        return $this->belongsToMany(Role::class, "project_role");
    }

    public function technologies(){
        return $this->belongsToMany(Technology::class, "project_technology");
    }
}


