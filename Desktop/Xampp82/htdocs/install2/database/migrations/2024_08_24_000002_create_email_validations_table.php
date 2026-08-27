<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmailValidationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_validations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email');
            $table->boolean('is_valid')->default(false);
            $table->string('validation_type')->default('syntax'); // syntax, domain, smtp
            $table->string('status')->default('pending'); // pending, validated, failed
            $table->text('reason')->nullable();
            $table->integer('batch_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->timestamps();
            
            // Foreign keys will be added manually if needed
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('email_validations');
    }
}
