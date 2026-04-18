<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department',
        'position',
        'photo',
        'period_id',
        'order',
        'instagram_link',
        'linkedin_link'
    ];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}