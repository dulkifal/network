<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('clients');
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone');
            $table->tinyInteger('rating')->default(0);
            $table->text('address')->nullable();
            
            $table->foreignId('project_id')
                ->constrained('projects')
                ->onDelete('cascade');

            // Indexes for query optimization
            $table->index('project_id');
            $table->index('rating');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};