<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'admin_id',
        'name',
        'role',
        'email',
        'phone',
        'responsibilities',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
