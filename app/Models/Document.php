<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'documents';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'filename',
        'uploaded_at',
    ];

    /**
     * Cast uploaded_at to a datetime instance.
     *
     * @var array
     */
    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    /**
     * Enable timestamps (created_at, updated_at)
     *
     * @var bool
     */
    public $timestamps = true;
}
