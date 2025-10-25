<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egg_productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('line_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->integer('eggs_collected')->default(0);
            $table->integer('dead_chickens')->default(0);
            $table->text('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
            $table->unique(['line_id','date']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('egg_productions');
    }
};
