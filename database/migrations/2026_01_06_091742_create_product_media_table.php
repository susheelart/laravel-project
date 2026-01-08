<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('product_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->enum('type', ['profile', 'image', 'video']);
            $table->string('file');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_media');
    }
};
