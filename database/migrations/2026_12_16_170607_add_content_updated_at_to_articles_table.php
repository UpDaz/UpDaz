<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Starts from updated_at, the date already sent to search engines as
     * dateModified, for articles edited after their publication.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->timestamp('content_updated_at')->nullable()->after('published_at');
        });

        DB::table('articles')
            ->whereNotNull('published_at')
            ->whereColumn('updated_at', '>', 'published_at')
            ->update(['content_updated_at' => DB::raw('updated_at')]);
    }
};
