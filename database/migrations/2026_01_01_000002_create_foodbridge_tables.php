<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        Schema::create('organizations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('ruc', 11)->nullable();
            $t->string('address');
            $t->string('district')->nullable();
            $t->boolean('verified')->default(false); // lo valida el administrador
            $t->timestamps();
        });

        Schema::create('pickup_points', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('address');
            $t->string('reference')->nullable();
            $t->timestamps();
        });

        Schema::create('donations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('volunteer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->foreignId('pickup_point_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->decimal('quantity', 8, 2);
            $t->string('unit', 20);
            $t->date('expires_at');
            $t->string('pickup_address');
            // recojo_tienda | punto_cercano | domicilio (según encuesta, pregunta 3)
            $t->string('delivery_method', 20)->default('recojo_tienda');
            // published | reserved | on_the_way | delivered | expired
            $t->string('status', 20)->default('published');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
        Schema::dropIfExists('pickup_points');
        Schema::dropIfExists('organizations');
        Schema::dropIfExists('categories');
    }
};
