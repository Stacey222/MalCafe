<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('role_id')->nullable()->after('id');
                $table->foreign('role_id', 'users_role_id_foreign')->references('id')->on('roles')->nullOnDelete();
            });
        }

        if (Schema::hasTable('menu_categories')) {
            Schema::table('menu_categories', function (Blueprint $table) {
                if (! Schema::hasColumn('menu_categories', 'name')) {
                    $table->string('name')->after('id');
                }
                if (! Schema::hasColumn('menu_categories', 'slug')) {
                    $table->string('slug')->unique()->after('name');
                }
            });
        }

        if (Schema::hasTable('menus')) {
            Schema::table('menus', function (Blueprint $table) {
                if (! Schema::hasColumn('menus', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->after('id');
                    $table->foreign('category_id', 'menus_category_id_foreign')->references('id')->on('menu_categories')->nullOnDelete();
                }
                if (! Schema::hasColumn('menus', 'name')) {
                    $table->string('name')->after('category_id');
                }
                if (! Schema::hasColumn('menus', 'description')) {
                    $table->text('description')->nullable()->after('name');
                }
                if (! Schema::hasColumn('menus', 'price')) {
                    $table->decimal('price', 12, 2)->default(0)->after('description');
                }
                if (! Schema::hasColumn('menus', 'image')) {
                    $table->string('image')->nullable()->after('price');
                }
                if (! Schema::hasColumn('menus', 'is_best_seller')) {
                    $table->boolean('is_best_seller')->default(false)->index()->after('image');
                }
                if (! Schema::hasColumn('menus', 'is_active')) {
                    $table->boolean('is_active')->default(true)->index()->after('is_best_seller');
                }
            });
        }

        if (Schema::hasTable('reservations')) {
            Schema::table('reservations', function (Blueprint $table) {
                if (! Schema::hasColumn('reservations', 'reservation_code')) {
                    $table->string('reservation_code')->nullable()->unique()->after('id');
                }
                if (! Schema::hasColumn('reservations', 'name')) {
                    $table->string('name')->after('reservation_code');
                }
                if (! Schema::hasColumn('reservations', 'phone')) {
                    $table->string('phone')->after('name');
                }
                if (! Schema::hasColumn('reservations', 'reservation_date')) {
                    $table->date('reservation_date')->index()->after('phone');
                }
                if (! Schema::hasColumn('reservations', 'reservation_time')) {
                    $table->time('reservation_time')->index()->after('reservation_date');
                }
                if (! Schema::hasColumn('reservations', 'guest_count')) {
                    $table->unsignedSmallInteger('guest_count')->default(1)->after('reservation_time');
                }
                if (! Schema::hasColumn('reservations', 'seating_area')) {
                    $table->enum('seating_area', ['indoor', 'outdoor'])->default('indoor')->index()->after('guest_count');
                }
                if (! Schema::hasColumn('reservations', 'notes')) {
                    $table->text('notes')->nullable()->after('seating_area');
                }
                if (! Schema::hasColumn('reservations', 'status')) {
                    $table->enum('status', ['pending', 'approved', 'cancelled', 'completed'])->default('pending')->index()->after('notes');
                }
            });
        }

        if (Schema::hasTable('promos')) {
            Schema::table('promos', function (Blueprint $table) {
                if (! Schema::hasColumn('promos', 'title')) {
                    $table->string('title')->after('id');
                }
                if (! Schema::hasColumn('promos', 'description')) {
                    $table->text('description')->nullable()->after('title');
                }
                if (! Schema::hasColumn('promos', 'image')) {
                    $table->string('image')->nullable()->after('description');
                }
                if (! Schema::hasColumn('promos', 'start_date')) {
                    $table->date('start_date')->nullable()->index()->after('image');
                }
                if (! Schema::hasColumn('promos', 'end_date')) {
                    $table->date('end_date')->nullable()->index()->after('start_date');
                }
                if (! Schema::hasColumn('promos', 'is_popup')) {
                    $table->boolean('is_popup')->default(false)->index()->after('end_date');
                }
                if (! Schema::hasColumn('promos', 'is_active')) {
                    $table->boolean('is_active')->default(true)->index()->after('is_popup');
                }
            });
        }

        if (Schema::hasTable('galleries')) {
            Schema::table('galleries', function (Blueprint $table) {
                if (! Schema::hasColumn('galleries', 'category')) {
                    $table->string('category')->nullable()->after('id');
                }
                if (! Schema::hasColumn('galleries', 'image')) {
                    $table->string('image')->after('category');
                }
                if (! Schema::hasColumn('galleries', 'caption')) {
                    $table->string('caption')->nullable()->after('image');
                }
            });
        }

        if (Schema::hasTable('testimonials')) {
            Schema::table('testimonials', function (Blueprint $table) {
                if (! Schema::hasColumn('testimonials', 'customer_name')) {
                    $table->string('customer_name')->after('id');
                }
                if (! Schema::hasColumn('testimonials', 'rating')) {
                    $table->unsignedTinyInteger('rating')->default(5)->after('customer_name');
                }
                if (! Schema::hasColumn('testimonials', 'review')) {
                    $table->text('review')->after('rating');
                }
                if (! Schema::hasColumn('testimonials', 'avatar')) {
                    $table->string('avatar')->nullable()->after('review');
                }
            });
        }

        if (Schema::hasTable('communities')) {
            Schema::table('communities', function (Blueprint $table) {
                if (! Schema::hasColumn('communities', 'community_name')) {
                    $table->string('community_name')->after('id');
                }
                if (! Schema::hasColumn('communities', 'leader_name')) {
                    $table->string('leader_name')->after('community_name');
                }
                if (! Schema::hasColumn('communities', 'total_members')) {
                    $table->unsignedInteger('total_members')->default(25)->after('leader_name');
                }
                if (! Schema::hasColumn('communities', 'description')) {
                    $table->text('description')->nullable()->after('total_members');
                }
                if (! Schema::hasColumn('communities', 'status')) {
                    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index()->after('description');
                }
            });
        }

        if (Schema::hasTable('careers')) {
            Schema::table('careers', function (Blueprint $table) {
                if (! Schema::hasColumn('careers', 'title')) {
                    $table->string('title')->after('id');
                }
                if (! Schema::hasColumn('careers', 'slug')) {
                    $table->string('slug')->unique()->after('title');
                }
                if (! Schema::hasColumn('careers', 'description')) {
                    $table->text('description')->nullable()->after('slug');
                }
                if (! Schema::hasColumn('careers', 'requirements')) {
                    $table->text('requirements')->nullable()->after('description');
                }
                if (! Schema::hasColumn('careers', 'location')) {
                    $table->string('location')->nullable()->after('requirements');
                }
                if (! Schema::hasColumn('careers', 'employment_type')) {
                    $table->string('employment_type')->nullable()->after('location');
                }
                if (! Schema::hasColumn('careers', 'is_active')) {
                    $table->boolean('is_active')->default(true)->index()->after('employment_type');
                }
            });
        }

        if (Schema::hasTable('website_settings')) {
            Schema::table('website_settings', function (Blueprint $table) {
                foreach (['logo', 'cafe_name', 'whatsapp', 'instagram', 'opening_hours'] as $column) {
                    if (! Schema::hasColumn('website_settings', $column)) {
                        $table->string($column)->nullable();
                    }
                }
                if (! Schema::hasColumn('website_settings', 'address')) {
                    $table->text('address')->nullable();
                }
                if (! Schema::hasColumn('website_settings', 'maps_embed')) {
                    $table->text('maps_embed')->nullable();
                }
            });
        }

        if (! Schema::hasTable('career_applications')) {
            Schema::create('career_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('career_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('email');
                $table->string('phone');
                $table->text('message')->nullable();
                $table->string('cv_path')->nullable();
                $table->string('status')->default('pending')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->date('event_date')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('vip_members')) {
            Schema::create('vip_members', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone')->nullable();
                $table->enum('tier', ['silver', 'gold', 'black'])->default('silver')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('news')) {
            Schema::create('news', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('content')->nullable();
                $table->boolean('is_published')->default(false)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('action');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('news');
        Schema::dropIfExists('vip_members');
        Schema::dropIfExists('events');
        Schema::dropIfExists('career_applications');
    }
};
