<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SystemRole extends Model
{
    use HasFactory;

    protected $table = 'system_roles';

    protected $fillable = [
        'role_name',
        'description'
    ];

    public function accounts()
    {
        return $this->hasMany(Account::class, 'role');
    }
}
