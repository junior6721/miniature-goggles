<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fiscal_certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_id')->constrained('factures')->cascadeOnDelete();
            $table->string('nim')->nullable();
            $table->string('numero_officiel')->nullable();
            $table->json('counters')->nullable();
            $table->text('qr_code_data')->nullable();
            $table->text('signature')->nullable();
            $table->json('raw_response')->nullable();
            $table->enum('statut', ['en_attente', 'succes', 'echec'])->default('en_attente');
            $table->text('erreur')->nullable();
            $table->integer('tentatives')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiscal_certifications');
    }
};
