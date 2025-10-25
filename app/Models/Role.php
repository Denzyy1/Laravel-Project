<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // keep fillable if you like — Spatie handles guard_name etc.
    protected $fillable = ['name', 'guard_name'];
}