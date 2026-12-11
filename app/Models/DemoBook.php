<?php

declare(strict_types=1);

namespace App\Models;

use App\Demo\Library;
use App\Enums\Publication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $library
 * @property string $title
 * @property Publication $publication
 * @property int $shelf_id
 */
final class DemoBook extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'publication', 'shelf_id'];

    protected $hidden = ['library'];

    protected $casts = ['publication' => Publication::class];

    protected static function booted(): void
    {
        self::addGlobalScope('library', static function (Builder $query): void {
            $query->where('library', Library::key());
        });
        self::creating(static function (self $book): void {
            $book->library = Library::key();
        });
    }
}
