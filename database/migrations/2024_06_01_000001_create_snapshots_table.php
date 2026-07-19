<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('resource_group');
            $table->string('subscription_id')->nullable();
            $table->string('region')->nullable();
            $table->string('azure_resource_id')->nullable()->unique();
            $table->string('disk_name')->nullable();
            $table->integer('disk_size_gb')->nullable();
            $table->string('owner_email');
            $table->string('owner_name')->nullable();
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->timestamp('azure_created_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('snapshots');
    }
};
