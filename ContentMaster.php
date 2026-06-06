<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentMaster extends Model
{
    protected $table = 'content_master';

    protected $fillable = [
        'category_id',
        'heading',
        'description',
        'faq',
        'meta_title',
        'meta_description',
        'status'
    ];
}

