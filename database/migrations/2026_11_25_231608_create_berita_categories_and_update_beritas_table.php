<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('berita_categories')) {
            Schema::create('berita_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->unique();
                $table->string('slug', 140)->unique();
                $table->text('description')->nullable();
                $table->string('badge_color', 30)->default('blue');
                $table->timestamps();
            });
        }

        Schema::table('beritas', function (Blueprint $table) {
            if (! Schema::hasColumn('beritas', 'slug')) {
                $table->string('slug', 255)->nullable()->after('nama_kegiatan');
            }
            if (! Schema::hasColumn('beritas', 'berita_category_id')) {
                $table->foreignId('berita_category_id')
                    ->nullable()
                    ->after('slug')
                    ->constrained('berita_categories')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('beritas', 'excerpt')) {
                $table->text('excerpt')->nullable()->after('tanggal_kegiatan');
            }
            if (! Schema::hasColumn('beritas', 'status')) {
                $table->string('status', 20)->default('published')->after('narasi')->index();
            }
            if (! Schema::hasColumn('beritas', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('status')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });

        Schema::table('beritas', function (Blueprint $table) {
            $table->longText('narasi')->change();
        });

        // Backfill unique slugs for existing rows before applying the unique index.
        $existingBeritas = DB::table('beritas')->select('id', 'nama_kegiatan', 'slug')->orderBy('id')->get();
        $usedSlugs = [];

        foreach ($existingBeritas as $row) {
            if (! empty($row->slug) && ! in_array($row->slug, $usedSlugs, true)) {
                $usedSlugs[] = $row->slug;

                continue;
            }

            $base = Str::slug((string) $row->nama_kegiatan) ?: 'berita-'.$row->id;
            $candidate = $base;
            $suffix = 2;

            while (in_array($candidate, $usedSlugs, true)) {
                $candidate = $base.'-'.$suffix;
                $suffix++;
            }

            $usedSlugs[] = $candidate;

            DB::table('beritas')
                ->where('id', $row->id)
                ->update(['slug' => $candidate]);
        }

        Schema::table('beritas', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            if (Schema::hasColumn('beritas', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('beritas', 'berita_category_id')) {
                $table->dropConstrainedForeignId('berita_category_id');
            }
            if (Schema::hasColumn('beritas', 'status')) {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('beritas', 'excerpt')) {
                $table->dropColumn('excerpt');
            }
            if (Schema::hasColumn('beritas', 'slug')) {
                $table->dropColumn('slug');
            }

            $table->text('narasi')->change();
        });

        Schema::dropIfExists('berita_categories');
    }
};
