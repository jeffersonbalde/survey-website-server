<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    protected $table = 'tbl_Ideas';

    protected $fillable = [
        'name', 'idea'
    ];
}
