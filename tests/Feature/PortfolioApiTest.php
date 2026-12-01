<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use App\Services\YouTubeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', env('ADMIN_EMAIL', 'admin@portfolio.local'))->firstOrFail();
    }

    public function test_youtube_url_extractor_supports_all_formats_and_rejects_iframe(): void
    {
        $this->assertSame('aqz-KE-bpKQ', YouTubeService::extractVideoId('https://www.youtube.com/watch?v=aqz-KE-bpKQ'));
        $this->assertSame('LXb3EKWsInQ', YouTubeService::extractVideoId('https://youtu.be/LXb3EKWsInQ'));
        $this->assertSame('dQw4w9WgXcQ', YouTubeService::extractVideoId('https://www.youtube.com/shorts/dQw4w9WgXcQ'));
        $this->assertSame('YE7VzlLtp-4', YouTubeService::extractVideoId('https://www.youtube.com/embed/YE7VzlLtp-4'));
        $this->assertNull(YouTubeService::extractVideoId('<iframe src="https://evil.com"></iframe>'));
        $this->assertNull(YouTubeService::extractVideoId('https://vimeo.com/123456'));
    }

    public function test_protected_admin_routes_require_authentication(): void
    {
        $this->getJson('/api/admin/dashboard')->assertStatus(401);
        $this->postJson('/api/admin/projects', [])->assertStatus(401);
        $this->getJson('/api/admin/messages')->assertStatus(401);
    }

    public function test_admin_can_login_fetch_me_and_logout(): void
    {
        $password = env('ADMIN_PASSWORD', 'ChangeMe123!');

        $this->postJson('/api/admin/login', [
            'email' => $this->admin->email,
            'password' => 'wrong-password',
        ])->assertStatus(422);

        $loginRes = $this->postJson('/api/admin/login', [
            'email' => $this->admin->email,
            'password' => $password,
        ])->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);

        $token = $loginRes->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/admin/me')
            ->assertOk()
            ->assertJsonPath('user.email', $this->admin->email);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/admin/logout')
            ->assertOk();
    }

    public function test_admin_project_crud_thumbnail_upload_and_public_filtering(): void
    {
        Storage::fake('public');
        $token = $this->admin->createToken('test')->plainTextToken;
        $category = Category::firstOrFail();

        // Create with image thumbnail
        $thumb = UploadedFile::fake()->image('thumb.jpg', 1280, 720);
        $createRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/admin/projects', [
                'title' => 'Projet Test Cinéma',
                'description' => 'Montage et étalonnage complet.',
                'category_id' => $category->id,
                'youtube_url' => 'https://youtu.be/LXb3EKWsInQ',
                'thumbnail' => $thumb,
                'published' => '1',
                'featured' => '1',
            ])->assertCreated();

        $projectId = $createRes->json('data.id');
        $project = Project::findOrFail($projectId);
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);

        // Update & unpublish
        $this->withHeader('Authorization', "Bearer {$token}")
            ->patchJson("/api/admin/projects/{$projectId}/toggle-publish")
            ->assertOk()
            ->assertJsonPath('data.published', false);

        // Public API must NOT return unpublished project
        $publicRes = $this->getJson("/api/public/projects?category={$category->slug}")
            ->assertOk();
        $ids = collect($publicRes->json('data'))->pluck('id')->all();
        $this->assertNotContains($projectId, $ids);

        // Delete
        $oldThumb = $project->thumbnail;
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/admin/projects/{$projectId}")
            ->assertOk();
        Storage::disk('public')->assertMissing($oldThumb);
    }

    public function test_category_with_projects_cannot_be_deleted_without_reassignment(): void
    {
        $token = $this->admin->createToken('test')->plainTextToken;
        $category = Category::has('projects')->firstOrFail();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/admin/categories/{$category->id}")
            ->assertStatus(422);

        $newCatRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/admin/categories', ['name' => 'Nouvelle Catégorie Test'])
            ->assertCreated();

        $newCatId = $newCatRes->json('data.id');
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/admin/categories/{$newCatId}")
            ->assertOk();
    }

    public function test_public_contact_form_persists_message_and_admin_can_manage_it(): void
    {
        $this->postJson('/api/public/contact', [
            'full_name' => 'Marie Curie',
            'email' => 'marie@exemple.fr',
            'subject' => 'Demande de montage clip',
            'service_type' => 'Clip musical',
            'message' => 'Bonjour, nous souhaitons collaborer sur un clip musical.',
        ])->assertCreated();

        $message = ContactMessage::where('email', 'marie@exemple.fr')->firstOrFail();
        $this->assertFalse($message->is_read);

        $token = $this->admin->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonPath('stats.unread_messages', 1);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->patchJson("/api/admin/messages/{$message->id}/read")
            ->assertOk()
            ->assertJsonPath('data.is_read', true);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/admin/messages/{$message->id}")
            ->assertOk();
    }

    public function test_admin_can_manage_testimonials_and_profile(): void
    {
        $token = $this->admin->createToken('test')->plainTextToken;

        $testiRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/admin/testimonials', [
                'client_name' => 'Studio Lumière',
                'service_type' => 'Publicité',
                'comment' => 'Travail exceptionnel et respect des délais.',
                'published' => true,
            ])->assertCreated();

        $testiId = $testiRes->json('data.id');

        $this->getJson('/api/public/portfolio')
            ->assertOk()
            ->assertJsonFragment(['client_name' => 'Studio Lumière']);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/admin/testimonials/{$testiId}")
            ->assertOk();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/admin/profile', [
                'editor_name' => 'Alex Mercer Studio',
                'showreel_youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            ])->assertOk()
            ->assertJsonPath('data.editor_name', 'Alex Mercer Studio');
    }
}
