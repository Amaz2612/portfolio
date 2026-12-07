<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Projectstatus: een project is afgerond of nog in ontwikkeling.
 * Voor projecten in ontwikkeling houd ik de voortgang en een roadmap bij.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->enum('status', ['afgerond', 'in_ontwikkeling'])->default('afgerond')->after('badge');
            $table->unsignedTinyInteger('progress')->nullable()->after('status'); // 0–100, leeg = uit roadmap berekenen
            $table->json('roadmap')->nullable()->after('progress');               // [{"taak": "...", "klaar": true}, ...]
            $table->string('verwachte_oplevering')->nullable()->after('roadmap');  // bijv. "Februari 2027"

            // Bij een project in ontwikkeling is er (nog) geen "probleem"-tekst nodig.
            $table->text('problem')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['status', 'progress', 'roadmap', 'verwachte_oplevering']);
            $table->text('problem')->nullable(false)->change();
        });
    }
};
