<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        $isMysql = stripos($driver, 'mysql') !== false;
        $isSqlite = stripos($driver, 'sqlite') !== false;

        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) use ($isMysql, $isSqlite) {
                $table->engine = 'InnoDB';

                $table->id();
                $table->string('title');

                // long path/URL safety
                $table->string('img', 2048)->nullable();

                $table->text('blurb')->nullable();
                $table->string('owner')->nullable();
                $table->string('address')->nullable();

                // price as DECIMAL; nullable
                $table->decimal('price', 15, 2)->nullable();

                if ($isMysql) {
                    $table->enum('status', ['ongoing', 'finished'])
                          ->default('ongoing')
                          ->index()
                          ->comment('allowed: ongoing|finished');
                } else {
                    // sqlite / others: use string with default + optional check constraint later
                    $table->string('status', 20)
                          ->default('ongoing')
                          ->index()
                          ->comment('allowed: ongoing|finished');
                }

                $table->json('images')->nullable()->comment('gallery images (array of paths/URLs)');

                $table->timestamps();
                $table->softDeletes();

                $table->index(['status', 'updated_at']);

                // MySQL fulltext (safe if engine supports it)
                if ($isMysql) {
                    try {
                        $table->fullText(['title', 'owner', 'address', 'blurb'], 'projects_fulltext');
                    } catch (\Throwable $e) {
                        // ignore if not supported
                    }
                }
            });

            // For SQLite only: add a CHECK constraint to emulate enum (optional)
            if ($isSqlite) {
                try {
                    DB::statement("CREATE TEMP TABLE _projects_check AS SELECT * FROM projects LIMIT 0");
                    // If you want strict check, you’d rebuild the table; skipping to keep simple.
                } catch (\Throwable $e) {}
            }

            return;
        }

        // ---- Table exists: ALTER in place (all wrapped in try/catch so it never hard-fails) ----
        Schema::table('projects', function (Blueprint $table) use ($isMysql) {

            if (Schema::hasColumn('projects', 'img')) {
                try {
                    $table->string('img', 2048)->nullable()->change();
                } catch (\Throwable $e) {}
            } else {
                $table->string('img', 2048)->nullable();
            }

            if (!Schema::hasColumn('projects', 'blurb')) {
                $table->text('blurb')->nullable();
            }

            if (!Schema::hasColumn('projects', 'owner')) {
                $table->string('owner')->nullable();
            }

            if (!Schema::hasColumn('projects', 'address')) {
                $table->string('address')->nullable();
            }

            if (Schema::hasColumn('projects', 'price')) {
                // attempt to change to DECIMAL(15,2)
                try {
                    $table->decimal('price', 15, 2)->nullable()->change();
                } catch (\Throwable $e) {
                    // fallback: leave existing type if DBAL not present
                }
            } else {
                $table->decimal('price', 15, 2)->nullable();
            }

            if (!Schema::hasColumn('projects', 'status')) {
                if ($isMysql) {
                    $table->enum('status', ['ongoing', 'finished'])
                          ->default('ongoing')
                          ->index()
                          ->comment('allowed: ongoing|finished');
                } else {
                    $table->string('status', 20)
                          ->default('ongoing')
                          ->index()
                          ->comment('allowed: ongoing|finished');
                }
            }

            if (!Schema::hasColumn('projects', 'images')) {
                $table->json('images')->nullable()->comment('gallery images (array of paths/URLs)');
            }

            if (!Schema::hasColumn('projects', 'deleted_at')) {
                $table->softDeletes();
            }

            // Ensure indexes (ignore duplicate errors)
            try { $table->index('status'); } catch (\Throwable $e) {}
            try { $table->index(['status', 'updated_at']); } catch (\Throwable $e) {}

            if ($isMysql) {
                try { $table->fullText(['title', 'owner', 'address', 'blurb'], 'projects_fulltext'); } catch (\Throwable $e) {}
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
