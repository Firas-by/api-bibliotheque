<?php

use App\Models\Book;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function bookPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Clean Code',
        'slug' => 'clean-code',
        'summary' => 'Un guide pratique sur la qualite logicielle.',
        'published_year' => 2008,
        'is_available' => true,
    ], $overrides);
}

it('lists only available books with the resource shape', function () {
    Book::factory()->available()->count(2)->create();
    Book::factory()->create(['title' => 'Livre indisponible']);

    $this->getJson('/api/books')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => ['*' => ['id', 'title', 'slug', 'summary', 'published_year', 'is_available', 'owner', 'shelf', 'created_at']],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
});

it('filters books by shelf slug and rejects unknown shelf', function () {
    $shelf = Shelf::factory()->create();
    Book::factory()->available()->create(['shelf_id' => $shelf->id, 'title' => 'Dans le rayon']);
    Book::factory()->available()->create(['title' => 'Hors rayon']);

    $this->getJson('/api/books?shelf='.$shelf->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Dans le rayon');

    $this->getJson('/api/books?shelf=inexistant')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['shelf']);
});

it('lists shelves with their available book count and returns 404 for unknown shelf', function () {
    $shelf = Shelf::factory()->create();
    Book::factory()->available()->count(2)->create(['shelf_id' => $shelf->id]);
    Book::factory()->create(['shelf_id' => $shelf->id]);

    $this->getJson('/api/shelves')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.books_count', 2);

    $this->getJson('/api/shelves/999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('refuses to create a book without a token', function () {
    $this->postJson('/api/books', bookPayload())
        ->assertUnauthorized();

    $this->assertDatabaseCount('books', 0);
});

it('creates a book for the authenticated user', function () {
    $member = User::factory()->create();
    Sanctum::actingAs($member);

    $this->postJson('/api/books', bookPayload())
        ->assertCreated()
        ->assertJsonPath('data.slug', 'clean-code')
        ->assertJsonPath('data.owner', $member->name);

    $this->assertDatabaseHas('books', [
        'slug' => 'clean-code',
        'user_id' => $member->id,
    ]);
});

it('forbids updating another user book before validation', function () {
    $book = Book::factory()->create(['user_id' => User::factory()->create()->id]);
    Sanctum::actingAs(User::factory()->create());

    $this->putJson('/api/books/'.$book->id, ['title' => ''])
        ->assertForbidden();
});

it('allows the owner to delete their book', function () {
    $member = User::factory()->create();
    $book = Book::factory()->create(['user_id' => $member->id]);
    Sanctum::actingAs($member);

    $this->deleteJson('/api/books/'.$book->id)
        ->assertNoContent();

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

it('issues and revokes sanctum tokens', function () {
    $user = User::factory()->create();

    $token = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'token_type'])
        ->json('token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('email', $user->email);

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertNoContent();

    $this->assertDatabaseCount('personal_access_tokens', 0);
});
