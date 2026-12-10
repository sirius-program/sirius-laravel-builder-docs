<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class BrowserListing extends Model
{
    use SoftDeletes;

    protected $connection = 'generated_read_browser';

    public $timestamps = false;

    protected $fillable = ['title'];
}
