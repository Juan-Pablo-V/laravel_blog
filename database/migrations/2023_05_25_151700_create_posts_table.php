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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string("name",50);
            $table->string("slug",50);
            $table->text("extract",50)->nullable();
            $table->longText("body")->nullable();
            $table->enum("estatus",[1,2])->default(1);
            $table->unsignedBigInteger("user_id");
            $table->unsignedBigInteger("category_id");
            $table->timestamps();


            $table->foreign("user_id")->references("id")->on("users")->onDelete("CASCADE");
            $table->foreign("category_id")->references("id")->on("categories");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
