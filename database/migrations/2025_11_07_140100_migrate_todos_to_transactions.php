<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only run the data copy when both tables exist
        if (Schema::hasTable('todos') && Schema::hasTable('transactions')) {
            $todos = DB::table('todos')->get();
            foreach ($todos as $t) {
                DB::table('transactions')->insert([
                    'user_id' => property_exists($t, 'user_id') ? $t->user_id : null,
                    'title' => property_exists($t, 'title') ? $t->title : '',
                    'notes' => property_exists($t, 'description') ? $t->description : null,
                    'amount' => 0,
                    'currency' => 'IDR',
                    'date' => property_exists($t, 'created_at') && $t->created_at ? substr($t->created_at, 0, 10) : null,
                    'category' => null,
                    'receipt' => property_exists($t, 'cover') ? $t->cover : null,
                    'is_settled' => property_exists($t, 'is_finished') && $t->is_finished ? 1 : 0,
                    'created_at' => property_exists($t, 'created_at') ? $t->created_at : now(),
                    'updated_at' => property_exists($t, 'updated_at') ? $t->updated_at : now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No destructive down step implemented to avoid accidental data loss.
        // If you need to rollback this data migration, do it manually or implement a safe reversal strategy.
    }
};
