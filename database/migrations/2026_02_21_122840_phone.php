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
    Schema::create('phone', function (Blueprint $table) {
            $table->id();
            $table->string('mbp_model',length : 200);
            $table->string('mbp_cpu',length: 200);
            $table->integer('mbp_ram',);
            $table->string('mbp_os',length: 200);
            $table->bigInteger('mbp_brd_id',);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
