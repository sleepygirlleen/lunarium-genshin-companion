<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Joki;
use App\Models\Topup;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GuestTransactionsTest extends TestCase
{
    private string $originalDefaultConnection;

    private string $originalSqliteDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalDefaultConnection = config('database.default');
        $this->originalSqliteDatabase = config('database.connections.sqlite.database');
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('accounts', function ($table): void {
            $table->id();
            $table->string('name');
            $table->integer('uid');
            $table->string('email');
            $table->string('location');
        });
        Schema::connection('sqlite')->create('topups', function ($table): void {
            $table->id();
            $table->foreignId('account_id')->nullable();
            $table->string('topup_type');
            $table->string('package');
            $table->string('payment_method');
            $table->timestamp('transaction_date')->useCurrent();
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('total_price')->nullable();
        });
        Schema::connection('sqlite')->create('jokis', function ($table): void {
            $table->id();
            $table->foreignId('account_id')->nullable();
            $table->string('joki_type');
            $table->string('payment_method');
            $table->timestamp('transaction_date')->useCurrent();
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('price')->nullable();
        });
        Schema::connection('sqlite')->create('users', function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::connection('sqlite')->create('roles', function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->unique(['name', 'guard_name']);
            $table->timestamps();
        });
        Schema::connection('sqlite')->create('model_has_roles', function ($table): void {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_id', 'model_type']);
        });

        Account::create([
            'name' => 'Player account',
            'uid' => 123456789,
            'email' => 'player@example.test',
            'location' => 'Asia',
        ]);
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

    public function test_guest_can_submit_topup_and_joki_transactions(): void
    {
        $this->get('/topups/create')->assertOk();
        $this->get('/jokis/create')->assertOk();

        $topupResponse = $this->post('/topups', [
            'account_id' => 1,
            'topup_type' => 'Genesis',
            'package' => '60_Genesis_Crystals',
            'payment_method' => 'E-Wallet',
            'price' => 1,
        ]);
        $topupResponse->assertOk()->assertSee('Rp 14.865');
        $this->assertDatabaseHas('topups', [
            'account_id' => 1,
            'total_price' => 14865,
            'status' => 'pending',
        ]);

        $jokiResponse = $this->post('/jokis/store', [
            'account_id' => 1,
            'joki_type' => 'Daily',
            'payment_method' => 'Transfer_Bank',
            'price' => 1,
        ]);
        $jokiResponse->assertOk()->assertSee('Rp 7.000');
        $this->assertDatabaseHas('jokis', [
            'account_id' => 1,
            'price' => 7000,
            'status' => 'pending',
        ]);
    }

    public function test_guest_and_non_admin_cannot_access_transactions_or_confirm_payment(): void
    {
        $this->get('/topups')->assertRedirect('/login');
        $this->get('/jokis')->assertRedirect('/login');
        $this->post('/payment/topup/confirm/1')->assertRedirect('/login');
        $this->post('/payment/joki/confirm/1')->assertRedirect('/login');

        $user = User::create([
            'name' => 'Customer',
            'email' => 'customer@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($user)->get('/topups')->assertForbidden();
        $this->actingAs($user)->post('/payment/topup/confirm/1')->assertForbidden();
    }

    public function test_only_admin_can_open_catalog_create_routes(): void
    {
        $this->get('/characters/create')->assertRedirect('/login');
        $this->get('/weapons/create')->assertRedirect('/login');
        $this->get('/artefacts/create')->assertRedirect('/login');

        $user = User::create([
            'name' => 'Customer',
            'email' => 'catalog-customer@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($user)->get('/characters/create')->assertForbidden();
        $this->get('/weapons/create')->assertForbidden();
        $this->get('/artefacts/create')->assertForbidden();
        $this->post('/characters')->assertForbidden();
        $this->post('/weapons')->assertForbidden();
        $this->post('/artefacts')->assertForbidden();
    }

    public function test_non_admin_can_see_read_only_catalog_navigation(): void
    {
        $user = User::create([
            'name' => 'Customer',
            'email' => 'catalog-reader@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->get('/home')
            ->assertOk()
            ->assertSee(route('characters.index'))
            ->assertSee(route('weapons.index'))
            ->assertSee(route('artefacts.index'))
            ->assertDontSee(route('accounts.index'));
    }

    public function test_admin_can_verify_a_pending_topup(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $admin->assignRole(Role::create(['name' => 'admin', 'guard_name' => 'web']));
        $topup = Topup::create([
            'account_id' => 1,
            'topup_type' => 'Genesis',
            'package' => '60_Genesis_Crystals',
            'payment_method' => 'E-Wallet',
            'total_price' => 14865,
        ]);

        $this->actingAs($admin)
            ->post(route('payment.topup.confirm', $topup->id))
            ->assertRedirect(route('topups.index'));

        $this->assertSame('paid', $topup->fresh()->status);
        $this->get(route('topups.index'))->assertOk();

        $joki = Joki::create([
            'account_id' => 1,
            'joki_type' => 'Daily',
            'payment_method' => 'Transfer_Bank',
            'price' => 7000,
        ]);

        $this->post(route('payment.joki.confirm', $joki->id))
            ->assertRedirect(route('jokis.index'));

        $this->assertSame('paid', $joki->fresh()->status);
        $this->get(route('jokis.index'))->assertOk();
    }

    public function test_admin_setup_command_assigns_role_to_existing_user(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);

        $this->artisan('app:make-admin', ['email' => $user->email])
            ->assertSuccessful();

        $this->assertTrue($user->fresh()->hasRole('admin'));
    }
}
