<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'code',
        'sort_order',
        'status',
        'created_at',
        'updated_at',
    ];
}
