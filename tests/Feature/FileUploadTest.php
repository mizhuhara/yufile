<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
        // Ensure subscription exists
        $this->user->getOrCreateSubscription();
    }

    public function test_authenticated_user_can_upload_file(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');

        $response = $this->post('/files/upload', [
            'file'      => $file,
            'tool_name' => 'merge-pdf',
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseHas('user_files', ['user_id' => $this->user->id]);
    }

    public function test_upload_fails_without_file(): void
    {
        // Expect validation exception to be thrown
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $this->withoutExceptionHandling()
             ->withHeaders(['Accept' => 'application/json'])
             ->post('/files/upload', [
                 'tool_name' => 'merge-pdf',
             ]);
    }

    public function test_upload_fails_without_tool_name(): void
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $file = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');

        $this->withoutExceptionHandling()
             ->withHeaders(['Accept' => 'application/json'])
             ->post('/files/upload', [
                 'file' => $file,
             ]);
    }

    public function test_guest_cannot_upload_file(): void
    {
        $this->post('/logout');

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $this->post('/files/upload', [
            'file'      => $file,
            'tool_name' => 'merge-pdf',
        ])->assertRedirect('/login');
    }

    public function test_user_can_toggle_favorite_on_file(): void
    {
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        $this->post('/files/upload', ['file' => $file, 'tool_name' => 'merge-pdf']);

        $userFile = $this->user->files()->first();

        $response = $this->patch("/files/{$userFile->id}/favorite");
        $response->assertStatus(200)->assertJson(['success' => true, 'is_favorite' => true]);
    }

    public function test_user_can_delete_own_file(): void
    {
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        $this->post('/files/upload', ['file' => $file, 'tool_name' => 'merge-pdf']);

        $userFile = $this->user->files()->first();

        $response = $this->delete("/files/{$userFile->id}");
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('user_files', ['id' => $userFile->id]);
    }
}
