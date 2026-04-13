<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('brand_id')->nullable()->after('category_id')->constrained('brands')->nullOnDelete();
        });

        $products = DB::table('products')->select('id', 'brand')->get();

        foreach ($products as $product) {
            $brandName = trim((string) ($product->brand ?? ''));
            if ($brandName === '') {
                continue;
            }

            $slug = Str::slug($brandName);

            $brandId = DB::table('brands')->where('slug', $slug)->value('id');

            if (! $brandId) {
                $brandId = DB::table('brands')->insertGetId([
                    'name' => $brandName,
                    'slug' => $slug,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('products')
                ->where('id', $product->id)
                ->update(['brand_id' => $brandId]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('brand_id');
        });
    }
};
