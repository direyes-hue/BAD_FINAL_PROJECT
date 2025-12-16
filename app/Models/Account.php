<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'password_hash',
        'role',
        'created_date'
    ];

    protected $hidden = [
        'password_hash'
    ];

    protected $casts = [
        'created_date' => 'datetime',
    ];

    public function staff()
    {
        return $this->hasOne(Staff::class, 'account_id');
    }

    public function systemRoles()
    {
        return $this->belongsTo(SystemRole::class, 'role');
    }
}
