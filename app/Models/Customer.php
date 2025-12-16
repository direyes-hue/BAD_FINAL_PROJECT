<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_info',
        'address',
        'status'
    ];

    public function leads()
    {
        return $this->hasMany(Lead::class, 'customer_id');
    }

    public function interactionLogs()
    {
        return $this->hasMany(InteractionLog::class, 'customer_id');
    }
}
