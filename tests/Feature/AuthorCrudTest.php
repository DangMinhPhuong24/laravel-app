<?php
namespace Tests\Feature;

use App\Models\Author;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_author(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
        ];

        $response = $this->postJson('/api/authors', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'John Doe']);

        $this->assertDatabaseHas('authors', ['name' => 'John Doe']);
    }

    public function test_create_author_requires_name_email_and_phone(): void
    {
        $response = $this->postJson('/api/authors', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email']);
    }

    public function test_can_list_authors(): void
    {
        Author::factory()->count(3)->create();

        $response = $this->getJson('/api/authors');

        $response->assertOk();

        $this->assertCount(3, $response->json());
    }

    public function test_can_show_a_single_author(): void
    {
        $author = Author::factory()->create();

        $response = $this->getJson("/api/authors/{$author->id}");

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $author->id,
                'name' => $author->name,
            ]);
    }

    public function test_can_update_a_author(): void
    {
        $author = Author::factory()->create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
        ]);

        $payload = [
            'name' => 'Jane Doe',
            'email' => 'jane.doe@example.com',
            'phone' => '0987654321',
        ];

        $response = $this->putJson("/api/authors/{$author->id}", $payload);

        $response->assertOk()
            ->assertJsonFragment(['name' => 'Jane Doe']);

        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => 'Jane Doe',
            'email' => 'jane.doe@example.com',
            'phone' => '0987654321',
        ]);
    }

    public function test_can_delete_a_author(): void
    {
        $author = Author::factory()->create();

        $response = $this->deleteJson("/api/authors/{$author->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }
}