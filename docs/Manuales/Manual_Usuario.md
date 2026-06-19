# GOBIERNO AUTÓNOMO MUNICIPAL DE LA PAZ
## Secretaría Municipal de Gestión Ambiental (SMGA)

### MANUAL DE USUARIO INTERNO
**Sistema Municipal de Información Ambiental (SMIA)**

| Campo | Detalle |
| --- | --- |
| **Cliente** | Secretaría Municipal de Gestión Ambiental (SMGA) – GAMLP |
| **Patrocinador** | Agencia Sueca de Cooperación Internacional para el Desarrollo (ASDI) |
| **Consultor** | Universidad Adventista de Bolivia – Grupo 6 |
| **Fecha de elaboración** | 08/06/2026 |
| **Versión** | 1.0 |
| **Normativa de Referencia** | Normativa TIC 337 del GAMLP |

**Roles destinatarios:** Administrador del Sistema · Técnico de la SMGA

---

## CONTROL DE VERSIONES

| Versión | Fecha | Autor | Descripción de los Cambios |
| --- | --- | --- | --- |
| 1.0 | 08/06/2026 | Luis Lazo Bustamante | Versión Final: Enfoque UCD, integración de Matriz de Permisos (HU-03) y flujo de KPIs (HU-37). |

---

## 1. INTRODUCCIÓN

### 1.1 Propósito del Documento
Este manual tiene como objetivo guiar al personal interno del GAMLP (Administradores y Técnicos de la SMGA) en el uso correcto, seguro y eficiente del Sistema Municipal de Información Ambiental (SMIA). Está diseñado bajo principios de Diseño Centrado en el Usuario (UCD) para simplificar tareas complejas, minimizar errores humanos en la captura de datos y garantizar la trazabilidad de las inspecciones ambientales.

### 1.2 Alcance
El documento cubre los procedimientos de acceso, la matriz de permisos, la gestión de usuarios, el registro de inspecciones de campo con firma digital y la generación automatizada de reportes e indicadores clave de desempeño (KPIs) de las 7 áreas ambientales.

### 1.3 Audiencia Objetivo

| Rol | Descripción |
| --- | --- |
| **Administrador del Sistema** | Encargado de la gestión de usuarios, roles, auditoría y generación de reportes consolidados. |
| **Técnico de la SMGA** | Encargado de la carga de datos de campo, monitoreo ambiental (Aire, Agua, Residuos, etc.) y realización de inspecciones industriales. |

---

## 2. ACCESO Y SEGURIDAD DEL SISTEMA

### 2.1 Requisitos Previos
Antes de iniciar sesión, asegúrese de cumplir con lo siguiente:
* Contar con un navegador actualizado (Google Chrome, Mozilla Firefox o Microsoft Edge).
* Tener instalado y ejecutándose el software de Firma Digital de la ADSIB en su computadora (obligatorio para Técnicos y Administradores).
* Poseer sus credenciales institucionales (usuario y contraseña) proporcionadas por el Administrador del SMIA.

### 2.2 Inicio de Sesión
1. Ingrese a la URL institucional: `https://smia.gob.bo`
2. En la pantalla de login, ingrese su **Usuario** y **Contraseña**.
3. Haga clic en el botón **"Ingresar"**.

> **Punto de Atención (UCD):** Tras 3 intentos fallidos, el sistema bloqueará automáticamente su cuenta por 30 minutos (RF-04).

---

## 3. MATRIZ DE PERMISOS Y ROLES (HU-03 / RF-40)

El SMIA aplica un Control de Acceso Basado en Roles (RBAC) para garantizar que cada usuario solo interactúe con la información de su competencia, evitando modificaciones accidentales o no autorizadas.

| Rol del Usuario | Módulos Accesibles | Acciones Permitidas | Restricciones Críticas |
| --- | --- | --- | --- |
| **Administrador** | Todos los módulos (Visión 360°) | Crear/Editar usuarios, asignar roles, generar KPIs globales (HU-37), consultar logs de auditoría. | No puede eliminar registros históricos validados (solo inactivarlos). |
| **Técnico SMGA** | Solo el módulo de su unidad técnica (Ej: Solo "Aire" o solo "Industrias"). | Registrar datos de campo, adjuntar evidencias, firmar digitalmente inspecciones, consultar datos de su área. | No puede gestionar usuarios, no puede editar datos de otras unidades técnicas, no puede borrar registros. |
| **Ciudadano** | Portal Público (Sin login) | Visualizar indicadores, consultar estado de denuncias. | No tiene permisos de escritura (Insert/Update/Delete). |

---

## 4. GUÍA DE PROCEDIMIENTOS POR ROL

### 4.1 PROCEDIMIENTO A: ROL ADMINISTRADOR
El objetivo es generar el informe que integra los indicadores clave de las 7 áreas ambientales (Aire, Agua, Residuos, CRTV, Ruido, Industrias y AOPs) para la toma de decisiones directivas.

**Pasos a seguir:**
1. Inicie sesión con su cuenta de Administrador.
2. En el menú lateral izquierdo, haga clic en **"Reportes y KPIs"**.
3. Seleccione la opción **"Generar Informe Anual del Estado del Ambiente"**.
4. En el formulario emergente, configure los filtros:
   * **Periodo:** Seleccione el año o rango de fechas (Ej: Enero 2026 - Diciembre 2026).
   * **Módulos:** Marque las casillas de las 7 áreas ambientales a incluir.
5. Haga clic en el botón **"Previsualizar Reporte"**. El sistema procesará la información en menos de 10 segundos.
6. Revise la previsualización. Si es correcta, haga clic en **"Descargar PDF con Firma Digital"**.
7. El sistema le solicitará su PIN de la ADSIB. Ingréselo para sellar el documento.
8. El archivo descargado incluirá automáticamente: Logo del GAMLP, folio único, código QR de integridad y sello de tiempo.

> **Punto de Atención (UCD):** Si el sistema muestra un error de **"Datos incompletos"**, verifique que todos los técnicos hayan cerrado sus registros del periodo seleccionado antes de generar el informe final.

### 4.2 PROCEDIMIENTO B: ROL TÉCNICO SMGA
El objetivo es registrar una inspección de campo (Ej: Control a Unidad Industrial) garantizando la inmutabilidad de los datos y la validez legal mediante la firma digital.

**Pasos a seguir:**
1. Inicie sesión con su cuenta de Técnico.
2. En el menú lateral, seleccione su módulo asignado (Ej: **"Control a Unidades Industriales"**).
3. Haga clic en el botón verde **"Nueva Inspección"**.
4. Complete el formulario digital:
   * **Datos del Establecimiento:** Seleccione la empresa del desplegable (sincronizado con i-Gob).
   * **Hallazgos:** Marque las casillas de verificación correspondientes a las observaciones.
   * **Evidencia Fotográfica:** Haga clic en **"Adjuntar Foto"**. El sistema extraerá automáticamente la geolocalización (GPS) y la fecha de la imagen.
5. Haga clic en el botón **"Firmar y Guardar Registro"**.
6. Ingrese su PIN de la ADSIB cuando el sistema lo solicite.
7. El sistema mostrará un mensaje de éxito: **"Registro guardado e inmutable. Folio: SMIA-2026-XXXX"**.

> **Punto de Atención (UCD):** El botón **"Guardar"** permanecerá deshabilitado (gris) hasta que el proceso de firma digital se complete exitosamente. Esto evita que se guarden inspecciones sin validez legal por error humano.

---

## 5. RESOLUCIÓN DE PROBLEMAS COMUNES (TROUBLESHOOTING)

| Síntoma / Problema | Causa Probable | Solución Paso a Paso |
| --- | --- | --- |
| **"No se detecta el dispositivo de firma digital"** | El software de la ADSIB no está ejecutándose o el token USB está desconectado. | 1. Conecte el token USB.<br>2. Abra el programa "Firma Digital" en su PC.<br>3. Refresque la página del SMIA (F5) e intente nuevamente. |
| **"Sesión Expirada"** al guardar un formulario largo | Inactividad superior a 30 minutos por seguridad (JWT). | El sistema guarda automáticamente un borrador local. Vuelva a iniciar sesión; el sistema le preguntará si desea **"Recuperar borrador"**. |
| **No puedo ver el módulo de "Residuos"** | Su rol de usuario no tiene asignada esa unidad técnica. | Contacte al Administrador del Sistema para que verifique su asignación de unidad técnica en la configuración de su perfil (RF-40). |
| **El mapa GIS tarda en cargar** | Conexión a internet inestable o caché del navegador lleno. | Presione **Ctrl + F5** para limpiar la caché. Si persiste, reporte el incidente al soporte técnico de la DTI. |

---

## 6. GLOSARIO DE TÉRMINOS PARA EL USUARIO

| Término | Definición |
| --- | --- |
| **ADSIB** | Autoridad de Fiscalización y Control de Pensiones y Seguros. Entidad que emite la Firma Digital con validez legal en Bolivia. |
| **Folio Único** | Código alfanumérico generado automáticamente por el SMIA para cada registro, garantizando su trazabilidad. |
| **ICA** | Índice de Calidad del Aire. Indicador semaforizado (Verde a Púrpura) que resume la contaminación atmosférica. |
| **Inmutable** | Dato que, una vez firmado y guardado, no puede ser alterado ni borrado, garantizando la transparencia auditora. |
| **KPI** (Key Performance Indicator) | Indicador Clave de Desempeño. Métrica resumida que permite a la dirección evaluar el estado ambiental de un periodo. |

## 7. DIAGRAMA DE FLUJO DE TRABAJO

![](../Diagramas/Flujodetrabajo.jpg)

Este diagrama de actividad UML representa un flujo de trabajo de administración de software dividido en tres carriles: Interfaz de Usuario, Lógica de Aplicación y Seguridad y Auditoría. El proceso comienza con el inicio de sesión del usuario, donde se validan las credenciales; si son inválidas, se procede a la validación de rol, mientras que si son correctas, el usuario accede a la entrada de datos en la lógica de aplicación. Posteriormente, se realiza la captura de firma digital y, upon éxito, se envía el documento. Este flujo desencadena una verificación de control de acceso en el carril de seguridad; si hay una falla en esta verificación, se genera un registro de auditoría antes de finalizar el proceso. El diagrama ilustra cómo las diferentes capas del sistema (interfaz, lógica y seguridad) trabajan de manera coordinada para garantizar un proceso administrativo seguro, trazable y auditado.