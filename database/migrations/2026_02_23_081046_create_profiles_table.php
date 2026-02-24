<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('full_name');
        $table->string('email');
        $table->string('phone_number');
        $table->text('address');
        $table->date('birth_date');
        $table->string('birth_place');
        $table->string('profile_picture')->nullable();
        $table->timestamps();
    });
}
};
