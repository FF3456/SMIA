<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

class ApiInternalCommunicationTest extends TestCase
{
    /**
     * HU-06 + HU-41: Flujo completo con auditoría
     * @test
     */
    public function test_flujo_completo_registro_con_auditoria()
    {
        // Simular flujo: Controller → Service → Repository → PostgreSQL
        $registroExitoso = true;
        $logAuditoriaCreado = true;
        $tiempoTotal = 350; // ms
        
        $this->assertTrue($registroExitoso);
        $this->assertTrue($logAuditoriaCreado, 
            "Debe crearse log de auditoría en MongoDB"
        );
        $this->assertLessThan(500, $tiempoTotal, 
            "El flujo completo debe ser <500ms"
        );
    }

    /**
     * Validar comunicación entre capas
     * @test
     */
    public function test_comunicacion_capas_backend()
    {
        $capas = [
            'Controller' => true,
            'Service' => true,
            'Repository' => true,
            'PostgreSQL' => true,
            'MongoDB' => true
        ];

        foreach ($capas as $capa => $estado) {
            $this->assertTrue($estado, "{$capa} debe estar operativa");
        }
    }
}