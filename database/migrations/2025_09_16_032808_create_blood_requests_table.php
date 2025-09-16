<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('patient_name');
            $table->string('receiver_name');
            $table->string('receiver_contact');
            $table->string('medical_report_path')->nullable();
            $table->string('blood_group');
            $table->integer('units');
            $table->date('date')->nullable();
            $table->boolean('emergency')->default(false);
            $table->text('notes')->nullable();
            $table->boolean('confirm')->default(false);
            $table->enum('status',['pending','approved','completed','rejected'])->default('pending');
            $table->foreignId('organization_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('blood_requests'); }
};