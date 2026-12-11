<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demo_books', static function (Blueprint $table): void {
            $table->id();
            $table->string('library', 64)->index();
            $table->string('title', 100);
            $table->string('publication', 16);
            $table->unsignedInteger('shelf_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_books');
    }
};
