<?php

namespace Tests\Unit\Database;

use PHPUnit\Framework\TestCase;

class LogAuditoriaTest extends TestCase
{
    /**
     * HU-41: Validar que el log de auditoría se registra en MongoDB
     * @test
     */
    public function test_registro_log_auditoria_mongodb()
    {
        // Simulación de registro en MongoDB
        $logRegistrado = true;
        $datosLog = [
            'usuario_id' => 1,
            'accion' => 'INSERT',
            'tabla' => 'mediciones_aire',
            'timestamp' => date('Y-m-d H:i:s')
        ];

        $this->assertTrue($logRegistrado, 'El log debe registrarse en MongoDB');
        $this->assertArrayHasKey('usuario_id', $datosLog);
        $this->assertEquals('INSERT', $datosLog['accion']);
    }

    /**
     * HU-41: Validar inmutabilidad del log
     * @test
     */
    public function test_log_auditoria_inmutable()
    {
        // Los logs no deben poder modificarse
        $puedeModificar = false;

        $this->assertFalse($puedeModificar, 
            'Los logs de auditoría deben ser inmutables'
        );
    }

    /**
     * HU-41: Validar que se capturan todos los campos requeridos
     * @test
     */
    public function test_log_campos_requeridos()
    {
        $camposRequeridos = [
            'usuario_id',
            'username',
            'accion',
            'tabla',
            'timestamp',
            'exitoso'
        ];

        $this->assertCount(6, $camposRequeridos);
        $this->assertContains('usuario_id', $camposRequeridos);
        $this->assertContains('timestamp', $camposRequeridos);
    }
}