<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    use HasFactory;

    protected $table = 'social_medias';

    protected $fillable = [
        'profile_id',
        'name',
        'description',
        'link',
        'image',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
