<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('form_configs', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->json('config');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('form_configs'); }
};