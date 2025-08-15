<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use SoftDeletes;

    protected $fillable = ['sub_chapter_id', 'content_type','title','text_content','pdf_url','order_index'];

    public function subChapter()
    {
        return $this->belongsTo(SubChapter::class);
    }

}
