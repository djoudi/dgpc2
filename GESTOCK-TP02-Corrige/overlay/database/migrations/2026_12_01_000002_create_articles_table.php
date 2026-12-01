<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void { Schema::create('articles',function(Blueprint $t){$t->id();$t->foreignId('category_id')->constrained()->restrictOnDelete();$t->string('reference',30)->unique();$t->string('designation',200);$t->text('description')->nullable();$t->string('unit',20);$t->decimal('unit_price',12,2);$t->integer('alert_threshold');$t->string('location',100)->nullable();$t->boolean('is_active')->default(true);$t->timestamps();$t->index('category_id');}); DB::statement('ALTER TABLE articles ADD CONSTRAINT articles_nonnegative CHECK (unit_price >= 0 AND alert_threshold >= 0)'); }
 public function down(): void { Schema::dropIfExists('articles'); }
};