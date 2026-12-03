<?php

namespace Tests\Feature;

use App\Http\Middleware\RoleMiddleware;
use App\Models\Auth as AuthModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => false,
        ]);
        DB::purge('sqlite');

        Schema::create('auth', function (Blueprint $table) {
            $table->increments('id_auth');
            $table->unsignedBigInteger('id_dosen')->nullable();
            $table->string('role')->nullable();
        });

        Schema::create('dosen_role', function (Blueprint $table) {
            $table->increments('id_dosenrole');
            $table->unsignedBigInteger('id_dosen');
            $table->string('role');
        });

        Route::middleware(RoleMiddleware::class.':kaprodi')
            ->get('/_test/kaprodi', fn () => response('OK'));
    }

    public function test_dosen_can_access_assigned_role_and_role_is_activated(): void
    {
        $user = AuthModel::create(['id_dosen' => 77]);
        DB::table('dosen_role')->insert(['id_dosen' => 77, 'role' => 'kaprodi']);

        $this->actingAs($user)
            ->withSession([
                'available_roles' => ['kaprodi'],
                'active_role' => 'dospem',
            ])
            ->get('/_test/kaprodi')
            ->assertOk()
            ->assertSessionHas('active_role', 'kaprodi');
    }

    public function test_dosen_without_assigned_role_is_forbidden(): void
    {
        $user = AuthModel::create(['id_dosen' => 88]);

        $this->actingAs($user)
            ->get('/_test/kaprodi')
            ->assertForbidden();
    }
}
