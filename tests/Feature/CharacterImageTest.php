<?php

namespace Tests\Feature;

use App\Models\Character;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CharacterImageTest extends TestCase
{
    private string $originalDefaultConnection;

    private string $originalSqliteDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalDefaultConnection = config('database.default');
        $this->originalSqliteDatabase = config('database.connections.sqlite.database');
    }

    protected function tearDown(): void
    {
        DB::disconnect('sqlite');
        config([
            'database.default' => $this->originalDefaultConnection,
            'database.connections.sqlite.database' => $this->originalSqliteDatabase,
        ]);
        DB::purge('sqlite');

        parent::tearDown();
    }

    public function test_missing_character_avatars_are_not_rendered(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        Schema::connection('sqlite')->create('characters', function ($table): void {
            $table->id();
            $table->string('name');
            $table->integer('rarity');
            $table->string('nation');
            $table->string('element');
            $table->string('faction')->nullable();
            $table->string('type')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamps();
        });
        Storage::fake('public');

        Character::create([
            'name' => 'Amber',
            'rarity' => 4,
            'nation' => 'Mondstadt',
            'element' => 'Pyro',
            'avatar' => 'images/amber.png',
        ]);

        $response = $this->get('/characters');

        $response->assertOk()
            ->assertSee('Amber')
            ->assertDontSee('storage/images/amber.png');
    }

    public function test_character_detail_prefers_splash_art_and_keeps_avatar_fallback(): void
    {
        $this->createCharacterDetailSchema();

        $character = Character::create([
            'name' => 'Amber',
            'rarity' => 4,
            'nation' => 'Mondstadt',
            'element' => 'Pyro',
            'avatar' => 'images/amber.png',
            'splash_art_url' => 'https://example.test/amber-splash.webp',
        ]);

        $this->get(route('characters.show', $character))
            ->assertOk()
            ->assertSee('https://example.test/amber-splash.webp', false)
            ->assertSee('referrerpolicy="no-referrer"', false)
            ->assertSee('data-avatar-fallback="'.$character->avatar_url.'"', false)
            ->assertSee('object-contain', false)
            ->assertSee('character-artwork-placeholder', false);
    }

    public function test_character_detail_shows_placeholder_when_no_artwork_is_available(): void
    {
        $this->createCharacterDetailSchema();

        $character = Character::create([
            'name' => 'Amber',
            'rarity' => 4,
            'nation' => 'Mondstadt',
            'element' => 'Pyro',
        ]);

        $this->get(route('characters.show', $character))
            ->assertOk()
            ->assertSee('Artwork unavailable')
            ->assertSee('character-artwork-placeholder', false)
            ->assertDontSee('<img', false);
    }

    private function createCharacterDetailSchema(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('characters', function ($table): void {
            $table->id();
            $table->string('name');
            $table->integer('rarity');
            $table->string('nation');
            $table->string('element');
            $table->string('faction')->nullable();
            $table->string('type')->nullable();
            $table->string('avatar')->nullable();
            $table->text('splash_art_url')->nullable();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('weapons', function ($table): void {
            $table->id();
            $table->string('name');
        });
        Schema::connection('sqlite')->create('artefacts', function ($table): void {
            $table->id();
            $table->string('name');
        });
        Schema::connection('sqlite')->create('character_weapon', function ($table): void {
            $table->foreignId('character_id');
            $table->foreignId('weapon_id');
        });
        Schema::connection('sqlite')->create('character_artefact', function ($table): void {
            $table->foreignId('character_id');
            $table->foreignId('artefact_id');
        });
    }
}
