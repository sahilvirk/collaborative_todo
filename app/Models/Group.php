<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $table = 'groups';

    protected $fillable = [
        'name',
        'owner_id',
        'invite_code',
    ];

    /**
     * Owner of the group
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Group members
     */
    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    /**
     * Todos in this group
     */
    public function todos()
    {
        return $this->hasMany(Todo::class);
    }
}