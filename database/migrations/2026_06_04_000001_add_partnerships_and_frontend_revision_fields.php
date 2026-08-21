<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events') && ! Schema::hasColumn('events', 'event_url')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('event_url')->nullable()->after('event_date');
            });
        }

        if (Schema::hasTable('careers')) {
            Schema::table('careers', function (Blueprint $table) {
                if (! Schema::hasColumn('careers', 'department')) {
                    $table->string('department')->nullable()->after('title');
                }
                if (! Schema::hasColumn('careers', 'work_type')) {
                    $table->string('work_type')->nullable()->after('employment_type');
                }
            });
        }

        if (! Schema::hasTable('partnerships')) {
            Schema::create('partnerships', function (Blueprint $table) {
                $table->id();
                $table->string('partner_name');
                $table->string('slug')->unique();
                $table->string('logo')->nullable();
                $table->string('campaign_image')->nullable();
                $table->text('description')->nullable();
                $table->enum('partner_type', ['Brand', 'Community', 'Creator', 'Event', 'UMKM'])->default('Brand')->index();
                $table->boolean('is_featured')->default(false)->index();
                $table->enum('status', ['active', 'inactive'])->default('active')->index();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('partnership_inquiries')) {
            Schema::create('partnership_inquiries', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->string('organization_name');
                $table->string('email');
                $table->string('whatsapp', 40);
                $table->string('partnership_type');
                $table->string('proposal_title');
                $table->text('description');
                $table->string('link')->nullable();
                $table->string('proposal_file')->nullable();
                $table->enum('status', ['pending', 'reviewed', 'accepted', 'rejected'])->default('pending')->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partnership_inquiries');
        Schema::dropIfExists('partnerships');
    }
};
