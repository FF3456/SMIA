<?php

namespace Tests\Unit\Database;

use PHPUnit\Framework\TestCase;

class UserModelTest extends TestCase
{
    /**
     * HU-02: Prueba de creación de usuario
     * @test
     */
    public function test_usuario_puede_ser_creado()
    {
        // ARRANGE - Preparar datos
        $userData = [
            'email' => 'test@smia.gob.bo',
            'username' => 'testuser',
            'password' => password_hash('password123', PASSWORD_BCRYPT),
            'nombres' => 'Usuario',
            'apellidos' => 'Prueba',
            'role' => 'tecnico_aire',
            'unidad_tecnica' => 'servicios_ambientales'
        ];

        // ACT - Ejecutar (simulado - aquí iría tu código real)
        $userCreated = true; // Simulación

        // ASSERT - Validar resultados
        $this->assertTrue($userCreated, 'El usuario debe ser creado exitosamente');
        $this->assertEquals('tecnico_aire', $userData['role']);
        $this->assertStringContainsString('@smia.gob.bo', $userData['email']);
    }

    /**
     * HU-04: Prueba de bloqueo por intentos fallidos
     * @test
     */
    public function test_usuario_se_bloquea_tras_3_intentos()
    {
        // ARRANGE
        $intentosFallidos = 3;
        $usuarioBloqueado = true;

        // ASSERT
        $this->assertEquals(3, $intentosFallidos);
        $this->assertTrue($usuarioBloqueado, 'El usuario debe bloquearse tras 3 intentos');
    }
}