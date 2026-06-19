# SMIA — Manual Pipelines, Aseguramiento de Calidad SMGA | GAMLP

## MÓDULO 2: AUTOMATIZACIÓN DE PIPELINES, ASEGURAMIENTO DE CALIDAD Y BACKEND CORE

| Campo | Detalle |
| --- | --- |
| **Cliente** | Secretaría Municipal de Gestión Ambiental (SMGA) – GAMLP |
| **Patrocinador** | Agencia Sueca de Cooperación Internacional para el Desarrollo (ASDI) |
| **Consultor** | Universidad Adventista de Bolivia – Grupo 6 |
| **Responsable** | Yamil Ramos (Interoperabilidad / Integración) |
| **Fecha de elaboración** | 08/06/2026 |
| **Versión** | 1.0 |

Este módulo establece el marco de ingeniería de software para la infraestructura automatizada, la paridad de entornos y las pruebas de caja blanca del Backend Core del Sistema Municipal de Información Ambiental (SMIA). El diseño del flujo operativo responde de manera estricta a las normativas de gobernanza digital exigidas por la Unidad de Desarrollo e Innovación Tecnológica (UDIT), garantizando estabilidad, seguridad y blindaje lógico antes del despliegue en entornos productivos.

---

### 2.1. Arquitectura de Lógica Interna y Contexto de Calidad

El diseño modular del SMIA adopta una arquitectura desacoplada basada en microservicios lógicos, implementando la filosofía Data-Driven de manera transversal. El núcleo del procesamiento se centraliza en el directorio `/backend`, desarrollado bajo el entorno de ejecución PHP 8.3 y el framework Laravel.

Para asegurar el aislamiento de las funciones y un bajo acoplamiento, el sistema implementa una **Capa de Servicios (Service Layer)**. Toda regla de negocio compleja se procesa fuera del ciclo de vida de los controladores HTTP, garantizando una alta cohesión.

La automatización del pipeline de calidad y el desarrollo de pruebas lógicas internas se priorizan sobre los dos componentes más críticos del Backend Core:

1. **Servicio de Seguridad y Autenticación (HU-01):** Componente crítico encargado de interceptar las peticiones del sistema, procesar el hashing y verificación de credenciales de usuario mediante algoritmos de derivación de claves seguros, estructurar los claims y firmar digitalmente los tokens JSON Web Tokens (JWT) de sesión. Un fallo en este módulo compromete la confidencialidad de la plataforma entera.
2. **Servicio Ambiental y Procesamiento de Alertas:** Motor analítico encargado de recibir los streams de datos provenientes de los sensores de la Red MONICA. Su función es evaluar algebraicamente si los valores de contaminación superan las fronteras numéricas permitidas por la normativa ambiental. En caso de anomalías, ejecuta de forma asíncrona el patrón Observer para despachar notificaciones automáticas y alertas críticas en tiempo real.

*[Espacio para Diagrama del sistema]*

---

### 2.2. Paridad de Entornos mediante Contenedores (Docker Multi-stage)

En cumplimiento directo con el requerimiento **RNF-DEV-05**, se implementa la contenerización para erradicar el problema de discrepancias de entornos ("funciona en mi máquina"). Para cumplir con las directrices de seguridad de la UDIT, el entorno productivo se empaqueta mediante una estrategia **Multi-stage (Construcción Multietapa)**.

Esta técnica divide el proceso en dos fases aisladas: una etapa de compilación donde se ejecutan herramientas pesadas y dependencias de desarrollo, y una etapa de runtime limpia, reduciendo drásticamente el peso de la imagen final y eliminando vectores de ataque potenciales en el servidor (como binarios de pruebas o gestores de paquetes expuestos).

**Archivo de Configuración de Contenedor (`/backend/Dockerfile`)**

```dockerfile
#==============================================================================
# ETAPA 1: Builder - Gestión de Dependencias y Preparación de Artefactos
#==============================================================================
FROM composer:2.7 AS builder
WORKDIR /app

# Copiar manifiestos de dependencias para optimizar las capas de caché de Docker
COPY composer.json composer.lock ./

# Instalar dependencias excluyendo componentes de desarrollo y optimizando clases
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-progress

# Transferir el código fuente del backend al directorio de trabajo
COPY . .

#==============================================================================
# ETAPA 2: Runtime - Entorno de Ejecución Minimizado para Producción
#==============================================================================
FROM php:8.3-fpm-alpine
WORKDIR /var/www/html

# Instalar dependencias nativas del sistema operativo y extensiones requeridas
RUN apk add --no-cache \
    postgresql-dev \
    libpng-dev \
    zip \
    libzip-dev \
    unzip \
    curl \
    && docker-php-ext-install pdo pdo_pgsql zip gd

# Copiar la aplicación optimizada y las dependencias desde la etapa de construcción
COPY --from=builder /app /var/www/html

# Aplicar restricciones de seguridad sobre el sistema de archivos (Menor Privilegio)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Exponer el puerto de escucha nativo de PHP-FPM
EXPOSE 9000

# Definir proceso de arranque seguro
ENTRYPOINT ["php-fpm"]
```

---

### 2.3. Pipeline de Integración Continua (CI/CD con GitHub Actions)

Para dar cumplimiento a la automatización requerida por los estándares **RNF-DEV-01** y **RNF-DEV-03**, el ciclo de vida del código se gobierna mediante un pipeline declarativo configurado en `.github/workflows/cicd.yml`. El flujo se activa de forma automática e inmediata ante cualquier evento de `push` o `pull_request` dirigido a las ramas de estabilización e integración (`main` y `develop`).

```yaml
name: "CI/CD Pipeline: Backend Core SMIA"
on:
  push:
    branches: [ main, develop ]
    paths:
      - 'backend/**'
  pull_request:
    branches: [ main, develop ]
    paths:
      - 'backend/**'

jobs:
  backend-ci:
    name: Continuous Integration & Code Quality Analysis
    runs-on: ubuntu-latest
    steps:
      # 1. Descarga completa del código fuente con historial para análisis estático
      - name: Checkout Source Code
        uses: actions/checkout@v4
        with:
          fetch-depth: 0

      # 2. Aprovisionamiento del motor PHP 8.3 con extensiones necesarias
      - name: Setup PHP Environment
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: pdo, pdo_pgsql, mbstring, gd, xml, zip
          coverage: xdebug

      # 3. Instalación de dependencias del ecosistema (incluye testing)
      - name: Install Composer Dependencies
        run: |
          cd backend
          composer install --prefer-dist --no-progress

      # 4. Ejecución automatizada de Pruebas Unitarias y Cobertura Lógica
      - name: Execute Unit Tests (PHPUnit)
        run: |
          cd backend
          vendor/bin/phpunit --coverage-clover=coverage.xml --logging-junit=phpunit.report.xml

      # 5. Escaneo de Calidad, Vulnerabilidades y Deuda Técnica
      - name: SonarQube Analysis Scan
        uses: SonarSource/sonarqube-scan-action@master
        env:
          SONAR_TOKEN: ${{ secrets.SONAR_TOKEN }}
          SONAR_HOST_URL: ${{ secrets.SONAR_HOST_URL }}
        with:
          args: >
            -Dsonar.projectKey=smia-backend-core
            -Dsonar.sources=backend/app
            -Dsonar.tests=backend/tests
            -Dsonar.php.coverage.reportPaths=backend/coverage.xml
            -Dsonar.php.tests.reportPath=backend/phpunit.report.xml
```

---

### 2.4. Gobernanza de Código y Puertas de Calidad (SonarQube)

El control de calidad del SMIA está regido por una compuerta de calidad (**Quality Gate**) estricta configurada dentro del servidor central de SonarQube. Esta compuerta funciona como un filtro binario: si el código modificado no alcanza las métricas fijadas, el pipeline detiene su ejecución, bloquea el merge en GitHub e impide el despliegue automático.

Las métricas e indicadores configurados en el servidor para auditar el Backend Core se detallan a continuación:

| Métrica de Control | Umbral Requerido | Justificación de Ingeniería de Calidad |
| --- | --- | --- |
| **Cobertura de Código (Coverage)** | $\ge$ 80% en líneas nuevas | Exigencia de la UDIT. Asegura que el flujo de ejecución lógica de la aplicación esté testeado antes de pasar a producción. |
| **Duplicación de Código** | $\le$ 3% global | Mitigación estricta de deuda técnica. Evita la dispersión de código repetido y facilita la mantenibilidad del sistema. |
| **Reliability Rating (Confiabilidad)** | Grado A | Cero Bugs lógicos abiertos. Exige que el código no presente fallos estructurales que provoquen excepciones imprevistas. |
| **Security Rating (Seguridad)** | Grado A | Cero Vulnerabilidades. Garantiza la ausencia absoluta de fallos de seguridad críticos (vulnerabilidades OWASP Top 10) en las APIs expuestas. |

**Nota de Ingeniería sobre el Umbral del 80%:** Establecer un límite del 80% permite asegurar que la lógica de negocio pura, algoritmos de alertas y cifrado de autenticación estén completamente blindados. Evita, al mismo tiempo, el desperdicio de recursos del equipo de desarrollo intentando generar pruebas sobre código repetitivo o trivial (como archivos de configuración o cargadores automáticos del framework).

---

### 2.5. Documentación de Pruebas Unitarias de Lógica Interna

Las pruebas unitarias implementadas se estructuran bajo el principio de aislamiento absoluto de componentes. Para validar que la lógica interna funcione correctamente sin depender de factores externos estocásticos —como el estado de una base de datos real o la conexión con servidores externos— se aplica el concepto de **Mocking** (simulación de dobles de prueba) mediante el motor nativo de PHPUnit.

Cada caso de prueba sigue de manera estricta el patrón arquitectónico **Arrange-Act-Assert (AAA)** para facilitar la lectura, mantenibilidad y auditoría del código de testing.

**Código de la Prueba de Unidad de Autenticación (`/backend/tests/Unit/AuthServiceTest.php`)**

```php
<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Helpers\JwtTokenProvider;
use App\Models\User;

class AuthServiceTest extends TestCase
{
    private $userRepositoryMock;
    private $jwtTokenProviderMock;
    private $authService;

    /**
     * Inicialización del entorno de aislamiento unitario
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Estructura de Aislamiento: Inicialización de Simuladores (Mocks)
        $this->userRepositoryMock = $this->createMock(UserRepository::class);
        $this->jwtTokenProviderMock = $this->createMock(JwtTokenProvider::class);

        // Inyección de dependencias para aislar la clase bajo prueba (SUT)
        $this->authService = new AuthService(
            $this->userRepositoryMock,
            $this->jwtTokenProviderMock
        );
    }

    /**
     * @test
     * Objetivo: Validar la generación exitosa de una sesión JWT con credenciales válidas
     */
    public function deberia_retornar_token_jwt_valido_con_credenciales_correctas()
    {
        // 1. ARRANGE (Configuración del escenario lógico ficticio)
        $credentials = ['email' => 'mijael.vega@smia.bo', 'password' => 'SecretPass123'];
        
        $mockUser = new User();
        $mockUser->email = 'mijael.vega@smia.bo';
        $mockUser->password = password_hash('SecretPass123', PASSWORD_BCRYPT);

        // Definición de las expectativas de comportamiento del repositorio simulado
        $this->userRepositoryMock->expects($this->once())
            ->method('findByEmail')
            ->with('mijael.vega@smia.bo')
            ->willReturn($mockUser);

        // Definición de las expectativas del componente proveedor de Tokens
        $this->jwtTokenProviderMock->expects($this->once())
            ->method('generateToken')
            ->with($mockUser)
            ->willReturn('eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMiJ9...');

        // 2. ACT (Invocación y ejecución de la lógica interna de negocio)
        $response = $this->authService->authenticate($credentials);

        // 3. ASSERT (Verificación y validación de las aserciones de software)
        $this->assertNotNull($response);
        $this->assertEquals('eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMiJ9...', $response['token']);
    }
}
```

---

### Reporte de Evidencia de Cobertura de Software

La ejecución local de las pruebas y la compilación de la cobertura se invocan mediante el intérprete de comandos del framework:

```bash
vendor/bin/phpunit --coverage-html target/report
```

Este proceso interactúa con el motor de análisis dinámico **Xdebug** configurado en el entorno de desarrollo. Al finalizar la suite de testing, se genera un reporte visual en formato estructurado HTML localizable en `backend/target/report/index.html`. Este informe interactivo expone detalladamente el porcentaje exacto de líneas, métodos y bifurcaciones condicionales (branches) que han sido ejecutadas de manera satisfactoria. Funciona como el entregable documental definitivo y la evidencia física requerida por los evaluadores de la UDIT para certificar la calidad integral del Backend Core.