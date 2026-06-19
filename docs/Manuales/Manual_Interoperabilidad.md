# MANUAL TÉCNICO DE INTEROPERABILIDAD Y PLAN DE PRUEBAS
## Sistema Municipal de Información Ambiental (SMIA)

| Campo | Detalle |
| --- | --- |
| **Cliente** | Secretaría Municipal de Gestión Ambiental (SMGA) – GAMLP |
| **Patrocinador** | Agencia Sueca de Cooperación Internacional para el Desarrollo (ASDI) |
| **Consultor** | Universidad Adventista de Bolivia – Grupo 6 |
| **Responsable** | Yamil Ramos (Interoperabilidad / Integración) |
| **Fecha de elaboración** | 08/06/2026 |
| **Versión** | 1.0 |
| **Normativa de Referencia** | Normativa TIC 337 del GAMLP / Estándares de interoperabilidad de la AGETIC |
| **Clasificación** | Confidencial – Uso Interno |

**Roles destinatarios:** Desarrolladores Backend · Ingenieros de QA · Administradores de Seguridad / DevSecOps

---

## CONTROL DE VERSIONES

| Versión | Fecha | Autor | Descripción de los Cambios |
| --- | --- | --- | --- |
| 1.0 | 08/06/2026 | Yamil Ramos | Versión Inicial: Arquitectura de integración, esquemas JSON/XML para SIGIR/SNIA, protocolo de firma digital e inmutabilidad, y diseño del plan de pruebas de integración. |

---

## 1. INTRODUCCIÓN

### 1.1 Propósito del Documento
Este manual técnico tiene como objetivo definir y normalizar las directrices, arquitecturas, estructuras de datos y protocolos de seguridad para la interoperabilidad del Sistema Municipal de Información Ambiental (SMIA) con plataformas externas clave: el Sistema de Información para la Gestión Integral del Riesgo (SIGIR) y el Sistema Nacional de Información Ambiental (SNIA).

Busca asegurar un canal de comunicación bidireccional robusto, automatizado e inmutable, facilitando que el equipo de desarrollo implemente los conectores REST correctos y que el equipo de Aseguramiento de la Calidad (QA) ejecute pruebas de integración exhaustivas.

### 1.2 Alcance
El alcance de este documento comprende:
* La definición de la arquitectura de comunicación basada en servicios web REST.
* El protocolo de sincronización de datos bidireccional y asíncrono.
* El mecanismo de inmutabilidad mediante firma digital RSA-SHA256 integrada.
* Los esquemas y contratos de datos oficiales en formato JSON y XML.
* El Plan de Pruebas de Integración con sus respectivos casos de prueba para el equipo de QA.

### 1.3 Audiencia Objetivo

| Rol | Descripción |
| --- | --- |
| **Desarrolladores Backend (SMIA)** | Para la correcta codificación de los controladores, mapeadores de datos y clientes REST. |
| **Ingenieros de QA** | Para el diseño, automatización y ejecución de scripts de prueba de carga, integridad y simulación de respuestas (Mocking). |
| **Administradores de Infraestructura / DevSecOps** | Para la configuración de variables de entorno, llaves criptográficas y puertos de comunicación seguros en los contenedores de Docker. |

---

## 2. ARQUITECTURA DE INTEGRACIÓN Y SEGURIDAD

La integración del SMIA se basa en un modelo descentralizado y desacoplado mediante servicios web REST operando bajo HTTPS (TLS 1.3).

### 2.1 Mecanismo de Sincronización Bidireccional
La sincronización se divide en dos flujos fundamentales:

* **Flujo Outbound (Emisión SMIA -> Entidades Externas):**
  * Cada vez que un Técnico de la SMGA firma y consolida una inspección ambiental o registro de monitoreo en el SMIA, el backend genera un evento asíncrono que serializa la transacción.
  * Se calcula la firma digital del mensaje y se envía un POST HTTP al endpoint receptor de la entidad correspondiente (SIGIR o SNIA).
* **Flujo Inbound (Recepción Entidades Externas -> SMIA):**
  * El SMIA expone endpoints seguros para que SIGIR y SNIA notifiquen eventos externos (ej. alertas de riesgos hidrológicos del SIGIR, o actualizaciones de normativas nacionales del SNIA).
  * El SMIA valida la procedencia, verifica la firma del remitente e impacta la base de datos local emitiendo las alertas visuales correspondientes en el Frontend.

### 2.2 Firma Digital e Inmutabilidad (No Repudio)
Para dar cumplimiento a la Ley N° 164 (Telecomunicaciones y Tecnologías de Información y Comunicación de Bolivia), las transacciones críticas enviadas o recibidas deben ser inmutables.

1. **Generación:** El backend del SMIA concatena los campos clave del payload (ID, fecha, coordenadas, indicadores ambientales) en una cadena canónica estricta.
2. **Hash & Cifrado:** Se calcula el hash SHA-256 de la cadena y se cifra utilizando la clave privada de la institución (almacenada de forma segura en un Módulo de Seguridad de Hardware - HSM o variable cifrada de entorno de producción).
3. **Cabecera de Intercambio:** El resultado se codifica en Base64 y se añade en la cabecera HTTP de la petición bajo la clave `X-Firma-Digital`.
4. **Verificación:** El receptor utiliza la clave pública del emisor para descifrar y comparar el hash. Si difieren por un solo bit, la petición se rechaza con un código `401 Unauthorized`.

---

## 3. ESQUEMAS DE COMUNICACIÓN (CONTRATOS DE DATOS)

Tanto el equipo de desarrollo como el de QA deben apegarse estrictamente a los siguientes contratos de mensajería para evitar inconsistencias de tipado y estructura.

### 3.1 Contrato JSON de Integración con SIGIR (Outbound/Inbound)
El SIGIR requiere mensajería en formato JSON estructurado.
* **Ruta de Archivo en Git:** `/docs/interoperabilidad/esquemas/sigir_schema.json`

```json
{
  "$schema": "http://json-schema.org/draft-07/schema#",
  "title": "SincronizacionAmbientalRiesgoSIGIR",
  "type": "object",
  "properties": {
    "cabecera": {
      "type": "object",
      "properties": {
        "id_transaccion": { "type": "string", "format": "uuid" },
        "fecha_emision": { "type": "string", "format": "date-time" },
        "emisor": { "type": "string", "enum": ["SMIA-GAMLP", "SIGIR-GAMLP"] },
        "metodo_firma": { "type": "string", "const": "RSA-SHA256" }
      },
      "required": ["id_transaccion", "fecha_emision", "emisor", "metodo_firma"]
    },
    "cuerpo_datos": {
      "type": "object",
      "properties": {
        "estacion_monitoreo_id": { "type": "integer" },
        "zona_macrodistrital": { "type": "string" },
        "coordenadas": {
          "type": "object",
          "properties": {
            "latitud": { "type": "number", "minimum": -90, "maximum": 90 },
            "longitud": { "type": "number", "minimum": -180, "maximum": 180 }
          },
          "required": ["latitud", "longitud"]
        },
        "lecturas_ambientales": {
          "type": "array",
          "items": {
            "type": "object",
            "properties": {
              "parametro": { "type": "string", "enum": ["CO2", "PM10", "PM2.5", "NivelAgua", "RuidoDb"] },
              "valor": { "type": "number" },
              "unidad": { "type": "string" },
              "estado_alerta": { "type": "string", "enum": ["NORMAL", "PREVENCION", "ALERTA_NARANJA", "ALERTA_ROJA"] }
            },
            "required": ["parametro", "valor", "unidad", "estado_alerta"]
          }
        }
      },
      "required": ["estacion_monitoreo_id", "zona_macrodistrital", "coordenadas", "lecturas_ambientales"]
    }
  },
  "required": ["cabecera", "cuerpo_datos"]
}
```

### 3.2 Contrato XML de Integración con SNIA (Outbound)
El SNIA exige el reporte de indicadores agregados mediante servicios SOAP/REST estructurados en esquemas XML (XSD).
* **Ruta de Archivo en Git:** `/docs/interoperabilidad/esquemas/snia_payload_schema.xml`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<xs:schema xmlns:xs="http://www.w3.org/2001/XMLSchema" 
           targetNamespace="http://smia.lapaz.bo/interoperabilidad/snia" 
           xmlns:tns="http://smia.lapaz.bo/interoperabilidad/snia" 
           elementFormDefault="qualified">
    <xs:element name="ReporteAmbientalNacional">
        <xs:complexType>
            <xs:sequence>
                <xs:element name="TransaccionId" type="xs:string"/>
                <xs:element name="MunicipioCodigo" type="xs:string" fixed="GAMLP-020101"/>
                <xs:element name="FechaReporte" type="xs:dateTime"/>
                <xs:element name="IndicadoresAmbientales">
                    <xs:complexType>
                        <xs:sequence>
                            <xs:element name="IndiceAire" type="xs:decimal"/>
                            <xs:element name="CalidadAguaPorcentaje" type="xs:decimal"/>
                            <xs:element name="ResiduosSólidosToneladas" type="xs:decimal"/>
                        </xs:sequence>
                    </xs:complexType>
                </xs:element>
                <xs:element name="FirmaIntegridad" type="xs:string"/>
            </xs:sequence>
        </xs:complexType>
    </xs:element>
</xs:schema>
```

---

## 4. PLAN DE PRUEBAS DE INTEGRACIÓN (QA)

El equipo de QA utilizará el módulo de pruebas de integración para certificar la estabilidad de las comunicaciones asíncronas bajo diferentes condiciones de estrés y validación criptográfica.

### 4.1 Estrategia de Simulación de Servicios (Mocking)
Dado que las APIs de SIGIR y SNIA se encuentran en entornos gubernamentales de red externa controlada, para pruebas de integración continua (CI/CD) se debe configurar un servidor simulado (Mock Server) que emule las respuestas HTTP estandarizadas.

* **Configuración del Mock (Entorno Docker de Pruebas):**
  * `Mock_SIGIR`: Escucha en el puerto `4001` devolviendo estados simulados (`200 OK` con un ID de recibo y `400 Bad Request` ante esquemas inválidos).

### 4.2 Matriz de Casos de Prueba de Interoperabilidad

| ID Caso | Módulo a Probar | Acción / Entrada | Condición de Aceptación (Resultado Esperado) | Estado de Prueba |
| --- | --- | --- | --- | --- |
| **TC-INT-01** | API Outbound (SIGIR) | Envío de JSON con firma válida y coordenadas correctas. | Respuesta HTTP 200 OK. Estado de sincronización en la DB local guardado como EXITOSO. | Diseñado |
| **TC-INT-02** | API Inbound (Seguridad) | Envío de datos desde SIGIR sin cabecera `X-Firma-Digital` o con firma manipulada. | Respuesta HTTP 401 Unauthorized. El backend bloquea el procesamiento y genera una advertencia de auditoría. | Diseñado |
| **TC-INT-03** | API Validaciones (Esquemas) | Envío de datos al SNIA con parámetros faltantes en el XML (ej. falta `FechaReporte`). | Respuesta HTTP 400 Bad Request. El serializador nativo rechaza la petición indicando el campo ausente. | Diseñado |
| **TC-INT-04** | Backend (Resiliencia) | Caída del servicio de red externo del SNIA durante el intento de envío del SMIA. | El backend reintenta el envío automáticamente mediante una estrategia de reintentos exponenciales (retries) hasta por 5 veces antes de marcar el estado de la transacción como PENDIENTE_REINTENTO. | Diseñado |

---

## 5. GUÍA DE RESOLUCIÓN DE PROBLEMAS TÉCNICOS (TROUBLESHOOTING)

Esta guía asiste a los desarrolladores y QA frente a fallas comunes durante el despliegue del entorno de interoperabilidad:

| Síntoma / Error detectado | Causa Probable | Solución Técnica Recomendada |
| --- | --- | --- |
| **Error 401 Unauthorized persistente en transacciones salientes** | Desalineamiento o expiración de la Clave Privada cargada en las variables de entorno de Docker. | 1. Valide el archivo `.env` del contenedor y asegúrese de que la llave esté formateada en una sola línea con caracteres de escape `\n`.<br>2. Ejecute el script de testeo criptográfico local en el archivo de prueba de su repositorio para validar la firma de un string base. |
| **Excepción de validación de Esquema JSON (SchemaValidationError)** | El campo de coordenadas o tipos de lecturas no coincide con el archivo estándar `/docs/interoperabilidad/esquemas/sigir_schema.json`. | 1. Asegúrese de que los números de latitud/longitud estén definidos como tipo flotante (`number`) y no como texto (`string`).<br>2. Verifique la estructura utilizando un validador estático antes del envío de la trama REST. |
| **Conexiones Refusadas (ECONNREFUSED / 504 Gateway Timeout)** | Los contenedores de Docker de la API local no tienen comunicación de red o los puertos están cerrados por políticas de cortafuegos. | 1. Verifique el archivo `docker-compose.yml` para garantizar que el backend y los servidores Mock compartan la misma red Docker virtual.<br>2. Inspeccione la salida de `docker logs -f [nombre_contenedor]` para rastrear bloqueos de DNS internos. |

---

## 6. GLOSARIO DE TÉRMINOS TÉCNICOS DE INTEROPERABILIDAD

| Término | Definición |
| --- | --- |
| **AGETIC** | Agencia de Gobierno Electrónico y Tecnologías de Información y Comunicación. Entidad boliviana que rige los estándares de interoperabilidad del Estado. |
| **Canonización (Canonicalization)** | Proceso de convertir datos XML o JSON que representan el mismo contenido en una estructura idéntica física para asegurar que el cálculo del hash criptográfico resulte siempre igual. |
| **Contrato de Datos** | Esquema formal que describe de manera inalterable la estructura del mensaje, tipos de datos y campos obligatorios/opcionales que deben cumplir ambos extremos del canal de comunicación. |
| **Inbound (Entrada)** | Peticiones o eventos que provienen de sistemas ajenos a la SMGA y entran a la infraestructura del SMIA. |
| **Outbound (Salida)** | Peticiones de actualización o logs emitidos activamente desde la infraestructura local del SMIA hacia servidores externos autorizados. |
| **No Repudio** | Capacidad de asociar unívocamente una transacción digital con su emisor original de manera que éste no pueda negar la autoría del envío debido a la llave privada exclusiva utilizada para la firma. |