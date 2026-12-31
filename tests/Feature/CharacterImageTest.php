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
}
