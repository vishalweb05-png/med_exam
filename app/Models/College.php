<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $table = 'colleges';
    protected $fillable = ['name'];

    public function contents()
    {
        return $this->hasMany(CollegeContent::class);
    }
}
