<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('communities') && ! Schema::hasColumn('communities', 'leader_whatsapp')) {
            Schema::table('communities', function (Blueprint $table) {
                $table->string('leader_whatsapp', 30)->nullable()->after('leader_name');
            });
        }

        if (Schema::hasTable('testimonials') && ! Schema::hasColumn('testimonials', 'is_anonymous')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->boolean('is_anonymous')->default(false)->after('customer_name');
            });
        }

        if (Schema::hasTable('career_applications')) {
            Schema::table('career_applications', function (Blueprint $table) {
                if (! Schema::hasColumn('career_applications', 'photo_path')) {
                    $table->string('photo_path')->nullable()->after('message');
                }
            });
        }

        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (! Schema::hasColumn('events', 'poster')) {
                    $table->string('poster')->nullable()->after('description');
                }
                if (! Schema::hasColumn('events', 'status')) {
                    $table->string('status')->default('coming_soon')->index()->after('poster');
                }
            });
        }

        if (Schema::hasTable('vip_members')) {
            Schema::table('vip_members', function (Blueprint $table) {
                if (! Schema::hasColumn('vip_members', 'whatsapp')) {
                    $table->string('whatsapp', 30)->nullable()->after('name');
                }
                if (! Schema::hasColumn('vip_members', 'points')) {
                    $table->unsignedInteger('points')->default(0)->after('whatsapp');
                }
            });

            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE vip_members MODIFY tier VARCHAR(30) NOT NULL DEFAULT 'Sobat Mal'");
            }
        }

        if (Schema::hasTable('news')) {
            Schema::table('news', function (Blueprint $table) {
                if (! Schema::hasColumn('news', 'featured_image')) {
                    $table->string('featured_image')->nullable()->after('slug');
                }
                if (! Schema::hasColumn('news', 'caption')) {
                    $table->string('caption')->nullable()->after('featured_image');
                }
                if (! Schema::hasColumn('news', 'description')) {
                    $table->longText('description')->nullable()->after('caption');
                }
            });
        }

        if (! Schema::hasTable('news_images')) {
            Schema::create('news_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('news_id')->constrained('news')->cascadeOnDelete();
                $table->string('image');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('news_images');
    }
};
