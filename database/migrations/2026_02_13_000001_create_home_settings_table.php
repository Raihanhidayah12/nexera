<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('home_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('show_navbar')->default(true);
            $table->boolean('show_hero')->default(true);
            $table->boolean('show_features')->default(true);
            $table->boolean('show_services')->default(true);
            $table->boolean('show_projects')->default(true);
            $table->boolean('show_testimonials')->default(true);
            $table->boolean('show_contact')->default(true);
            $table->boolean('show_footer')->default(true);
            $table->boolean('show_whatsapp')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_settings');
    }
};

