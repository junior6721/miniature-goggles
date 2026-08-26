<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->decimal('total_ht', 12, 2)->default(0)->after('montant_total');
            $table->decimal('total_ttc', 12, 2)->default(0)->after('total_ht');
            $table->json('tax_details')->nullable()->after('total_ttc');
            $table->enum('statut_fiscal', ['brouillon', 'en_attente', 'certifiee', 'rejetee', 'annulee'])->default('brouillon')->after('tax_details');
            $table->string('client_ifu')->nullable()->after('statut_fiscal');
        });
    }

    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropColumn(['total_ht', 'total_ttc', 'tax_details', 'statut_fiscal', 'client_ifu']);
        });
    }
};
