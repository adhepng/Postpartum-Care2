<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class EducationManagementTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $role, array $overrides = []): User
    {
        $suffix = Str::lower(Str::random(8));

        return User::create(array_merge([
            'name' => 'Pengguna ' . $suffix,
            'email' => "{$role}-{$suffix}@example.test",
            'password' => 'password123',
            'role' => $role,
        ], $overrides));
    }

    private function makeArticle(User $owner, array $overrides = []): Article
    {
        return Article::create(array_merge([
            'user_id' => $owner->id,
            'title' => 'Mengelola Kecemasan',
            'category' => 'Mental',
            'cat_label' => 'Kesehatan Mental',
            'author' => $owner->name,
            'read_time' => '4 mnt baca',
            'snippet' => 'Ringkasan artikel edukasi.',
            'content' => '<p>Isi artikel edukasi.</p>',
            'is_validated' => false,
        ], $overrides));
    }

    public function test_pro_articles_need_admin_verification_before_showing_to_mothers(): void
    {
        $pro = $this->makeUser('pro', ['specialization' => 'Psikolog Klinis Perinatal']);
        $mother = $this->makeUser('ibu');
        $admin = $this->makeUser('admin');

        $response = $this->actingAs($pro)->postJson('/api/pro/articles', [
            'title' => 'Istirahat Cukup untuk Pemulihan',
            'category' => 'Fisik',
            'author' => 'Psikolog Klinis Perinatal',
            'read_time' => '5 mnt baca',
            'snippet' => 'Pentingnya tidur cukup selama masa nifas.',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
        ]);

        $response->assertCreated()
            ->assertJsonPath('article.status', 'Draf')
            ->assertJsonPath('article.catLabel', 'Pemulihan Fisik');

        $article = Article::where('user_id', $pro->id)->firstOrFail();
        $this->assertFalse($article->is_validated);

        $this->actingAs($mother)->getJson('/api/articles')
            ->assertOk()
            ->assertJsonMissing(['id' => $article->id]);
        $this->actingAs($mother)->getJson("/api/articles/{$article->id}")
            ->assertNotFound();

        $this->actingAs($admin)->getJson('/api/admin/articles')
            ->assertOk()
            ->assertJsonFragment(['id' => $article->id, 'status' => 'Draf']);

        $this->actingAs($admin)->patchJson("/api/admin/articles/{$article->id}/validate")
            ->assertOk()
            ->assertJsonPath('article.status', 'Tervalidasi');

        $this->actingAs($mother)->getJson('/api/articles')
            ->assertOk()
            ->assertJsonFragment(['id' => $article->id]);
        $this->actingAs($mother)->getJson("/api/articles/{$article->id}")
            ->assertOk()
            ->assertJsonPath('id', $article->id);
    }

    public function test_pro_can_only_update_or_delete_own_articles_and_editing_resets_validation(): void
    {
        $pro = $this->makeUser('pro');
        $otherPro = $this->makeUser('pro');
        $article = $this->makeArticle($pro, ['is_validated' => true]);

        $this->actingAs($otherPro)->putJson("/api/pro/articles/{$article->id}", [
            'title' => 'Diubah orang lain',
            'category' => 'Mental',
            'snippet' => 'Tidak boleh.',
        ])->assertForbidden();

        $this->actingAs($otherPro)->deleteJson("/api/pro/articles/{$article->id}")
            ->assertForbidden();

        $this->actingAs($pro)->putJson("/api/pro/articles/{$article->id}", [
            'title' => 'Judul Diperbarui',
            'category' => 'Nutrisi',
            'author' => '',
            'read_time' => '',
            'snippet' => 'Ringkasan baru.',
            'content' => '',
        ])->assertOk()
            ->assertJsonPath('article.title', 'Judul Diperbarui')
            ->assertJsonPath('article.status', 'Draf')
            ->assertJsonPath('article.author', $pro->name);

        $this->assertFalse($article->fresh()->is_validated);

        $this->actingAs($pro)->deleteJson("/api/pro/articles/{$article->id}")
            ->assertOk();
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_cannot_add_edit_or_delete_articles(): void
    {
        $admin = $this->makeUser('admin');
        $pro = $this->makeUser('pro');
        $article = $this->makeArticle($pro);

        $this->actingAs($admin)->postJson('/api/admin/articles', [
            'title' => 'Artikel Admin',
            'category' => 'Mental',
            'author' => 'Admin',
            'snippet' => 'Tidak diizinkan.',
        ])->assertStatus(405);

        $this->actingAs($admin)->putJson("/api/admin/articles/{$article->id}", [
            'title' => 'Diubah Admin',
            'category' => 'Mental',
            'author' => 'Admin',
            'snippet' => 'Tidak diizinkan.',
        ])->assertNotFound();

        $this->actingAs($admin)->deleteJson("/api/admin/articles/{$article->id}")
            ->assertNotFound();
    }

    public function test_admin_can_list_and_edit_mother_accounts_only(): void
    {
        $admin = $this->makeUser('admin');
        $mother = $this->makeUser('ibu', [
            'phone' => '081200000000',
            'delivery_date' => '2026-11-20',
            'phase_day' => 12,
        ]);
        $pro = $this->makeUser('pro');

        $this->actingAs($admin)->getJson('/api/admin/mothers')
            ->assertOk()
            ->assertJsonFragment(['id' => $mother->id])
            ->assertJsonMissing(['id' => $pro->id])
            ->assertJsonMissing(['id' => $admin->id]);

        $this->actingAs($admin)->putJson("/api/admin/mothers/{$mother->id}", [
            'name' => 'Nama Ibu Diperbarui',
            'email' => $mother->email,
            'phone' => '081299999999',
            'birth_date' => '1998-05-10',
            'delivery_date' => '2026-11-25',
            'phase_day' => 20,
            'bio' => 'Bio diperbarui admin.',
            'role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('user.name', 'Nama Ibu Diperbarui')
            ->assertJsonPath('user.phaseDay', 20)
            ->assertJsonPath('user.deliveryDate', '2026-11-25');

        $mother->refresh();
        $this->assertSame('ibu', $mother->role);
        $this->assertSame('081299999999', $mother->phone);

        $this->actingAs($admin)->putJson("/api/admin/mothers/{$pro->id}", [
            'name' => 'Bukan Ibu',
            'email' => $pro->email,
        ])->assertForbidden();
    }
}
