<?php

namespace Tests\Feature;

use App\Models\Antenne;
use App\Models\Candidature;
use App\Models\Formation;
use App\Models\FormationSession;
use App\Models\Partenaire;
use App\Models\Programme;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CorrectifsTest extends TestCase
{
    use RefreshDatabase;

    public function test_french_translations_cover_every_framework_message(): void
    {
        $english = require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php');
        $french = require lang_path('fr/validation.php');

        $keys = fn (array $lines) => array_keys(Arr::dot(Arr::except($lines, ['custom', 'attributes', 'values'])));

        $this->assertSame([], array_diff($keys($english), $keys($french)));

        app()->setLocale('fr');
        $this->assertSame('Suivant &raquo;', __('pagination.next'));
    }

    public function test_cv_is_stored_privately_and_downloadable_by_admin_only(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();
        [$formation, $antenne] = $this->formation();

        $this->post('/inscription', [
            'formation_id' => $formation->id,
            'antenne_id' => $antenne->id,
            'first_name' => 'Awa',
            'last_name' => 'Traoré',
            'email' => 'awa@example.com',
            'phone' => '70000000',
            'profile_type' => 'professionnel',
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $candidature = Candidature::firstOrFail();
        Storage::disk('local')->assertExists($candidature->cv_path);
        Storage::disk('public')->assertMissing($candidature->cv_path);

        $url = route('admin.candidatures.cv', $candidature);
        $this->get($url)->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get($url)->assertOk()->assertDownload('CV-traore-awa.pdf');
    }

    public function test_migration_moves_existing_cvs_off_the_public_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('public')->put('cv/ancien.pdf', 'contenu');

        (require database_path('migrations/2026_12_07_100000_move_cvs_to_private_disk.php'))->up();

        Storage::disk('public')->assertMissing('cv/ancien.pdf');
        $this->assertSame('contenu', Storage::disk('local')->get('cv/ancien.pdf'));
    }

    public function test_session_countdown_shows_whole_days(): void
    {
        [$formation, $antenne] = $this->formation();
        FormationSession::create([
            'formation_id' => $formation->id,
            'antenne_id' => $antenne->id,
            'start_date' => today()->addDays(12),
            'modality' => 'presentiel_jour',
            'status' => 'ouverte',
        ]);

        $this->get(route('formations.show', $formation))->assertOk()->assertSee('Dans 12 jour(s)');
    }

    public function test_home_counts_only_published_formations(): void
    {
        [$formation] = $this->formation();
        Formation::create([
            'programme_id' => $formation->programme_id,
            'slug' => 'brouillon',
            'title_fr' => 'Brouillon',
            'title_en' => 'Draft',
            'published' => false,
        ]);

        $this->get('/')->assertOk()->assertSee('1 formations disponibles');
    }

    public function test_admin_can_create_a_promo_code_valid_until_today(): void
    {
        $partenaire = Partenaire::create(['name' => 'ONG Test', 'category' => 'ong']);
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.promo-codes.store'), [
            'partenaire_id' => $partenaire->id,
            'code' => 'rentree-2027',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'valid_until' => today()->toDateString(),
            'active' => 1,
        ])->assertSessionHasNoErrors();

        $code = PromoCode::firstOrFail();
        $this->assertSame('RENTREE-2027', $code->code);
        $this->assertTrue($code->isUsable());

        $this->actingAs($admin)->get(route('admin.promo-codes.index'))->assertOk()->assertSee('RENTREE-2027');
        $this->actingAs($admin)->get(route('admin.promo-codes.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.promo-codes.edit', $code))->assertOk();
    }

    private function formation(): array
    {
        $antenne = Antenne::create(['name' => 'EPA Test', 'slug' => 'test', 'address' => 'Rue 1', 'city' => 'Ouagadougou']);
        $programme = Programme::create(['slug' => 'info', 'name_fr' => 'Informatique', 'name_en' => 'IT']);
        $formation = Formation::create([
            'programme_id' => $programme->id,
            'slug' => 'data',
            'title_fr' => 'Data',
            'title_en' => 'Data',
            'published' => true,
        ]);

        return [$formation, $antenne];
    }
}
