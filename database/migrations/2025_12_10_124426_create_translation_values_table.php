<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translation_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('translation_key_id');
            $table->string('locale', 10);
            $table->text('value');
            $table->timestamps();

            $table->unique(['translation_key_id', 'locale']);
            $table->index('locale');

            $table->foreign('translation_key_id')
                ->references('id')
                ->on('translation_keys')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translation_values');
    }
};
