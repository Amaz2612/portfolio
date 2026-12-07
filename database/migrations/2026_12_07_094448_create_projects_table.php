<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 300);        // korte omschrijving op de projectkaart
            $table->text('problem');               // detailpagina: wat was het probleem?
            $table->text('solution');              // detailpagina: wat heb ik gebouwd?
            $table->text('learnings');             // detailpagina: wat heb ik geleerd?
            $table->json('tech');                  // lijst met technieken, bijv. ["PHP", "SQL"]
            $table->string('role', 10);            // 'solo' of 'team' (zie App\Enums\ProjectRole)
            $table->string('role_note')->nullable(); // bijv. "Samen met een medestudent"
            $table->string('github_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
