<?php

namespace Tests\Feature;

use App\Models\Auth as AuthModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PerpusWebhookParametersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => false,
            'services.perpus_webhook.url' => 'https://api.example.test/webhook?url-secret=hidden',
            'services.perpus_webhook.token' => 'bearer-secret',
            'services.perpus_webhook.timeout' => 6,
        ]);
        DB::purge('sqlite');

        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->string('name');
        });

        Schema::create('auth', function (Blueprint $table) {
            $table->increments('id_auth');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->string('password');
            $table->string('role')->nullable();
        });
    }

    public function test_admin_can_view_webhook_parameters_without_exposing_secrets(): void
    {
        DB::table('admin')->insert(['id_admin' => 1, 'name' => 'Test Admin']);
        $user = AuthModel::create([
            'id_admin' => 1,
            'password' => 'not-used',
            'role' => 'admin',
        ]);

        $this->actingAs($user)
            ->get(route('admin.perpus-webhook.index'))
            ->assertOk()
            ->assertSee('Parameter API Keluar')
            ->assertSee('https://api.example.test/webhook?[disembunyikan]')
            ->assertSee('6 detik')
            ->assertSee('user_identifier')
            ->assertSee('sidang.scheduled')
            ->assertDontSee('url-secret')
            ->assertDontSee('bearer-secret');
    }
}
