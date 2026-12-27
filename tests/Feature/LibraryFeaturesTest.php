<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookLoan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_overdue_notices(): void
    {
        $user = User::factory()->create();
        Book::factory()->create([
            'title' => 'The Late Return',
            'borrower' => 'Jordan Lee',
            'due_date' => today()->subDays(3),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Overdue notices')
            ->assertSee('The Late Return')
            ->assertSee('Jordan Lee')
            ->assertSee('3 days late');
    }

    public function test_checkout_and_return_are_recorded_in_borrowing_history(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['title' => 'A Borrowed Book']);
        $dueDate = today()->addDays(7)->toDateString();

        $this->actingAs($user)
            ->post(route('books.borrow', $book), [
                'borrower' => 'Sam Reader',
                'due_date' => $dueDate,
            ])
            ->assertRedirect();

        $loan = BookLoan::query()->sole();
        $this->assertSame('A Borrowed Book', $loan->book_title);
        $this->assertSame('Sam Reader', $loan->borrower);
        $this->assertNull($loan->returned_at);

        $this->post(route('books.return', $book))
            ->assertRedirect();

        $this->assertNotNull($loan->fresh()->returned_at);
        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSee('A Borrowed Book')
            ->assertSee('Sam Reader')
            ->assertSee('Returned');
    }

    public function test_a_user_can_update_their_book_review_without_creating_duplicates(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['title' => 'Reviewed Book']);

        $this->actingAs($user)
            ->post(route('books.reviews.store', $book), [
                'rating' => 3,
                'review' => 'An enjoyable read.',
            ])
            ->assertRedirect();

        $this->post(route('books.reviews.store', $book), [
            'rating' => 5,
            'review' => 'I changed my mind. Highly recommended.',
        ])->assertRedirect();

        $this->assertDatabaseCount('book_reviews', 1);
        $this->assertDatabaseHas('book_reviews', [
            'book_id' => $book->id,
            'user_id' => $user->id,
            'rating' => 5,
            'review' => 'I changed my mind. Highly recommended.',
        ]);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('Reader ratings')
            ->assertSee('I changed my mind. Highly recommended.');
    }
}
