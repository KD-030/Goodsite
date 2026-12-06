<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('websites', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('business_name'); $table->string('city')->nullable(); $table->string('slug')->unique(); $table->json('input_data'); $table->json('draft_data')->nullable(); $table->json('published_data')->nullable(); $table->json('open_questions')->nullable(); $table->json('source_records')->nullable(); $table->string('status')->default('draft'); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('websites'); } };
