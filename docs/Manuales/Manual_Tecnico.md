# SMIA: Sistema de Monitoreo de Información Ambiental

## Manual Técnico de Entorno de Desarrollo y Pipeline CI/CD

**Carrera:** Ingeniería de Software  
**Gestión:** 2026  
**Arquitectura:** Microservicios + Arquitectura en Capas  
**Tecnologías:** Docker · Docker Compose · SonarQube · GitHub Actions · Maven · Java 21 · Git

---

## Tabla de Contenidos

1. [Introducción y Contexto del Proyecto](#1-introducción-y-contexto-del-proyecto)
2. [Arquitectura General del SMIA](#2-arquitectura-general-del-smia)
3. [Configuración del Entorno de Desarrollo](#3-configuración-del-entorno-de-desarrollo)
4. [Entorno de Contenedores – Docker](#4-entorno-de-contenedores--docker)
5. [Dockerización de Microservicios](#5-dockerización-de-microservicios)
6. [Orquestación con Docker Compose](#6-orquestación-con-docker-compose)
7. [Calidad de Código – SonarQube](#7-calidad-de-código--sonarqube)
8. [Integración de SonarQube con CI/CD](#8-integración-de-sonarqube-con-cicd)
9. [Flujo de Trabajo con Git](#9-flujo-de-trabajo-con-git)
10. [Pipeline CI/CD Completo – GitHub Actions](#10-pipeline-cicd-completo--github-actions)
11. [Seguridad y Gestión de Secretos](#11-seguridad-y-gestión-de-secretos)
12. [Estrategia de Despliegue](#12-estrategia-de-despliegue)
13. [Monitoreo y Logs](#13-monitoreo-y-logs)
14. [Buenas Prácticas DevOps Aplicadas](#14-buenas-prácticas-devops-aplicadas)
15. [Problemas Comunes y Soluciones](#15-problemas-comunes-y-soluciones)
16. [Conclusiones](#16-conclusiones)
17. [Referencias Técnicas](#17-referencias-técnicas)

---

## MANUAL TÉCNICO DEL ENTORNO DE DESARROLLO Y PIPELINE CI/CD DEL SMIA

### Documento Base del Proyecto

Este manual fue elaborado tomando como referencia directa:

1. La "Guía de Trabajo: Identificación de Requerimientos para un Proyecto Real".
2. El "Informe de Filosofía, Arquitectura y Patrones de Diseño – SMIA".
3. Los requerimientos funcionales (RF), no funcionales (RNF) y requerimientos DevOps definidos para el proyecto.

Por tanto, el presente documento describe específicamente la implementación DevOps del proyecto SMIA (Sistema Municipal de Información Ambiental).

El documento se enfoca en:

1. La contenerización de los microservicios ambientales.
2. La automatización del pipeline CI/CD.
3. La validación automática de calidad.
4. La integración continua.
5. La publicación automatizada de imágenes Docker.
6. La trazabilidad de despliegues.
7. El cumplimiento de requerimientos RNF-DEV.

### Relación con los Requerimientos DevOps del Proyecto

| RNF-DEV | Implementación en el Manual |
|---------|----------------------------|
| RNF-DEV-01 | Pipeline CI/CD automatizado con GitHub Actions |
| RNF-DEV-02 | Repositorio Git versionado |
| RNF-DEV-03 | Ejecución automática de pruebas Maven + JaCoCo |
| RNF-DEV-04 | Separación de entornos Dev, QA y Producción |
| RNF-DEV-05 | Contenerización mediante Docker |
| RNF-DEV-06 | Monitoreo y health checks |
| RNF-DEV-07 | Centralización de logs Docker |
| RNF-DEV-08 | Gestión segura de Secrets GitHub |
| RNF-DEV-09 | Escaneo de calidad con SonarQube |
| RNF-DEV-10 | Estrategia de backup automatizado |
| RNF-DEV-11 | Estrategia de recuperación y rollback |
| RNF-DEV-12 | Infraestructura reproducible mediante Docker Compose |

---

## 1. Introducción y Contexto del Proyecto

### 1.1 Descripción General

El Sistema de Monitoreo de Información Ambiental (SMIA) es una plataforma orientada a la gestión, procesamiento y análisis de información ambiental proveniente de sensores, estaciones meteorológicas, denuncias ciudadanas y entidades regulatorias.

El sistema permite centralizar datos relacionados con:

1. Calidad del aire.
2. Calidad del agua.
3. Monitoreo de residuos.
4. Alertas ambientales.
5. Reportes regulatorios.
6. Geolocalización de incidencias.
7. Integración con entidades gubernamentales.

La plataforma fue diseñada bajo principios de arquitectura distribuida y automatización DevOps con el objetivo de garantizar:

1. Escalabilidad.
2. Despliegues rápidos.
3. Alta mantenibilidad.
4. Integración continua.
5. Calidad automatizada del código.
6. Reproducibilidad de entornos.

### 1.2 Filosofía Arquitectónica

El SMIA utiliza una arquitectura híbrida basada en:

1. Microservicios.
2. Arquitectura en capas.
3. APIs REST.
4. Contenerización.
5. Automatización CI/CD.

Cada servicio es independiente y posee:

1. Base lógica desacoplada.
2. Pipeline independiente.
3. Imagen Docker propia.
4. Control de calidad automatizado.
5. Despliegue autónomo.

### 1.3 Microservicios del Sistema

| Microservicio | Responsabilidad |
|---------------|-----------------|
| Servicio de Seguridad | Autenticación, autorización, JWT y control de acceso |
| Servicio Ambiental | Sensores, mediciones, alertas y validaciones regulatorias |
| Servicio de Ciudadanía | Gestión de denuncias ambientales |
| Servicio GIS | Mapas, geolocalización y cobertura geográfica |
| Servicio de Reportes | Reportes regulatorios y dashboards |
| Servicio de Interoperabilidad | Integración con APIs externas |
| Frontend Web | Interfaz gráfica del sistema |

### 1.4 Objetivo del Manual

El presente documento tiene como objetivo describir técnicamente:

1. La configuración del entorno local de desarrollo.
2. La instalación y uso de Docker.
3. La ejecución de SonarQube para calidad de código.
4. La implementación del pipeline CI/CD.
5. La estrategia de ramas Git.
6. El proceso automatizado de despliegue.
7. Las buenas prácticas DevOps aplicadas.

Este manual está orientado a desarrolladores, DevOps Engineers y miembros del equipo técnico encargados del mantenimiento y evolución del SMIA.

---

## 2. Arquitectura General del SMIA

### 2.1 Arquitectura Lógica

El SMIA implementa una arquitectura híbrida basada en Microservicios + Arquitectura en Capas, siguiendo lo definido en el documento de Arquitectura y Patrones del proyecto.

Cada microservicio implementa internamente:

1. Patrón MVC.
2. API REST.
3. Persistencia desacoplada.
4. Validaciones independientes.
5. Configuración aislada.

Además, el frontend implementa MVVM mediante Angular para facilitar dashboards ambientales, formularios y visualización GIS.

La arquitectura fue diseñada específicamente para soportar:

1. Alta interoperabilidad.
2. Integración con Red MONICA.
3. Integración SIGIR.
4. Integración Línea 155.
5. Integración SNIA.
6. Procesamiento GIS.
7. Escalabilidad horizontal.

**Espacio para Captura 1 – Arquitectura General del SMIA**

*[INSERTAR CAPTURA DE DIAGRAMA GENERAL DE MICROSERVICIOS]*

Descripción sugerida para la captura:

1. Comunicación REST entre microservicios.
2. API Gateway.
3. Frontend Angular.
4. PostgreSQL.
5. Servicio GIS.
6. Servicio Ambiental.
7. Servicio de Seguridad.

El sistema sigue un enfoque desacoplado mediante APIs REST.

Cada microservicio:

1. Se ejecuta en su propio contenedor.
2. Posee configuración independiente.
3. Expone endpoints REST.
4. Tiene persistencia aislada.
5. Puede escalar individualmente.

**Arquitectura general:**

```
[Frontend]
     |
     v
[API Gateway / Seguridad]
     |
-------------------------------------------------
|        |          |         |                 |
v        v          v         v                 v
Ambiental Ciudadanía GIS Reportes Interoperabilidad
```

### 2.2 Arquitectura por Capas

Cada microservicio implementa:

- Controller Layer
- Service Layer
- Repository Layer
- Database Layer

**Responsabilidades**

| Capa | Función |
|------|---------|
| Controller | Recepción de peticiones HTTP |
| Service | Lógica de negocio |
| Repository | Acceso a datos |
| Database | Persistencia |

---

## 3. Configuración del Entorno de Desarrollo

### 3.1 Requisitos de Hardware

| Recurso | Recomendado |
|---------|-------------|
| RAM | 16 GB |
| CPU | 4 núcleos |
| Almacenamiento | SSD 50 GB libres |
| Sistema Operativo | Windows 11 / Ubuntu 22.04 |

### 3.2 Software Requerido

| Herramienta | Versión |
|-------------|---------|
| Java JDK | 21 |
| Maven | 3.9+ |
| Docker Desktop | Última estable |
| Git | 2.40+ |
| Visual Studio Code / IntelliJ | Última versión |
| SonarQube | 10 Community |

### 3.3 Instalación de Java

**Verificar instalación:**

```bash
java --version
javac --version
```

**Configurar variable JAVA_HOME:**

**Windows:**
```bash
setx JAVA_HOME "C:\Program Files\Java\jdk-21"
```

**Linux:**
```bash
export JAVA_HOME=/usr/lib/jvm/java-21-openjdk
```

### 3.4 Instalación de Maven

**Verificación:**

```bash
mvn -version
```

### 3.5 Instalación de Git

**Verificación:**

```bash
git --version
```

**Configuración inicial:**

```bash
git config --global user.name "Nombre Usuario"
git config --global user.email "correo@dominio.com"
```

---

## 4. Entorno de Contenedores – Docker

### 4.0 Justificación Técnica de Docker en el SMIA

El uso de Docker responde directamente a los RNF-DEV del proyecto, especialmente:

1. RNF-DEV-01 (CI/CD).
2. RNF-DEV-04 (Separación de entornos).
3. RNF-DEV-05 (Contenerización).
4. RNF-DEV-12 (Infraestructura reproducible).

Debido a que el SMIA posee múltiples módulos independientes:

1. Aire.
2. Agua.
3. GIS.
4. Residuos.
5. CRTV.
6. Reportes.
7. Interoperabilidad.

se requiere una plataforma que garantice que todos los servicios funcionen exactamente igual en:

1. Desarrollo.
2. QA.
3. Producción.

**Docker permite:**

1. Estandarización.
2. Portabilidad.
3. Reproducibilidad.
4. Automatización.
5. Escalabilidad.
6. Integración con GitHub Actions.

**Espacio para Captura 2 – Docker Desktop Instalado**

*[INSERTAR CAPTURA DE DOCKER DESKTOP EJECUTÁNDOSE]*

La captura debe mostrar:

1. Docker Engine activo.
2. Estado Running.
3. Recursos asignados.
4. Integración WSL2.

### 4.1 Objetivo de Docker en el Proyecto

Docker permite:

1. Uniformidad entre entornos.
2. Reproducibilidad.
3. Aislamiento de dependencias.
4. Escalabilidad.
5. Integración sencilla con CI/CD.
6. Despliegues automatizados.

Con Docker se elimina el problema clásico:

> "En mi máquina sí funciona"

### 4.2 Instalación de Docker Desktop

**Windows:**

1. Descargar Docker Desktop.
2. Ejecutar instalador.
3. Habilitar WSL2.
4. Reiniciar sistema.
5. Verificar funcionamiento.

**Comandos de prueba:**

```bash
docker --version
docker compose version
```

**Prueba básica:**

```bash
docker run hello-world
```

**Linux:**

**Instalación:**

```bash
sudo apt update
sudo apt install docker.io -y
```

**Habilitar servicio:**

```bash
sudo systemctl enable docker
sudo systemctl start docker
```

**Agregar usuario al grupo Docker:**

```bash
sudo usermod -aG docker $USER
```

**Verificación:**

```bash
docker --version
```

### 4.3 Conceptos Utilizados

| Concepto | Descripción |
|----------|-------------|
| Imagen | Plantilla inmutable |
| Contenedor | Instancia ejecutable |
| Dockerfile | Archivo de construcción |
| Registry | Repositorio de imágenes |
| Docker Compose | Orquestación local |

---

## 5. Dockerización de Microservicios

### 5.1 Dockerfile – Servicio Ambiental

El Servicio Ambiental es uno de los componentes principales del SMIA debido a que gestiona:

1. Parámetros atmosféricos.
2. Calidad del agua.
3. Alertas ambientales.
4. Validaciones regulatorias.
5. Datos provenientes de la Red MONICA.

El microservicio fue dockerizado utilizando Multi-Stage Build para:

1. Reducir tamaño de imagen.
2. Mejorar seguridad.
3. Optimizar despliegues.
4. Disminuir tiempo de transferencia.

**Tamaño estimado:**

| Estrategia | Tamaño |
|------------|--------|
| Build tradicional | ~600 MB |
| Multi-stage build | ~120 MB |

**Espacio para Captura 3 – Docker Build Exitoso**

*[INSERTAR CAPTURA DEL COMANDO docker build]*

Debe visualizar:

1. Descarga de dependencias.
2. Construcción Maven.
3. Generación del JAR.
4. Creación final de la imagen.

Se utiliza multi-stage build para optimizar tamaño y seguridad.

```dockerfile
# =========================
# ETAPA 1 - BUILD
# =========================
FROM maven:3.9-eclipse-temurin-21 AS builder
WORKDIR /app
COPY pom.xml .
RUN mvn dependency:go-offline -B
COPY src ./src
RUN mvn clean package -DskipTests

# =========================
# ETAPA 2 - RUNTIME
# =========================
FROM eclipse-temurin:21-jre-alpine
WORKDIR /app
COPY --from=builder /app/target/servicio-ambiental-*.jar app.jar
EXPOSE 8082
ENTRYPOINT ["java", "-jar", "app.jar"]
```

### 5.2 Construcción de Imagen

```bash
docker build -t smia-servicio-ambiental .
```

### 5.3 Ejecución del Contenedor

```bash
docker run -p 8082:8082 smia-servicio-ambiental
```

### 5.4 Optimización de Imágenes

**Buenas prácticas implementadas:**

1. Multi-stage build.
2. Imágenes Alpine.
3. Dependencias cacheadas.
4. Exclusión de archivos innecesarios.
5. Variables de entorno.
6. Minimización de capas.

### 5.5 Docker Ignore

**Archivo `.dockerignore`:**

```
target
.idea
.git
node_modules
*.log
```

---

## 6. Orquestación con Docker Compose

### 6.1 Objetivo

Docker Compose permite levantar todos los servicios del SMIA con un solo comando.

**Servicios incluidos:**

1. Base de datos.
2. SonarQube.
3. Backend.
4. Frontend.
5. Redis.
6. Gateway.

### 6.2 docker-compose.yml

El archivo `docker-compose.yml` permite levantar el entorno completo del SMIA para desarrollo local.

Esto incluye:

1. PostgreSQL.
2. SonarQube.
3. Frontend Angular.
4. Servicio Ambiental.
5. Servicio de Seguridad.
6. Servicio GIS.

La finalidad es cumplir con el RNF-DEV-04 relacionado con la segregación de entornos.

**Espacio para Captura 4 – Contenedores Ejecutándose**

*[INSERTAR CAPTURA DE docker ps]*

La captura debe mostrar:

1. PostgreSQL.
2. SonarQube.
3. Servicio Ambiental.
4. Frontend.
5. Estado UP.

```yaml
version: '3.9'
services:
  postgres:
    image: postgres:16
    container_name: smia-postgres
    restart: always
    environment:
      POSTGRES_DB: smia
      POSTGRES_USER: admin
      POSTGRES_PASSWORD: admin123
    ports:
      - "5432:5432"
  
  servicio-ambiental:
    build: ./servicio-ambiental
    container_name: smia-ambiental
    ports:
      - "8082:8082"
    depends_on:
      - postgres
  
  frontend:
    build: ./frontend
    ports:
      - "3000:3000"
  
  sonarqube:
    image: sonarqube:10-community
    ports:
      - "9000:9000"
```

### 6.3 Comandos Importantes

**Levantar entorno:**
```bash
docker compose up -d
```

**Ver contenedores:**
```bash
docker ps
```

**Ver logs:**
```bash
docker compose logs -f servicio-ambiental
```

**Detener servicios:**
```bash
docker compose down
```

**Eliminar volúmenes:**
```bash
docker compose down -v
```

---

## 7. Calidad de Código – SonarQube

### 7.0 Relación con los Requerimientos del Proyecto

La implementación de SonarQube responde directamente a:

1. RNF-DEV-03 (Automatización de pruebas).
2. RNF-DEV-09 (Escaneo de vulnerabilidades).
3. RNF-11 (Trazabilidad).
4. RNF-12 (Integridad).

SonarQube fue incorporado para garantizar:

1. Calidad continua.
2. Detección de bugs.
3. Prevención de vulnerabilidades.
4. Control de deuda técnica.
5. Cobertura mínima del 80%.

El análisis se ejecuta automáticamente desde GitHub Actions.

**Espacio para Captura 5 – Dashboard SonarQube**

*[INSERTAR CAPTURA DEL DASHBOARD DE SONARQUBE]*

La captura debe mostrar:

1. Bugs.
2. Vulnerabilidades.
3. Coverage.
4. Code Smells.
5. Quality Gate.

### 7.1 Objetivo

SonarQube permite analizar automáticamente:

1. Bugs.
2. Vulnerabilidades.
3. Code Smells.
4. Cobertura.
5. Duplicación.
6. Complejidad ciclomática.

### 7.2 Instalación Local

```bash
docker run -d \
--name sonarqube \
-p 9000:9000 \
sonarqube:10-community
```

**Acceso:**

```
http://localhost:9000
```

**Credenciales iniciales:**

- usuario: admin
- contraseña: admin

### 7.3 Configuración del Kernel Linux

SonarQube requiere:

```
vm.max_map_count >= 524288
```

**Configuración:**

```bash
sudo sysctl -w vm.max_map_count=524288
```

**Persistencia:**

```bash
sudo nano /etc/sysctl.conf
```

**Agregar:**

```
vm.max_map_count=524288
```

### 7.4 Configuración del Proyecto

**Archivo `sonar-project.properties`:**

```properties
sonar.projectKey=smia-servicio-ambiental
sonar.projectName=SMIA Servicio Ambiental
sonar.sources=src/main/java
sonar.tests=src/test/java
sonar.java.binaries=target/classes
sonar.coverage.jacoco.xmlReportPaths=target/site/jacoco/jacoco.xml
```

### 7.5 Generación de Cobertura con JaCoCo

**Configuración Maven:**

```xml
<plugin>
    <groupId>org.jacoco</groupId>
    <artifactId>jacoco-maven-plugin</artifactId>
    <version>0.8.10</version>
    <executions>
        <execution>
            <goals>
                <goal>prepare-agent</goal>
            </goals>
        </execution>
        <execution>
            <id>report</id>
            <phase>verify</phase>
            <goals>
                <goal>report</goal>
            </goals>
        </execution>
    </executions>
</plugin>
```

---

## 8. Integración de SonarQube con CI/CD

### 8.1 Objetivo

El análisis de calidad se ejecuta automáticamente en cada push o pull request.

**Beneficios:**

1. Detección temprana de errores.
2. Validación continua.
3. Control de deuda técnica.
4. Prevención de vulnerabilidades.

### 8.2 Secrets de GitHub

**Configurar:**

| Secret | Descripción |
|--------|-------------|
| SONAR_TOKEN | Token de autenticación |
| SONAR_HOST_URL | URL del servidor SonarQube |

### 8.3 Integración con GitHub Actions

```yaml
- name: SonarQube Scan
  uses: SonarSource/sonarqube-scan-action@master
  env:
    SONAR_TOKEN: ${{ secrets.SONAR_TOKEN }}
    SONAR_HOST_URL: ${{ secrets.SONAR_HOST_URL }}
```

---

## 9. Flujo de Trabajo con Git

### 9.1 Estrategia de Ramas

Se utiliza Git Flow simplificado.

| Rama | Función |
|------|---------|
| main | Producción |
| develop | Integración continua |
| feature/* | Nuevas funcionalidades |
| hotfix/* | Correcciones urgentes |
| release/* | Versiones previas a producción |

### 9.2 Flujo de Trabajo

```
feature -> develop -> main
```

### 9.3 Conventional Commits

**Formato:**

```
<tipo>(<scope>): <descripcion>
```

**Tipos Permitidos**

| Tipo | Uso |
|------|-----|
| feat | Nueva funcionalidad |
| fix | Corrección de errores |
| refactor | Mejora interna |
| docs | Documentación |
| test | Pruebas |
| ci | Cambios en CI/CD |
| build | Cambios de compilación |

### 9.4 Ejemplos

```
feat(ambiental): agregar validación de sensores
fix(auth): corregir expiración JWT
ci(docker): optimizar build pipeline
```

### 9.5 Pull Requests

Todo cambio debe:

1. Crear rama feature.
2. Abrir Pull Request.
3. Ejecutar pipeline.
4. Pasar validaciones.
5. Ser revisado.
6. Aprobarse antes del merge.

---

## 10. Pipeline CI/CD Completo – GitHub Actions

### 10.0 Objetivo Estratégico del Pipeline

El pipeline CI/CD del SMIA automatiza completamente el flujo DevOps del proyecto.

El objetivo principal es garantizar que cualquier modificación realizada sobre:

1. Servicios ambientales.
2. Módulos GIS.
3. APIs REST.
4. Seguridad.
5. Integraciones externas.

sea validada automáticamente antes de desplegarse.

Esto reduce:

1. Errores humanos.
2. Fallos en producción.
3. Inconsistencias entre entornos.
4. Vulnerabilidades.

El pipeline fue diseñado específicamente para cumplir:

1. RNF-DEV-01.
2. RNF-DEV-03.
3. RNF-DEV-05.
4. RNF-DEV-08.
5. RNF-DEV-09.

**Espacio para Captura 6 – Ejecución del Pipeline**

*[INSERTAR CAPTURA DE GITHUB ACTIONS EN EJECUCIÓN]*

Debe visualizar:

1. Workflow ejecutándose.
2. Etapas CI/CD.
3. Build.
4. Tests.
5. SonarQube.
6. Docker Build.
7. Deploy.

### 10.1 Objetivo del Pipeline

Automatizar:

1. Compilación.
2. Testing.
3. Análisis de calidad.
4. Construcción Docker.
5. Publicación de imágenes.
6. Despliegue.

### 10.2 Flujo General

```
Push -> Build -> Test -> SonarQube -> Docker Build -> Push -> Deploy
```

### 10.3 Workflow Completo

**Archivo:**

```
.github/workflows/cicd.yml
```

### 10.4 Pipeline YAML

```yaml
name: CI/CD - Servicio Ambiental SMIA

on:
  push:
    branches:
      - main
      - develop
  pull_request:
    branches:
      - main
      - develop

jobs:
  ci:
    runs-on: ubuntu-latest
    steps:
      - name: Checkout
        uses: actions/checkout@v4
      
      - name: Configurar Java 21
        uses: actions/setup-java@v4
        with:
          distribution: temurin
          java-version: 21
      
      - name: Cache Maven
        uses: actions/cache@v4
        with:
          path: ~/.m2
          key: ${{ runner.os }}-m2-${{ hashFiles('**/pom.xml') }}
          restore-keys: |
            ${{ runner.os }}-m2
      
      - name: Compilar y Ejecutar Tests
        run: mvn clean verify
      
      - name: SonarQube Scan
        uses: SonarSource/sonarqube-scan-action@master
        env:
          SONAR_TOKEN: ${{ secrets.SONAR_TOKEN }}
          SONAR_HOST_URL: ${{ secrets.SONAR_HOST_URL }}
  
  cd:
    needs: ci
    if: github.ref == 'refs/heads/main'
    runs-on: ubuntu-latest
    steps:
      - name: Checkout
        uses: actions/checkout@v4
      
      - name: Login GitHub Container Registry
        run: echo ${{ secrets.GITHUB_TOKEN }} | docker login ghcr.io -u ${{ github.actor }} --password-stdin
      
      - name: Build Docker Image
        run: |
          docker build -t ghcr.io/smia/servicio-ambiental:${{ github.sha }} .
      
      - name: Push Docker Image
        run: |
          docker push ghcr.io/smia/servicio-ambiental:${{ github.sha }}
      
      - name: Deploy Servidor Staging
        uses: appleboy/ssh-action@master
        with:
          host: ${{ secrets.SERVER_HOST }}
          username: ${{ secrets.SERVER_USER }}
          password: ${{ secrets.SERVER_PASSWORD }}
          script: |
            docker pull ghcr.io/smia/servicio-ambiental:${{ github.sha }}
            docker stop smia-ambiental || true
            docker rm smia-ambiental || true
            docker run -d \
              --name smia-ambiental \
              -p 8082:8082 \
              ghcr.io/smia/servicio-ambiental:${{ github.sha }}
```

### 10.5 Explicación de Etapas

**Checkout**

Descarga el código fuente del repositorio.

**Setup Java**

Configura JDK 21 dentro del runner.

**Cache Maven**

Reduce tiempos de compilación reutilizando dependencias.

**Tests**

Ejecuta:

1. Unit Tests.
2. Integration Tests.
3. Cobertura JaCoCo.

**SonarQube**

Analiza:

1. Vulnerabilidades.
2. Bugs.
3. Duplicación.
4. Cobertura.
5. Code Smells.

**Docker Build**

Construye imagen productiva.

**Docker Push**

Publica imagen en:

- GitHub Container Registry (GHCR)

**Deploy**

Actualiza automáticamente el entorno Staging.

---

## 11. Seguridad y Gestión de Secretos

### 11.1 Variables Sensibles

Nunca deben almacenarse en el código:

1. Tokens.
2. Contraseñas.
3. Claves API.
4. Certificados.

### 11.2 GitHub Secrets

**Configurados desde:**

```
Repository Settings -> Secrets and Variables
```

**Secrets utilizados:**

| Secret | Uso |
|--------|-----|
| SONAR_TOKEN | Autenticación SonarQube |
| SERVER_HOST | Dirección del servidor |
| SERVER_USER | Usuario SSH |
| SERVER_PASSWORD | Contraseña SSH |

### 11.3 Variables de Entorno Docker

```yaml
environment:
  SPRING_PROFILES_ACTIVE: prod
  DB_HOST: postgres
```

---

## 12. Estrategia de Despliegue

### 12.1 Ambientes

| Ambiente | Objetivo |
|----------|----------|
| Development | Desarrollo local |
| Testing | Validación QA |
| Staging | Preproducción |
| Production | Entorno final |

### 12.2 Estrategia Utilizada

Se utiliza:

- Rolling Deployment

**Beneficios:**

1. Menor downtime.
2. Actualización progresiva.
3. Recuperación rápida.

### 12.3 Versionado de Imágenes

**Formato:**

```
ghcr.io/smia/servicio-ambiental:<commit-sha>
```

Esto permite:

1. Trazabilidad.
2. Rollback.
3. Auditoría.

---

## 13. Monitoreo y Logs

### 13.1 Logs Docker

```bash
docker logs smia-ambiental
```

**Logs en tiempo real:**

```bash
docker logs -f smia-ambiental
```

### 13.2 Monitoreo Básico

**Métricas monitoreadas:**

1. CPU.
2. RAM.
3. Tiempo de respuesta.
4. Errores HTTP.
5. Estado de contenedores.

### 13.3 Health Checks

**Ejemplo:**

```dockerfile
HEALTHCHECK CMD curl --fail http://localhost:8082/actuator/health || exit 1
```

---

## 14. Buenas Prácticas DevOps Aplicadas

### 14.1 Integración Continua

Cada commit ejecuta automáticamente:

1. Build.
2. Tests.
3. Análisis.
4. Validaciones.

### 14.2 Despliegue Continuo

Los cambios aprobados en main son desplegados automáticamente.

### 14.3 Infraestructura Reproducible

Toda la configuración se encuentra versionada.

### 14.4 Automatización

Automatización aplicada a:

1. Testing.
2. Calidad.
3. Build.
4. Deploy.
5. Publicación Docker.

### 14.5 Trazabilidad

Cada despliegue queda asociado a:

1. Commit.
2. Autor.
3. Fecha.
4. Imagen Docker.

---

## 15. Problemas Comunes y Soluciones

### 15.1 Docker Desktop No Inicia

**Causa:**

WSL2 deshabilitado.

**Solución:**

```bash
wsl --install
```

### 15.2 Error SonarQube vm.max_map_count

**Solución:**

```bash
sudo sysctl -w vm.max_map_count=524288
```

### 15.3 Puerto Ocupado

**Verificar:**

```bash
netstat -ano
```

**Cambiar puerto:**

Modificar:

```yaml
ports:
  - "8083:8082"
```

### 15.4 Error Maven Dependency

**Limpiar caché:**

```bash
mvn dependency:purge-local-repository
```

### 15.5 Docker Build Muy Lento

**Soluciones:**

1. Utilizar cache.
2. Multi-stage build.
3. Optimizar dependencias.
4. Excluir archivos innecesarios.

---

## 16. Evidencias Recomendadas para el Documento PDF

Para cumplir correctamente con el formato de entrega solicitado por la materia, el documento PDF debe incluir capturas reales del entorno implementado.

**Evidencia 1 – Instalación Docker**

*[CAPTURA REQUERIDA]*

Docker Desktop instalado y funcionando.

**Evidencia 2 – Verificación Docker**

```bash
docker --version
```

*[CAPTURA REQUERIDA]*

**Evidencia 3 – Docker Compose**

```bash
docker compose up -d
```

*[CAPTURA REQUERIDA]*

**Evidencia 4 – Contenedores Activos**

```bash
docker ps
```

*[CAPTURA REQUERIDA]*

**Evidencia 5 – SonarQube Operativo**

```
http://localhost:9000
```

*[CAPTURA REQUERIDA]*

**Evidencia 6 – Workflow GitHub Actions**

*[CAPTURA REQUERIDA]*

Pipeline exitoso.

**Evidencia 7 – Build Docker en CI/CD**

*[CAPTURA REQUERIDA]*

**Evidencia 8 – Publicación GHCR**

*[CAPTURA REQUERIDA]*

**Evidencia 9 – SonarQube Quality Gate**

*[CAPTURA REQUERIDA]*

**Evidencia 10 – Deploy Exitoso**

*[CAPTURA REQUERIDA]*

---

## 16. Conclusiones

La implementación del entorno DevOps del SMIA permite establecer un ecosistema moderno, automatizado y altamente mantenible.

La integración entre Docker, SonarQube y GitHub Actions proporciona:

1. Estandarización de entornos.
2. Calidad automatizada.
3. Integración continua.
4. Entrega continua.
5. Reducción de errores manuales.
6. Mayor velocidad de despliegue.
7. Escalabilidad operacional.

El uso de microservicios junto con pipelines automatizados garantiza que el sistema pueda evolucionar de forma modular y segura.

Además, la adopción de prácticas DevOps fortalece:

1. La colaboración entre equipos.
2. La trazabilidad de cambios.
3. La confiabilidad de despliegues.
4. La estabilidad del sistema.

Finalmente, este manual establece una base técnica sólida para futuras mejoras relacionadas con observabilidad, Kubernetes, balanceo de carga, monitoreo distribuido y escalamiento horizontal.

---

## 17. Referencias Técnicas

### Documentación Oficial

1. Docker Documentation
2. Docker Compose Documentation
3. SonarQube Documentation
4. GitHub Actions Documentation
5. Maven Documentation
6. Spring Boot Documentation
7. Git Documentation

### Herramientas Utilizadas

| Herramienta | Sitio Oficial |
|-------------|---------------|
| Docker | [https://www.docker.com](https://www.docker.com/) |
| SonarQube | [https://www.sonarsource.com](https://www.sonarsource.com/) |
| GitHub Actions | [https://github.com/features/actions](https://github.com/features/actions) |
| Maven | [https://maven.apache.org](https://maven.apache.org/) |
| OpenJDK | [https://openjdk.org](https://openjdk.org/) |

---

## Anexos

### Anexo A – Estructura del Repositorio

```
smia/
│
├── .github/
│   └── workflows/
│       └── cicd.yml
│
├── servicio-ambiental/
│   ├── src/
│   ├── Dockerfile
│   ├── pom.xml
│   └── sonar-project.properties
│
├── frontend/
│   └── Dockerfile
│
├── docker-compose.yml
│
└── README.md
```

### Anexo B – Capturas Recomendadas para el PDF

Se recomienda incluir:

1. Instalación de Docker Desktop.
2. Ejecución de `docker ps`.
3. Contenedores activos.
4. Dashboard SonarQube.
5. GitHub Actions ejecutándose.
6. Pull Request validado.
7. Imagen publicada en GHCR.
8. Deploy exitoso.
9. Logs del sistema.
10. Estructura del repositorio.

### Anexo C – Checklist de Validación

| Validación | Estado |
|------------|--------|
| Docker instalado | ✔ |
| Docker Compose funcional | ✔ |
| SonarQube operativo | ✔ |
| Git configurado | ✔ |
| Workflow GitHub Actions funcional | ✔ |
| Tests automatizados | ✔ |
| Build Docker exitoso | ✔ |
| Push GHCR exitoso | ✔ |
| Deploy Staging funcional | ✔ |

---
