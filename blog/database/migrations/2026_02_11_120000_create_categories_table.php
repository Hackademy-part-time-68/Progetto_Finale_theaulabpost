<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
 
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        $defaults = [
            'Articolo',
            'Elettronica',
            'Auto',
            'Musica',
            'Abbigliamento',
            'Collezionismo',
            'News',
            'Servizi',
            'Console e videogiochi',
            'Telefonia',
            'Altro',
        ];

        foreach ($defaults as $name) {
            DB::table('categories')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $existing = DB::table('articles')
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->toArray();

        foreach ($existing as $name) {
            $slug = Str::slug($name);
            DB::table('categories')->updateOrInsert(
                ['name' => $name],
                ['slug' => $slug, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};