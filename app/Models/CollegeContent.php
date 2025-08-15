<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CollegeContent extends Model
{
    use SoftDeletes;

    protected $fillable = ['college_id','title','pdf_url','order_index'];

    public function college()
    {
        return $this->belongsTo(College::class);
    }

}
