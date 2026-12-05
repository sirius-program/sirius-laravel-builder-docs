<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;

final class BrowserListing extends Model
{
    protected $connection = 'generated_read_browser';

    public $timestamps = false;

    protected $fillable = ['title'];
}
