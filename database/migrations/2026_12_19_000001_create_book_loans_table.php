<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->nullable()->constrained()->nullOnDelete();
            $table->string('book_title');
            $table->string('borrower');
            $table->date('due_date')->nullable();
            $table->timestamp('borrowed_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
            $table->index(['returned_at', 'due_date']);
        });

        DB::table('books')
            ->whereNotNull('borrower')
            ->orderBy('id')
            ->chunk(500, function ($books): void {
                $now = now();
                $loans = $books->map(fn ($book) => [
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'borrower' => $book->borrower,
                    'due_date' => $book->due_date,
                    'borrowed_at' => null,
                    'returned_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                DB::table('book_loans')->insert($loans);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_loans');
    }
};
