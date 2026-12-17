<?php

namespace Tests\Feature;

use App\Models\Liga;
use App\Models\Usuario;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AutorizacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function administrador(): Usuario
    {
        return Usuario::where('correo', config('liga360.admin.correo'))->firstOrFail();
    }

    public function test_los_seeders_crean_roles_liga_y_administrador_y_son_idempotentes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEqualsCanonicalizing(
            ['superadministrador', 'administrador', 'representante'],
            Role::pluck('name')->all(),
        );
        $this->assertSame(1, Liga::count());
        $this->assertSame(1, Usuario::count());

        $admin = $this->administrador();
        $this->assertTrue($admin->hasRole('administrador'));
        $this->assertNotSame(config('liga360.admin.contrasena'), $admin->contrasena);
    }

    public function test_el_administrador_se_autentica_con_correo_y_contrasena(): void
    {
        $this->assertTrue(Auth::attempt(['correo' => config('liga360.admin.correo'), 'password' => config('liga360.admin.contrasena')]));
        $this->assertFalse(Auth::attempt(['correo' => config('liga360.admin.correo'), 'password' => 'incorrecta']));
    }

    public function test_permisos_por_rol(): void
    {
        $liga = Liga::first();
        $admin = $this->administrador();
        $representante = Usuario::factory()->create(['liga_id' => $liga->id])->assignRole('representante');
        $super = Usuario::factory()->sinLiga()->create()->assignRole('superadministrador');

        $this->assertTrue($admin->can('sanciones.gestionar'));
        $this->assertFalse($admin->can('ligas.gestionar'));

        $this->assertTrue($representante->can('jugadores.crear'));
        $this->assertFalse($representante->can('resultados.registrar'));

        $this->assertTrue($super->can('ligas.gestionar'));
        $this->assertTrue($super->can('cualquier.permiso.futuro'), 'Gate::before concede todo al superadministrador');
    }

    public function test_contexto_de_liga(): void
    {
        $liga = Liga::first();
        $otraLiga = Liga::factory()->create();
        $admin = $this->administrador();
        $sinLiga = Usuario::factory()->sinLiga()->create()->assignRole('administrador');
        $super = Usuario::factory()->sinLiga()->create()->assignRole('superadministrador');

        $this->assertTrue($admin->perteneceALiga($liga));
        $this->assertFalse($admin->perteneceALiga($otraLiga));
        $this->assertFalse($sinLiga->perteneceALiga($liga));
        $this->assertTrue($super->perteneceALiga($otraLiga));
    }

    public function test_la_api_esta_protegida_por_sanctum_con_sesion(): void
    {
        $this->getJson('/api/usuario')->assertUnauthorized();

        // Los Bearer tokens se ignoran en esta etapa (no hay personal_access_tokens).
        $this->withToken('1|token-falso')->getJson('/api/usuario')->assertUnauthorized();

        $admin = $this->administrador();
        $this->actingAs($admin)
            ->getJson('/api/usuario')
            ->assertOk()
            ->assertJson(['correo' => config('liga360.admin.correo')])
            ->assertJsonMissing(['contrasena']);
    }
}
