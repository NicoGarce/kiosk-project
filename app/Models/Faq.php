<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    /**
     * The table associated with the model.
     * (Laravel would infer 'faqs' automatically but declared for clarity.)
     *
     * @var string
     */
    protected $table = 'faqs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'question',
        'answer',
        'keywords',
    ];

    /**
     * Enable timestamps (created_at, updated_at)
     *
     * @var bool
     */
    public $timestamps = true;
}
