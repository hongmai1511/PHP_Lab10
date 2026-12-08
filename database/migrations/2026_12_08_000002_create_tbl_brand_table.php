<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_brand', function (Blueprint $table): void {
            $table->increments('brand_id');
            $table->string('brand_name');
            $table->string('brand_slug')->unique();
            $table->text('brand_desc')->nullable();
            $table->boolean('brand_status')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_brand');
    }
};
