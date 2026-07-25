<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Borrowing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_view_confirm_borrowing_screen_and_store_borrowing(): void
    {
        $category = Category::create(['name' => 'Fiksi', 'slug' => 'fiksi']);
        $book = Book::create([
            'title' => 'Bumi Manusia',
            'author' => 'Pramoedya Ananta Toer',
            'isbn' => '9789799731234',
            'year_published' => 1980,
            'quantity_available' => 5,
            'category_id' => $category->id,
        ]);

        $member = User::factory()->create(['role' => 'member']);

        // 1. Confirm page
        $responseConfirm = $this->actingAs($member)->get(route('borrowings.create', $book->id));
        $responseConfirm->assertStatus(200);

        // 2. Store borrowing
        $responseStore = $this->actingAs($member)->post(route('borrowings.store'), [
            'book_id' => $book->id,
        ]);
        $responseStore->assertRedirect(route('borrowings.index'));

        // Assert database record created and book stock decremented
        $this->assertDatabaseHas('borrowings', [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'status' => 'borrowed',
        ]);

        $this->assertEquals(4, $book->fresh()->quantity_available);
    }
}
