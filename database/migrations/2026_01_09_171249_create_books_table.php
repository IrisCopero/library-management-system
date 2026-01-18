<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // AUTO-INCREMENT ID
            $table->string('book_code')->unique(); // Your custom bookId
            $table->string('isbn', 20)->unique();
            $table->string('title');
            $table->string('author');
            $table->string('publisher');
            $table->integer('publication_year');
            $table->enum('status', ['AVAILABLE', 'BORROWED', 'RESERVED', 'UNAVAILABLE'])->default('AVAILABLE');
            $table->date('added_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('books');
    }
};