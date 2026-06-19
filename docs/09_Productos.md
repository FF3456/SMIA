# Productos del Proyecto (P1-P6) · SMIA — GAMLP

**UNIVERSIDAD ADVENTISTA DE BOLIVIA**
Facultad de Ingeniería · Carrera de Ingeniería de Sistemas
Materia: Gerencia de Proyectos Informáticos

## PRODUCTOS DEL PROYECTO
**Sistema Municipal de Información Ambiental (SMIA)**
Entregables contractuales conforme al TDR y a la normativa TIC del GAMLP

**Equipo del proyecto — Grupo 6**

| Integrante | Rol principal · rol de apoyo |
| --- | --- |
| Fidel Jairo Flores Arratia | Gerente de Proyecto (PM) · Desarrollo backend |
| Jairo Mijael Córdova Torrico | Analista de Sistemas · Casos de uso e historias de usuario |
| Cristhian Cepeda Herbas | Arquitecto / Administrador de Datos (DBA) · Backend |
| Mijael Vega Orellana | Coordinador Técnico (Scrum Master) · DevOps e infraestructura |
| Yamil Ramos Huanca | Desarrollador Frontend · Visor GIS |
| Luis Lazo Bustamante | Desarrollador Backend · Documentación y configuración |
| Leonardo Radek Condori Yucra | Ingeniero de Calidad (QA Engineer) |

**Datos del proyecto**

| Campo | Detalle |
| --- | --- |
| Cliente | Secretaría Municipal de Gestión Ambiental (SMGA) — GAMLP |
| Patrocinador | ASDI — Agencia Sueca de Cooperación Internacional |
| Modalidad | Consultoría por producto · precio fijo |
| Valor del contrato | Bs. 208.800,00 |
| Plazo | 90 días calendario — día 1: 20-mar-2026 · día 90: 17-jun-2026 |
| Metodología | RAD apoyada en Scrum (sprints de 2 semanas) |
| Tamaño del proyecto | 172 Story Points · 41 historias de usuario |

Cochabamba, Bolivia — Gestión 2026

## Version History
Este documento es un artefacto vivo. A continuación, se detalla la evolución de los productos del Proyecto SMIA, reflejando la maduración de la estrategia técnica, financiera y metodológica.

| Version | Approved By | Revision Date | Description of Change | Author |
| --- | --- | --- | --- | --- |
| v0.1 | Equipo | 15/02/2026 | Borrador inicial: Identificación de stakeholders y listado preliminar de RF/RNF. | Equipo |
| v1.0 | F. Flores / M. Orellana | 19/03/2026 | Versión Base: Estructura del plan alineada al TDR. Definición de cronograma de 90 días y presupuesto inicial de Bs. 208.800,00. | Equipo |
| v1.5 | F. Flores | 10/04/2026 | Ajuste de Alcance: Aplicación de la Cláusula Zero-Sum. Exclusión de hardware físico y apps nativas para proteger la viabilidad financiera. | Equipo |
| v2.0 | Equipo Grupo 6 | 25/04/2026 | Integración Metodológica: Inclusión de métricas de Story Points para estimación funcional. Alineación con PMBOK 8va Ed. y principios de Ricardo Vargas. | Equipo |
| v2.5 | M. Orellana | 15/05/2026 | Optimización Financiera: Reestructuración de roles (participación parcial de especialistas) y uso de stack 100% Open Source. Logro de optimización presupuestaria de Bs. 2.400,00. | Equipo |
| v3.0 | F. Flores | 05/06/2026 | Consolidacion de Plan de gestión del proyecto: Consolidación de diagramas visuales (Gantt, CPM, E-R), validación de KPIs de valor y revisión de estilo formal. | Equipo |
| v3.5 | F. Flores | 05/06/2026 | Versión Final para Entrega: Consolidación de diagramas visuales (Clases, Estado, Comunicación, Arquitectura), integración de los 6 productos finales. | Equipo |

El presente Plan de Gestión de Proyecto ha sido revisado y aprobado por los miembros del equipo y los representantes institucionales, autorizando su ejecución bajo los lineamientos aquí descritos.

| Nombre y Cargo | Firma | Fecha |
| --- | --- | --- |
| Ing. Fidel J. Flores Arratia <br>Gerente de Proyecto | _________________________ | / /2026 |
| Lic. Mijael V. Orellana <br>Scrum Master | _________________________ | / /2026 |
| Representante SMGA <br>Cliente Institucional | _________________________ | / /2026 |

---

# PRODUCTO 1
## Plan de Trabajo Consensuado con el GAMLP
**¿Cómo se gestionará el proyecto?** Gestión de alcance, tiempo, costo, calidad, riesgos y comunicaciones.

| Pregunta que responde | ¿Cómo se gestionará el proyecto? |
| --- | --- |
| Informe | Informe 1 |
| Responsable | Gerente de Proyecto |
| Límite | Día 40 · 28-abr-2026 |

### 1. Resumen ejecutivo
El Sistema Municipal de Información Ambiental (SMIA) es una plataforma web centralizada, georreferenciada e interoperable que unifica los siete dominios ambientales del GAMLP, automatiza los reportes regulatorios y publica indicadores a la ciudadanía. Este Producto 1 define cómo se gestiona el proyecto: alcance, tiempo, costo, calidad, riesgos y comunicaciones, bajo dos restricciones fijas —90 días calendario y Bs. 208.800,00— y con el alcance como variable priorizada por valor.
El tamaño del producto se estima en 172 Story Points sobre 41 historias de usuario, entregados en cinco sprints de desarrollo (días 1–70), un buffer de proyecto (71–80) y una fase de capacitación (81–90). El costo de ejecución es de Bs. 192.857,85 y la utilidad de Bs. 15.942,15 (7,64 %).

### 2. Introducción y antecedentes
La Secretaría Municipal de Gestión Ambiental (SMGA) administra la información de siete unidades en sistemas aislados. La consolidación del Informe Anual del Estado del Ambiente es manual y lenta, y no existe interoperabilidad con el sistema nacional SIGIR, lo que obliga a recapturar datos. Con apoyo de ASDI, el GAMLP contrata el desarrollo del SMIA para centralizar, georreferenciar y difundir esa información y cumplir las leyes 1333 y 755.

### 3. Objetivos
**Objetivo general**
Diseñar, desarrollar e implementar el SMIA como plataforma web interoperable, segura y georreferenciada que integre, gestione y difunda la información ambiental del GAMLP, dentro de los 90 días y del presupuesto contractual.

**Objetivos específicos**
1. Migrar y consolidar al menos cinco años de datos históricos en una base con soporte geoespacial.
2. Desarrollar los siete módulos ambientales con captura validada, visor GIS y reportes con firma ADSIB.
3. Integrar el sistema con SIGIR, Red MONICA, Línea 155 e i-Gob mediante servicios REST seguros.
4. Capacitar al personal del GAMLP y entregar la documentación conforme a la normativa TIC 337.

#### 3.1. Supuestos y restricciones
**Supuestos**
1. El GAMLP entrega accesos, credenciales y datos históricos dentro de los primeros 10 días.
2. La DTI provee el entorno de producción (datacenter o autorización cloud) según el diagnóstico del Producto 3.
3. Las APIs de SIGIR, Red MONICA y Línea 155 están disponibles y documentadas para la integración.

**Restricciones**
4. Plazo improrrogable de 90 días calendario y presupuesto fijo de Bs. 208.800,00.
5. Stack de código abierto; propiedad intelectual del GAMLP; cumplimiento de la NB 62011, Ley 1333 y Ley 755.

### 4. Enfoque ágil y gobernanza
#### 4.1 Visión del producto
Para la SMGA y la ciudadanía de La Paz, el SMIA es la plataforma única de información ambiental que reemplaza los silos por un sistema georreferenciado, interoperable y transparente, capaz de generar reportes regulatorios en horas en lugar de semanas.

#### 4.2 Hoja de ruta del producto (roadmap)
| Release / fase | Foco | Resultado |
| --- | --- | --- |
| Release 1 (S1–S2) | Seguridad + núcleo ambiental + GIS base | Captura validada y visor inicial |
| Release 2 (S3–S4) | Módulos restantes + interoperabilidad + reportes | SIGIR/155 y reportes firmados |
| Release 3 (S5 + buffer) | Integración, QA y estabilización | Sistema desplegado y aceptado |
| Cierre (P6) | Capacitación y transferencia | Operación autónoma del GAMLP |

#### 4.3 Plan de releases
El release se planifica en 320 horas de esfuerzo de funcionalidad agrupadas en cuatro grandes features (módulos ambientales, visor GIS, integración de APIs y portal/reportes), seguidas semana a semana mediante el burndown de la sección 9.

#### 4.4 Planificación de sprints
Cinco sprints de dos semanas. Cada sprint inicia con planning (selección del backlog por velocidad), incluye daily de 15 min y cierra con review (demo a la SMGA) y retrospectiva. La velocidad objetivo es ≈ 34 SP/sprint.

#### 4.5 Análisis de interesados
| Interesado | Influencia / interés | Estrategia de gestión |
| --- | --- | --- |
| SMGA (GAMLP) | Alta / Alto | Gestionar de cerca; revisiones quincenales |
| DTI (GAMLP) | Alta / Medio | Mantener satisfecho; coordinar infraestructura |
| ASDI | Media / Alto | Informar de avance e hitos |
| Ciudadanía | Baja / Alto | Informar mediante el portal público |
| Equipo (Grupo 6) | Alta / Alto | Comunicación diaria; backlog compartido |

#### 4.6 Enfoque de gestión de cambios
Regla de compensación (zero-sum): todo cambio se admite retirando del backlog secundario una tarea equivalente, manteniendo fecha y presupuesto. Niveles: menor (SM, 24 h), mayor (PM+SMGA, 48 h) y crítico (Comité, compensación obligatoria).

### 5. Alcance
**Incluido**
1. Los seis productos contractuales y los siete módulos ambientales (Aire, Agua, Residuos, CRTV, Ruido, Industrias, AOP).
2. Seguridad (autenticación, RBAC, auditoría), visor GIS, motor de reportes, interoperabilidad y migración histórica.
3. Despliegue en el entorno definido por el diagnóstico (Producto 3) y capacitación al personal.

**No incluido**
4. Hardware y sensores físicos, apps móviles nativas, digitalización de archivos físicos.
5. Limpieza exhaustiva de datos históricos (validación por muestreo) y mantenimiento posterior al día 90.

#### 5.1 Priorización MoSCoW
| Categoría | RF representativos | Criterio |
| --- | --- | --- |
| Must (≈85 %) | RF-01.. 04, 06.. 18, 23, 36.. 41 | Seguridad, 7 módulos, interoperabilidad SIGIR, reportes y auditoría: imprescindibles o de ley. |
| Should (≈10 %) | RF-05, 19, 26, 31 | Admiten una primera versión simplificada. |
| Could (≈5 %) | RF-34, 35 | Solo con holgura del buffer. |
| Won't | — | Apps nativas, mantenimiento posterior, sensores físicos. |

#### 5.2 Tamaño del software (Story Points)
La gestión del alcance se cuantifica en puntos de historia (Story Points, SP): una medida relativa del esfuerzo que combina complejidad, volumen e incertidumbre. Se usa la sucesión de Fibonacci {1,2,3,5,8,13,20}; los saltos crecientes reflejan la mayor incertidumbre de las historias grandes. No se usan puntos COSMIC.

**Línea base de referencia**
| Valor | Historia de referencia |
| --- | --- |
| 1 SP | Tarea trivial: un campo extra, un cambio de estilo, un endpoint de lectura simple. |
| 3 SP | CRUD con validaciones o pantalla estándar con reglas básicas. |
| 5 SP | Lógica de negocio media: autenticación JWT, formulario complejo, capa GIS. |
| 8 SP | Módulo con reglas normativas y cálculos (Aire/NB 62011, Residuos/Ley 755, reportes). |
| 13 SP | Componente complejo y riesgoso: visor GIS interactivo o integración SIGIR bidireccional. |

**Desglose por historia de usuario (41 HU)**
| RF / HU | Historia de usuario | Prioridad | SP | Sprint |
| --- | --- | --- | --- | --- |
| RF-01 | Autenticación OAuth2/JWT | Must | 5 | S1 |
| RF-02 | CRUD de usuarios | Must | 2 | S1 |
| RF-03 | Roles RBAC (Admin/Técnico/Ciudadano) | Must | 3 | S1 |
| RF-04 | Bloqueo tras 3 intentos fallidos | Must | 1 | S1 |
| RF-06 | Gestión integrada de módulos (validación, persistencia, folios) | Must | 5 | S1 |
| RF-40 | Seguridad base y control de sesión | Must | 3 | S1 |
| RF-41 | Log de auditoría inmutable | Must | 5 | S1 |
| RF-07 | Aire/Red MONICA: gases y PM, promedios NB 62011 | Must | 8 | S2 |
| RF-08 | Calidad de agua: clasificación Ley 1333 | Must | 5 | S2 |
| RF-14 | Visor GIS interactivo (capas, zoom/pan) | Must | 13 | S2 |
| RF-15 | Capa Aire en mapa (semáforo ICA horario) | Must | 3 | S2 |
| RF-20 | Interoperabilidad de ingesta Red MONICA | Must | 3 | S2 |
| RF-10 | CRTV parque automotor: emisiones por placa | Must | 5 | S2 |
| RF-09 | Residuos GIR: manifiestos, pesaje, Ley 755 | Must | 8 | S3 |
| RF-11 | Monitoreo acústico: decibelios e isófonas | Must | 5 | S3 |
| RF-16 | Capas Residuos e Industrias en el visor | Must | 3 | S3 |
| RF-17 | Capa de monitoreo acústico en el visor | Must | 2 | S3 |
| RF-23 | Sincronización SIGIR bidireccional | Must | 13 | S3 |
| RF-36 | Validación de códigos Ley 755 / SIGIR | Must | 3 | S3 |
| RF-12 | Control industrial: efluentes, RAI, firma ADSIB | Must | 5 | S4 |
| RF-13 | AOP: licencias, PASA, alertas de vencimiento | Must | 5 | S4 |
| RF-18 | Reportes PDF/Excel con firma ADSIB, folio y QR | Must | 8 | S4 |
| RF-05 | Acceso ciudadano sin login + registro opcional | Should | 3 | S4 |
| RF-19 | Portal ciudadano de indicadores | Should | 5 | S4 |
| RF-29 | Recepción y registro de denuncias | Must | 3 | S4 |
| RF-30 | Denuncias Línea 155 (<2 min, georreferenciadas) | Must | 5 | S4 |
| RF-31 | Flujo de estados de denuncia | Should | 3 | S4 |
| RF-21 | Validación de esquemas de ingesta | Must | 2 | S5 |
| RF-22 | Alertas y notificaciones (patrón Observer) | Must | 5 | S5 |
| RF-24 | Confirmación de recepción de manifiestos | Must | 2 | S5 |
| RF-25 | Reintentos y cola de sincronización | Must | 3 | S5 |
| RF-26 | Log de errores de integración | Should | 2 | S5 |
| RF-27 | Interoperabilidad SNIA / i-Gob | Must | 5 | S5 |
| RF-28 | Exportación GeoJSON a sistemas externos | Must | 3 | S5 |
| RF-32 | Proyección WGS84 y precisión geoespacial | Must | 3 | S5 |
| RF-33 | Sincronización de capas externas | Must | 3 | S5 |
| RF-37 | Reportes consolidados de los 7 módulos | Must | 3 | S5 |
| RF-38 | Firma digital en reportes | Must | 2 | S5 |
| RF-39 | Reporte de inspecciones CRTV | Must | 2 | S5 |
| RF-34 | Sincronización de clausuras | Could | 3 | S5 |
| RF-35 | Notificaciones avanzadas al ciudadano | Could | 2 | S5 |

Tamaño total del software: 172 Story Points sobre 41 historias de usuario.

**Velocidad y traducción a cronograma**
Con siete personas y una velocidad objetivo de ≈ 34 SP/sprint, los 172 SP se completan en cinco sprints. El Sprint 1 se planifica más liviano (24 SP) por la curva de aprendizaje (entornos, CI/CD, datos de la Red MONICA).

| Sprint | HU | SP | Foco |
| --- | --- | --- | --- |
| Sprint 1 | 7 | 24 | Cimientos y seguridad (curva de aprendizaje) |
| Sprint 2 | 6 | 37 | Núcleo ambiental y visor GIS |
| Sprint 3 | 6 | 34 | Módulos e interoperabilidad SIGIR |
| Sprint 4 | 8 | 37 | Cierre funcional y reportes |
| Sprint 5 | 14 | 40 | Integración, interoperabilidad y QA |
| Total | 41 | 172 | ≈ 34 SP/sprint |

### 6. Metodología
Gestión híbrida: RAD para prototipado rápido validado con la SMGA, Scrum adaptado para la cadencia de sprints, y control predictivo (CPM/CCPM) para los hitos contractuales. El buffer de cadena crítica absorbe la variabilidad sin mover la fecha final.

### 7. Organización del proyecto
#### 7.1 Organigrama
```
SMGA / Supervisión (GAMLP)
    │
    ── Gerente de Proyecto (Fidel Flores)
            ├── Coord.Tec (Mijael)
            ├── Analista (Jairo)
            ├── Arq.Datos (Cristhian)
            ├── QA (Leonardo)
            ├── Frontend/GIS (Yamil)
            └── Backend (Luis)
```

#### 7.2 Roles del equipo Scrum
| Integrante | Rol | Responsabilidad central |
| --- | --- | --- |
| Fidel J. Flores Arratia | Gerente de Proyecto / Product Owner | Planificación, backlog, control y relación con el cliente. |
| Mijael Vega Orellana | Scrum Master / DevOps | Facilitación, CI/CD, Docker, despliegue. |
| Jairo M. Córdova Torrico | Analista de Sistemas | Casos de uso, HU y criterios de aceptación. |
| Cristhian Cepeda Herbas | Arquitecto de Datos (DBA) | Modelo PostGIS, diccionario, migración. |
| Yamil Ramos Huanca | Frontend / GIS | Angular (MVVM) y visor GIS. |
| Luis Lazo Bustamante | Backend | Microservicios Spring Boot, APIs REST. |
| Leonardo Radek Condori Yucra | QA | Pruebas, cobertura JaCoCo, SonarQube. |

#### 7.3 Matriz RACI
R: responsable · A: aprueba (único) · C: consultado · I: informado.
| Actividad / entregable | ASDI | SMGA | PM | SM | Equipo | Usuarios | DTI |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Acta de constitución | A | R | R | I | I | I | I |
| Requerimientos (RF/RNF) | I | A | R | C | R | C | I |
| Diseño de BD PostGIS | I | C | A | I | R | C | C |
| Módulos ambientales | I | C | A | R | R | C | I |
| Integración GIS y APIs | I | C | A | R | R | I | C |
| Pruebas y QA | I | I | A | C | R | I | I |
| Sprint reviews | I | A | R | R | R | C | I |
| Informes TDR (1,2,3) | A | R | R | I | I | I | I |
| Despliegue a producción | I | A | R | R | R | I | C |
| Capacitación / transferencia | I | A | R | R | R | R | I |
| Cierre y acta final | A | R | R | I | I | I | I |

#### 7.4 Calendario de recursos
Capacidad: 7 personas × 61 días hábiles × 8 h = 3.416 h. Esfuerzo facturable planificado: 2.430 h. Feriados considerados: Viernes Santo (3-abr), Día del Trabajo (1-may) y Corpus Christi (4-jun).

### 8. Estructura de desglose del trabajo (EDT/WBS)
```
SMIA
├── 1 Gestión (P1)
├── 2 Datos (P2): E-R PostGIS · diccionario · migración · respaldo
├── 3 Diagnóstico (P3): infra/red/seguridad · FODA/GAP · On-Premise vs Cloud
├── 4 Plataforma (P4): seguridad · 7 módulos · GIS/reportes · interop · CI-CD/pruebas
├── 5 Documentación (P5): visión · plan · manuales · diccionario
└── 6 Capacitación (P6): talleres · materiales · evaluación · transferencia
```

### 9. Cronograma y seguimiento
Día 1 = 20-mar-2026; día 90 = 17-jun-2026 (61 días hábiles). Cinco sprints (1–70), buffer (71–80) y capacitación (81–90).

| Hito | Fecha límite | Contenido / pago |
| --- | --- | --- |
| Informe 1 | Día 40 · 28-abr | P1+P2+P3 — 40 % (Bs. 83.520,00) |
| Informe 2 | Día 80 · 07-jun | P4+P5 — 40 % (Bs. 83.520,00) |
| Informe 3 | Día 90 · 17-jun | P6 — 20 % (Bs. 41.760,00) |

#### 9.1 Sprints, buffer y capacitación
| Sprint | Días | Foco | Entregables principales |
| --- | --- | --- | --- |
| Sprint 1 | 1–14 | Cimientos y seguridad | Acta/EDT/backlog; E-R PostGIS; seguridad (RF-01.. 04,40,41); diagnóstico |
| Sprint 2 | 15–28 | Núcleo ambiental + GIS | Aire/MONICA, Agua, CRTV; migración histórica; visor GIS base |
| Sprint 3 | 29–42 | Módulos + interoperabilidad | Residuos/SIGIR, Ruido; capas GIS; sincronización SIGIR |
| Sprint 4 | 43–56 | Cierre funcional | Industrias, AOP, denuncias/155, portal, reportes con firma ADSIB |
| Sprint 5 | 57–70 | Integración y QA | Interoperabilidad SNIA/i-Gob, auditoría, pruebas E2E, despliegue, documentación |
| Buffer | 71–80 | Estabilización | Cierre de defectos, endurecimiento, pruebas de carga y aceptación; sin desarrollo nuevo |
| Capacitación | 81–90 | Transferencia (P6) | Talleres por rol, manuales, acta de transferencia |


![DD-Despliegue](Diagramas/Cronograma.png)
Figura 1. Cronograma maestro: ruta crítica de 70 días + buffer (10) + capacitación (10) = 90 días.

#### 9.2 Ruta crítica (CPM)
| Act. | Actividad | Duración | Predec. | Holgura |
| --- | --- | --- | --- | --- |
| A1 | Cimientos, seguridad y datos (S1) | 14 d | — | 0 |
| A2 | Núcleo ambiental y GIS (S2) | 14 d | A1 | 0 |
| A3 | Módulos e interoperabilidad (S3) | 14 d | A2 | 0 |
| A4 | Cierre funcional (S4) | 14 d | A3 | 0 |
| A5 | Integración, QA y despliegue (S5) | 14 d | A4 | 0 |
| A6 | Capacitación (P6) | 10 d | A5+buffer | 0 |

#### 9.3 Seguimiento por burndown (release)

![](Diagramas/ReleaseBurndown.png)
El avance del release se sigue semana a semana comparando el esfuerzo restante real con la línea ideal. El repunte de las semanas 6–8 corresponde al riesgo materializado en la integración con SIGIR/MONICA, absorbido por el buffer.
Figura 2. Release burndown del SMIA (320 h, 8 semanas): ideal vs. esfuerzo restante real.

### 10. Gestión de riesgos
El registro prioriza los riesgos por exposición (probabilidad × impacto) y los vincula a la reserva de contingencia y al buffer de proyecto.
| # | Riesgo | Prob. | Impacto | Respuesta |
| --- | --- | --- | --- | --- |
| R1 | Retraso del GAMLP en accesos, credenciales o datos históricos | Alta | Alto | Cláusula de suspensión día por día; spikes tempranos; escalamiento al supervisor |
| R2 | Interoperabilidad SIGIR/MONICA con APIs no documentadas | Media | Alto | Pruebas de concepto en Sprints 1–2; contratos de API antes de integrar |
| R3 | Volumen y calidad de los datos a migrar | Media | Medio | ETL incremental con validación por muestreo; limpieza exhaustiva excluida |
| R4 | Rendimiento del visor GIS con capas pesadas | Media | Medio | Pruebas de carga continuas; teselado y caché desde el Sprint 4 |
| R5 | Penalización por retraso en informes | Baja | Alto | Entregas internas anticipadas (días 28 y 70); buffer de proyecto |
| R6 | Indisponibilidad parcial de un integrante | Media | Medio | Rol de apoyo cruzado; documentación continua; backlog repriorizable |
| R7 | Fuga de credenciales (secrets en repos) | Baja | Alto | Externalización a .env en .gitignore; GitHub Secrets; despliegue por clave SSH |
| R8 | Riesgo cambiario sobre ítems en USD | Baja | Bajo | Exposición USD ≈ 1,4 % del contrato; impacto máximo Bs. 1.545 |

### 11. Gestión de calidad
La calidad se gestiona sobre los requisitos no funcionales y se asegura con prácticas DevOps. El QA participa desde el Sprint 1, no al final.
#### 11.1 Atributos de calidad (RNF)
| Atributo | Métrica de éxito | RNF |
| --- | --- | --- |
| Seguridad | HTTPS/TLS 1.3, Bcrypt y MFA para roles administrativos | RNF-01 |
| Rendimiento | Mapas con 10k registros < 3 s; consultas < 2 s | RNF-02, 10 |
| Disponibilidad | Uptime ≥ 99,5 % mensual | RNF-04 |
| Escalabilidad | 500 usuarios concurrentes y 100k registros | RNF-07 |
| Accesibilidad | WCAG 2.1 AA; contraste ≥ 4,5:1 | RNF-08 |
| Tecnología | Stack 100 % código abierto | RNF-09 |
| Trazabilidad | Log del 100 % de acciones; integridad garantizada | RNF-11, 12 |

#### 11.2 Estrategia de pruebas y prácticas DevOps
1. Pruebas unitarias con cobertura JaCoCo ≥ 80 % y quality gate de SonarQube (community 10) sin vulnerabilidades críticas antes de fusionar.
2. Pruebas de integración por sprint, de sistema y aceptación con la SMGA, de rendimiento (GIS < 3 s) y de regresión automatizadas.
3. Pipeline CI/CD en GitHub Actions (mvn clean verify → SonarQube → build de imagen → push a GHCR → despliegue por SSH) con versiones de acciones fijadas a tags inmutables.
4. Entornos Dev/QA/Producción segregados; contenedores Docker reproducibles con multi-stage build.

### 12. Gestión de comunicaciones
| Comunicación | Frecuencia | Participantes | Medio / formato |
| --- | --- | --- | --- |
| Daily stand-up | Diaria (15 min) | Equipo | Tablero Kanban |
| Revisión de sprint | Quincenal | Equipo + SMGA | Demostración con datos reales |
| Retrospectiva | Quincenal | Equipo | Acta de mejoras |
| Informe de avance | Quincenal | PM → supervisor | Reporte de estado + fever chart |
| Entrega de informes | Días 28/40, 70/80, 90 | PM → SMGA | Impreso + digital |
| Comité de cambios | Por evento | PM, SMGA, ASDI | Solicitud y registro de cambio |

Repositorio versionado (Git) y carpeta institucional con estructura por producto (P1–P6). Todo entregable contractual existe en versión digital e impresa, con folio y control de versiones.

### 13. Gestión de cambios
Procedimiento de tres niveles con regla de compensación (ver 4.6). Todo cambio se registra con su impacto en alcance, tiempo y costo, y su aprobación según nivel.

### 14. Presupuesto
Contrato a precio fijo por producto: la consultora factura Bs. 208.800,00 íntegros (40 %/40 %/20 %). El presupuesto se arma de abajo hacia arriba, por actividad, con Horas × Tarifa; la diferencia entre el costo de ejecución y el contrato es la utilidad de la consultora. Tipo de cambio base Bs. 6,96/USD; escenario paralelo Bs. 10,66/USD para los ítems en dólares.

#### 14.1 Recursos humanos por actividad (Horas × Tarifa)
Capacidad del equipo: 7 personas × 61 días hábiles × 8 h = 3.416 h. El esfuerzo facturable planificado es de 2.430 h, coherente con la participación parcial de los roles especializados y con el buffer.
| Actividad | Horas | Bs/h | Subtotal (Bs.) |
| --- | --- | --- | --- |
| Gestión de proyecto y coordinación | 345 | 75 | 25.875,00 |
| Análisis de requerimientos y trazabilidad | 215 | 65 | 13.975,00 |
| Diseño de solución y arquitectura | 180 | 70 | 12.600,00 |
| Modelado y administración de BD (PostGIS, ETL) | 235 | 68 | 15.980,00 |
| Desarrollo backend (microservicios Spring Boot, REST, seguridad) | 440 | 66 | 29.040,00 |
| Desarrollo frontend y visor GIS (Angular) | 355 | 63 | 22.365,00 |
| Aseguramiento de calidad (QA, desde Sprint 1) | 235 | 56 | 13.160,00 |
| DevOps, CI/CD (GitHub Actions, Docker) e infraestructura | 175 | 68 | 11.900,00 |
| Documentación técnica (normativa TIC) | 110 | 50 | 5.500,00 |
| Preparación y ejecución de capacitación | 140 | 66 | 9.240,00 |
| Subtotal recursos humanos | 2.430 | | 159.635,00 |

#### 14.2 Ítems en dólares — escenario oficial vs paralelo
| Ítem | USD | Bs. @6,96 | Bs. @10,66 |
| --- | --- | --- | --- |
| VPS aplicación + BD (3 meses) | 82,50 | 574,20 | 879,45 |
| Almacenamiento y respaldos geo (3 meses) | 65,70 | 457,27 | 700,36 |
| Servidor GIS / teselas de mapas (3 meses) | 25,20 | 175,39 | 268,63 |
| Tráfico de red y certificados TLS (3 meses) | 20,25 | 140,94 | 215,87 |
| Dominio y DNS gestionado (3 meses) | 12,30 | 85,61 | 131,12 |
| GitHub Team CI/CD (5 usuarios, 3 meses) | 96,00 | 668,16 | 1.023,36 |
| Monitoreo y alertas (3 meses) | 27,00 | 187,92 | 287,82 |
| Respaldos cifrados (3 meses) | 88,50 | 615,96 | 943,41 |
| Subtotal ítems USD | 417,45 | 2.905,45 | 4.450,02 |

La exposición en dólares es de apenas el 1,4 % del contrato; un salto al tipo paralelo encarece estos ítems en Bs. 1.544,57, absorbidos por la utilidad sin tocar el alcance.

#### 14.3 Consolidación (escenario oficial)
| Componente | % | Monto (Bs.) |
| --- | --- | --- |
| Recursos humanos | 76,45 % | 159.635,00 |
| Infraestructura y herramientas USD @6,96 | 1,39 % | 2.905,45 |
| Certificado de firma digital ADSIB | 0,42 % | 870,00 |
| Materiales e impresión (normativa TIC) | 1,05 % | 2.189,50 |
| Capacitación (no personal) | 1,41 % | 2.950,00 |
| Costo directo | 80,72 % | 168.549,95 |
| Gastos administrativos (indirecto) | 4,01 % | 8.380,00 |
| Subtotal de costos | 84,74 % | 176.929,95 |
| Impuestos (IT 3 % + provisión IUE) | 3,59 % | 7.500,40 |
| Reserva de contingencia (5 % del directo) | 4,04 % | 8.427,50 |
| Costo total de ejecución | 92,36 % | 192.857,85 |
| Utilidad de la consultora | 7,64 % | 15.942,15 |
| VALOR DEL CONTRATO | 100,00 % | 208.800,00 |

40 % al día 40 · 40 % al día 80 · 20 % al día 90. La consultora autofinancia los primeros ~40 días con capital de trabajo; por eso conviene entregar los informes en las fechas internas (días 28 y 70).

### 15. Definición de Terminado (DoD)
1. Código: en Git (Git Flow), cobertura ≥ 80 %, quality gate SonarQube verde, revisado por pares, desplegado en QA.
2. Historia: criterios de aceptación validados por la SMGA y demostración con datos reales.
3. Entregable: 100 % de criterios, validación firmada, documentación digital e impresa, sin observaciones.

### 16. Entregables y criterios de aceptación
Cada producto se acepta cuando cumple el 100 % de sus criterios, es validado por la SMGA sin observaciones y se entrega en versión digital e impresa, con folio y control de versiones.
| Producto | Entregable | Criterio de aceptación |
| --- | --- | --- |
| P1 | Plan de trabajo | Cubre alcance/tamaño, tiempo, costo, calidad, riesgos y comunicaciones; validado por la SMGA. |
| P2 | Diseño de BD en SGBD | Modelo normalizado 3FN, PostGIS, diccionario y respaldo; implementado y verificado. |
| P3 | Diagnóstico tecnológico | Diagnóstico, FODA, GAP y recomendación de despliegue justificada. |
| P4 | Plataforma | Los 41 RF verificados; cobertura ≥ 80 %; quality gate verde; desplegado en el entorno acordado. |
| P5 | Documentación | Los 8 documentos de la normativa TIC completos y coherentes con el sistema entregado. |
| P6 | Capacitación | ≥ 80 % de aprobación; acta de transferencia firmada; propiedad intelectual cedida al GAMLP. |

### 17. Firmas de autorización
| Por la consultora | Por el GAMLP (SMGA) |
| --- | --- |
| Fidel Jairo Flores Arratia <br>Gerente de Proyecto | Supervisor designado SMGA |

---

# PRODUCTO 2
## Diseño de Base de Datos e Implementación en SGBD
**¿Cómo se almacenarán los datos?** Modelo conceptual, lógico y físico en PostgreSQL/PostGIS.

| Pregunta que responde | ¿Cómo se almacenarán los datos? |
| --- | --- |
| Informe | Informe 1 |
| Responsable | Arquitecto de Datos (DBA) |
| Límite | Día 40 · 28-abr-2026 |

### 1. Introducción
#### 1.1 Propósito
Este documento describe el diseño de la base de datos del Sistema Municipal de Información Ambiental (SMIA) y su implementación en el sistema gestor PostgreSQL con la extensión geoespacial PostGIS. Constituye la referencia técnica del modelo de datos para el equipo de desarrollo, el administrador de base de datos (DBA) y el personal de mantenimiento del GAMLP.

#### 1.2 Alcance, enfoque y métodos
El diseño cubre el modelo conceptual, lógico y físico de los siete dominios ambientales y de los dominios transversales de seguridad, ciudadanía e interoperabilidad. Se aplica un enfoque relacional normalizado hasta la tercera forma normal (3FN) con soporte geoespacial, partiendo del análisis de los 41 requisitos funcionales y de la filosofía Data-Driven del sistema.

#### 1.3 Visión general del sistema
| Atributo | Detalle |
| --- | --- |
| Patrocinador | ASDI — Agencia Sueca de Cooperación Internacional |
| Nombre del sistema | Sistema Municipal de Información Ambiental (SMIA) |
| Tipo de sistema | Aplicación mayor (plataforma web georreferenciada) |
| Estado operativo | En desarrollo |
| Condiciones especiales | Interoperabilidad obligatoria con SIGIR, Red MONICA y Línea 155 |

#### 1.4 Acrónimos y abreviaturas
| Acrónimo | Significado |
| --- | --- |
| SGBD / RDBS | Sistema Gestor de Base de Datos relacional |
| DBA | Administrador de Base de Datos |
| SA | Administrador del Sistema |
| PostGIS | Extensión geoespacial de PostgreSQL |
| SRID 4326 | Sistema de referencia espacial WGS84 |
| ETL | Extracción, Transformación y Carga |
| RPO / RTO | Objetivo de punto / tiempo de recuperación |

#### 1.5 Puntos de contacto
| Rol | Nombre | Responsabilidad |
| --- | --- | --- |
| DBA / Arquitecto de Datos | Cristhian Cepeda Herbas | Diseño, integridad y rendimiento de la BD |
| Administrador del Sistema | Mijael Vega Orellana | Despliegue, respaldos y monitoreo |
| Propietario del dato (negocio) | SMGA (GAMLP) | Validación de reglas y dominios |

### 2. Visión general del sistema de base de datos
#### 2.1 Configuración del SGBD
| Parámetro | Valor |
| --- | --- |
| Motor | PostgreSQL 16 |
| Extensión geoespacial | PostGIS 3.x |
| Codificación | UTF-8 |
| Esquemas | seguridad, ambiental, gis, ciudadania, interoperabilidad, auditoria |
| Conexión | Pool gestionado por cada microservicio Spring Boot (HikariCP) |

#### 2.2 Utilitarios y software de soporte
1. psql y pgAdmin para administración; pg_dump/pg_restore para respaldo y restauración.
2. PostGIS (funciones espaciales), GeoServer para publicación de capas OGC (WMS/WFS).
3. Flyway para versionado del esquema (migraciones controladas por código).

#### 2.3 Seguridad del SGBD
Acceso por roles de base de datos diferenciados (lectura, escritura, administración), conexiones cifradas (TLS), credenciales externalizadas a variables de entorno (.env fuera del repositorio) y registro de auditoría a nivel de aplicación mediante triggers que alimentan la tabla log_auditoria.

#### 2.4 Arquitectura
**2.4.1 Arquitectura de hardware**
Base de datos en contenedor Docker (imagen postgres:16) sobre el servidor de producción del datacenter del GAMLP, con volumen persistente y réplica de respaldos a almacenamiento cloud cifrado.

**2.4.2 Arquitectura de software**
Los seis microservicios acceden a la base por su capa de repositorio (Spring Data JPA). El servicio-gis usa además PostGIS y GeoServer para las capas; el servicio-reportes consulta vistas materializadas para acelerar la generación de informes.

### 3. Decisiones de diseño
#### 3.1 Supuestos
1. Los datos históricos provienen de Excel/CSV/PDF estructurado y se migran por ETL incremental.
2. Las coordenadas se entregan o se convierten a WGS84 (SRID 4326).

#### 3.2 Problemas (issues)
1. Heterogeneidad y posible inconsistencia de los datos históricos: se valida por muestreo; la limpieza exhaustiva queda fuera de alcance.
2. Volumen de mediciones de alta frecuencia (Red MONICA): se mitiga con particionado anual.

#### 3.3 Restricciones
1. Stack de código abierto; el motor debe ser PostgreSQL/PostGIS.
2. Integridad referencial y geoespacial obligatorias; ningún registro validado se elimina (solo se inactiva).

### 4. Funciones administrativas de la base de datos
#### 4.1 Responsabilidad
El DBA (Cristhian Cepeda) es responsable del modelo, los índices, las migraciones y el rendimiento; el administrador del sistema (Mijael Vega) gestiona respaldos, monitoreo y restauraciones.

#### 4.2 Convenciones de nombres
1. Tablas en singular y minúsculas con guion bajo (snake_case): usuario, medicion, log_auditoria.
2. Claves primarias: id; claves foráneas: <entidad>_id (p. ej. estacion_id).
3. Columnas geométricas: geom; marcas temporales: <verbo>_en (creado_en, registrado_en).

#### 4.3 Identificación de la base
| Campo | Valor |
| --- | --- |
| Nombre de la base | smia |
| Esquema por defecto | public + esquemas por dominio |
| Zona horaria | America/La_Paz (UTC-4) |

#### 4.4 Sistemas que usan la base
Los seis microservicios del SMIA, el visor GIS (vía GeoServer) y los procesos ETL de migración e interoperabilidad.

#### 4.5 Relación con otras bases
Interoperabilidad por servicios REST (no acceso directo) con SIGIR (residuos), Red MONICA (aire), Línea 155 (denuncias) e i-Gob (industrias).

#### 4.6 Diseño conceptual, lógico y físico


![](Diagramas/DiagramaER.png)

**Modelo conceptual (Entidad-Relación)**
El modelo gira en torno a la entidad Medición, que generaliza las lecturas de los siete módulos y se asocia a una Estación/Punto georreferenciado, a un Usuario que la registra y a un Módulo que la clasifica. Las entidades de gestión (Manifiesto, Inspección, Control Industrial, Seguimiento AOP) comparten atributos de un supertipo Registro Ambiental. La Denuncia conecta al Ciudadano con la unidad responsable, y toda escritura genera una entrada en Log de Auditoría. Reporte y Sincronización Externa cierran el ciclo de difusión e interoperabilidad.

**Modelo lógico — tablas y cardinalidades**
| Tabla | Descripción | Cardinalidad clave |
| --- | --- | --- |
| usuario | Cuentas del sistema | N usuario — 1 rol |
| rol | Roles RBAC | 1 rol — N permisos |
| estacion | Puntos de monitoreo (PostGIS) | 1 estación — N mediciones |
| medicion | Lectura ambiental genérica | N medición — 1 módulo/estación/usuario |
| manifiesto_residuo | Manifiestos GIR (Ley 755) | N manifiesto — 1 operador |
| inspeccion_crtv | Inspecciones de parque automotor | N inspección — 1 vehículo |
| control_industrial | Efluentes/emisiones (RAI) | N control — 1 industria |
| seguimiento_aop | Licencias y PASA | N seguimiento — 1 obra/proyecto |
| denuncia | Denuncias ciudadanas | N denuncia — 1 ciudadano/estado |
| reporte | Reportes generados | N reporte — 1 usuario |
| log_auditoria | Bitácora inmutable | N log — 1 usuario |
| sync_externa | Bitácora de interoperabilidad | N sync — 1 entidad externa |

**Modelo físico (PostgreSQL + PostGIS)**
```sql
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE TABLE estacion (
  id BIGSERIAL PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  modulo_id INT NOT NULL REFERENCES modulo(id),
  geom geometry(Point,4326) NOT NULL,
  activa BOOLEAN DEFAULT TRUE
);
CREATE INDEX idx_estacion_geom ON estacion USING GIST (geom);

CREATE TABLE medicion (
  id BIGSERIAL PRIMARY KEY,
  estacion_id BIGINT NOT NULL REFERENCES estacion(id),
  modulo_id INT NOT NULL REFERENCES modulo(id),
  usuario_id BIGINT NOT NULL REFERENCES usuario(id),
  parametro VARCHAR(40) NOT NULL,
  valor NUMERIC(12,4) NOT NULL,
  unidad VARCHAR(20) NOT NULL,
  registrado_en TIMESTAMPTZ NOT NULL DEFAULT now()
) PARTITION BY RANGE (registrado_en);
```

#### 4.7 Normalización
**Primera forma normal (1FN)**
Atributos atómicos: las concentraciones de gases (NO2, SO2, O3) no se guardan en una celda multivaluada sino como filas de medicion con su parametro y unidad.

**Segunda forma normal (2FN)**
Sin dependencias parciales: los datos del operador de residuos viven en operador y se referencian por clave foránea, no se repiten en cada manifiesto.

**Tercera forma normal (3FN)**
Sin dependencias transitivas: el nombre del módulo no se almacena en medicion sino en modulo; medicion solo guarda modulo_id.

#### 4.8 Mapeo de entidades y desnormalización controlada
Se introduce desnormalización puntual mediante vistas materializadas para el visor GIS y los reportes de alta lectura (p. ej. mv_ica_horario), que se refrescan por proceso programado sin afectar la integridad del modelo normalizado.

#### 4.9 Mejora del rendimiento
1. Índices GiST espaciales sobre columnas geometry.
2. Índices B-Tree sobre claves foráneas y campos de búsqueda (registrado_en, placa).
3. Particionado por rango anual en medicion para consultas históricas < 5 s.

#### 4.10 Datos históricos
Cinco gestiones de datos se migran a las particiones anuales correspondientes; las particiones antiguas pueden archivarse o comprimirse sin afectar la operación corriente.

#### 4.11 Reglas de negocio
1. Un valor fuera de rango normativo se rechaza en la captura (no se persiste).
2. Un registro firmado/validado es inmutable: solo puede inactivarse, nunca eliminarse.
3. Toda escritura registra autor, fecha y valores anterior/nuevo en log_auditoria.

#### 4.12 Almacenamiento
Volumen estimado en el orden de decenas de GB con particionado y compresión; el almacenamiento institucional lo cubre holgadamente, más respaldo cloud cifrado.

#### 4.13 Recuperación
RPO ≤ 24 h y RTO < 1 h; procedimiento probado trimestralmente.

### 5. Interfaces de la base de datos
La base no expone acceso directo a terceros. Las interfaces son los repositorios JPA de los microservicios y las capas OGC publicadas por GeoServer (WMS/WFS) para el visor. La interoperabilidad con sistemas externos se realiza por REST a través del servicio-interoperabilidad.

### 6. Reportes
Los reportes oficiales (Informe Anual del Estado del Ambiente, reportes por módulo) se construyen sobre vistas y vistas materializadas, y se exportan a PDF/Excel con folio, QR y firma ADSIB. El diseño minimiza el impacto en la operación al separar la lectura analítica de la transaccional.

### 7. Acceso a datos
#### 7.1 Roles
| Rol de BD | Privilegios |
| --- | --- |
| smia_lectura | SELECT sobre vistas públicas (portal ciudadano) |
| smia_escritura | INSERT/UPDATE en tablas de su dominio; sin DELETE |
| smia_admin | DDL controlado por migraciones; gestión de índices |

#### 7.2 Patrones de acceso por tabla
| Tabla | Patrón | Optimización |
| --- | --- | --- |
| medicion | Inserción frecuente; consulta por rango | Particionado anual + índice temporal |
| estacion | Lectura espacial (visor) | Índice GiST |
| log_auditoria | Solo inserción (append-only) | Sin updates; archivado periódico |
| reporte | Lectura analítica | Vistas materializadas |

### 8. Consideraciones de implementación
#### 8.1 Objetos grandes
Las evidencias fotográficas de inspecciones se almacenan en el sistema de archivos/objeto y se referencian por URL en la base, evitando inflar las tablas transaccionales.

#### 8.2 Colas
La sincronización con SIGIR/MONICA usa una cola de reintentos (tabla sync_externa con estado) para garantizar entrega ante fallos temporales de las APIs externas.

#### 8.3 Particionado
medicion se particiona por rango anual; cada gestión es una partición independiente, lo que acelera las consultas y facilita el archivado.

### 9. Diseño no funcional
#### 9.1 Seguridad
Cifrado en tránsito (TLS), roles diferenciados, credenciales externalizadas, hashing Bcrypt para contraseñas de aplicación y auditoría inmutable del 100 % de las escrituras.
#### 9.2 Disponibilidad
Objetivo ≥ 99,5 % mensual; contenedor con reinicio automático y monitoreo de salud (Spring Actuator).
#### 9.3 Escalabilidad
Soporta 500 usuarios concurrentes y 100k registros; el particionado y los índices sostienen el crecimiento histórico.
#### 9.4 Rendimiento
Consultas estándar < 2 s; consultas geoespaciales del visor < 3 s; consultas de cinco gestiones < 5 s.
#### 9.5 Procesamiento de errores
Validación en captura (rango, unidad, geo-consistencia) y bitácora de rechazos en la migración ETL; los errores de integración quedan registrados para reproceso.
#### 9.6 Respaldos y recuperación
1. Respaldo lógico diario (pg_dump cifrado, retención 30 días) y binario semanal.
2. Réplica a almacenamiento cloud cifrado; RPO ≤ 24 h, RTO < 1 h, prueba trimestral.
#### 9.7 Archivado
Las particiones de gestiones antiguas se comprimen o trasladan a almacenamiento frío conservando su consultabilidad para reportes históricos.

### 10. Consultas representativas y validaciones de integridad
Se documentan consultas y restricciones que materializan las reglas de negocio y los requisitos no funcionales, y que sirven de referencia para el desarrollo y el mantenimiento.

**Consulta geoespacial — mediciones dentro de un radio (visor GIS)**
```sql
SELECT m.id, m.parametro, m.valor, m.unidad, e.nombre
FROM medicion m
JOIN estacion e ON e.id = m.estacion_id
WHERE ST_DWithin(
  e.geom::geography,
  ST_SetSRID(ST_MakePoint(:lng,:lat),4326)::geography,
  :radio_m
)
AND m.registrado_en >= now() - interval '24 hours';
```

**Consulta analítica — promedio horario de ICA (Aire, NB 62011)**
```sql
SELECT date_trunc('hour', registrado_en) AS hora,
  parametro, round(avg(valor),2) AS promedio
FROM medicion
WHERE modulo_id = (SELECT id FROM modulo WHERE codigo='AIRE')
  AND registrado_en >= :desde
  AND registrado_en < :hasta
GROUP BY 1,2 ORDER BY 1;
```

**Consulta de trazabilidad — auditoría de un registro**
```sql
SELECT usuario_id, accion, valor_anterior, valor_nuevo, ocurrido_en
FROM log_auditoria
WHERE tabla_afectada = 'medicion' AND registro_id = :id
ORDER BY ocurrido_en;
```

**Validaciones de integridad (restricciones y disparadores)**
1. CHECK de rango por parámetro: valores fuera del rango normativo se rechazan en la captura.
2. Restricción de inmutabilidad: un disparador BEFORE UPDATE/DELETE impide modificar o borrar registros validados (solo permite inactivar).
3. Disparador de auditoría AFTER INSERT/UPDATE que alimenta log_auditoria con autor, fecha y valores anterior/nuevo.
4. Restricción geoespacial: las geometrías deben ser válidas (ST_IsValid) y estar en SRID 4326.

```sql
ALTER TABLE medicion
  ADD CONSTRAINT chk_valor_no_negativo CHECK (valor >= 0);
ALTER TABLE estacion
  ADD CONSTRAINT chk_geom_valida CHECK (ST_IsValid(geom) AND ST_SRID(geom)=4326);
```

### 11. Diccionario resumido
| Tabla | Descripción |
| --- | --- |
| usuario | Identidad y credenciales de acceso. |
| medicion | Lecturas ambientales de los siete módulos, particionadas por año. |
| estacion | Puntos de monitoreo georreferenciados (PostGIS). |
| denuncia | Denuncias ciudadanas con estado y ubicación. |
| reporte | Reportes oficiales con folio y firma ADSIB. |
| log_auditoria | Registro inmutable de las operaciones de escritura. |

Nota: el diccionario de datos completo, columna por columna, se entrega en el subdocumento H del Producto 5.

### 12. Conclusiones
El diseño es relacional-geoespacial, normalizado hasta 3FN, con desnormalización controlada para lectura analítica, optimizado por índices y particionado, y protegido por una estrategia de respaldo y recuperación probada. Cumple los requisitos no funcionales de seguridad, disponibilidad, escalabilidad y rendimiento, y sostiene la filosofía Data-Driven del SMIA.

---

# PRODUCTO 3
## Informe de Diagnóstico Tecnológico
**¿Dónde y sobre qué infraestructura funcionará el sistema?** Diagnóstico, FODA, GAP y recomendación de despliegue.

| Pregunta que responde | ¿Dónde y sobre qué infraestructura? |
| --- | --- |
| Informe | Informe 1 |
| Responsable | Coord. Técnico / DevOps |
| Límite | Día 40 · 28-abr-2026 |

### 1. Introducción
Este informe evalúa la capacidad tecnológica del Gobierno Autónomo Municipal de La Paz (GAMLP) para alojar y operar el Sistema Municipal de Información Ambiental (SMIA), y justifica técnicamente la decisión de despliegue. El diagnóstico es condición previa del Producto 4: define el entorno de producción, los requisitos de infraestructura y las brechas que el proyecto debe cerrar para garantizar disponibilidad, seguridad y rendimiento.
La metodología combina el relevamiento del inventario tecnológico existente, el análisis de cuatro dimensiones críticas (infraestructura, red, almacenamiento y seguridad), un análisis FODA y un análisis GAP entre el estado actual y el estado objetivo, para concluir en una recomendación de despliegue (On-Premise, Cloud o híbrido).

### 2. Situación actual
La Secretaría Municipal de Gestión Ambiental (SMGA) opera con herramientas ofimáticas y bases de datos aisladas, sin un servidor de aplicaciones dedicado para sistemas web georreferenciados ni un pipeline de despliegue continuo. Cada una de las siete unidades técnicas mantiene su información en archivos locales, lo que impide una visión integral y dificulta la trazabilidad. La Dirección de Tecnologías de la Información (DTI) administra el datacenter municipal, que aloja otros sistemas institucionales y cuenta con conectividad, virtualización y políticas de seguridad perimetral.
La ausencia de una capa geoespacial y de mecanismos de interoperabilidad con el sistema nacional SIGIR obliga a recapturar datos y retrasa la elaboración de los reportes regulatorios exigidos por la Ley 1333 y la Ley 755.
El levantamiento de requerimientos confirmó este diagnóstico. En la sesión de encuadre, la contraparte planteó la necesidad de centralizar los indicadores de calidad del aire, agua y residuos en una sola plataforma municipal (extracto C.2.1), y se constató la existencia de información histórica que exige diagnóstico y migración (C.2.2). La síntesis de las diez entrevistas técnicas y los extractos que sustentan cada decisión de despliegue se detallan en la sección 16.

### 3. Inventario tecnológico
| Componente | Estado actual | Implicación para el SMIA |
| --- | --- | --- |
| Servidores | Datacenter municipal con virtualización | Posible host de producción on-premise para los contenedores |
| Motores de BD | Bases relacionales institucionales | Compatibilidad con PostgreSQL/PostGIS |
| Red | LAN institucional + enlace a internet | Suficiente para portal, APIs e interoperabilidad |
| Estaciones de trabajo | Equipos de oficina estándar | Acceso vía navegador (sistema responsivo) |
| Seguridad perimetral | Firewall y antivirus | Base para HTTPS/TLS y segmentación VLAN |
| Despliegue | Manual, sin CI/CD | Brecha a cerrar con GitHub Actions y Docker |
| GIS | Inexistente | Brecha a cerrar con PostGIS/GeoServer |

### 4. Diagnóstico de infraestructura
El datacenter del GAMLP dispone de capacidad de virtualización suficiente para alojar los contenedores Docker del SMIA: los seis microservicios Spring Boot, la base PostgreSQL/PostGIS, el servidor GIS (GeoServer) y el frontend Angular tras un proxy inverso Nginx. La provisión de los recursos depende de los tiempos de la DTI, lo que constituye el principal riesgo de cronograma del proyecto.
| Recurso | Requisito del SMIA | Disponibilidad estimada |
| --- | --- | --- |
| CPU | 8 vCPU (microservicios + BD) | Cubierta por virtualización |
| Memoria | 16 GB RAM | Cubierta |
| Almacenamiento | 100 GB (datos + respaldos locales) | Cubierta |
| Contenedores | Docker / Docker Compose | A habilitar por la DTI |

### 5. Diagnóstico de red
La red institucional ofrece conectividad estable y ancho de banda adecuado para el tráfico de un portal ciudadano y de las APIs de interoperabilidad. Se recomienda segmentar el SMIA en una VLAN propia y exponer únicamente el proxy inverso (puertos 80/443); los microservicios permanecen en la red interna de Docker, sin exposición directa a internet. La latencia hacia los sistemas externos (SIGIR, Red MONICA, Línea 155, i-Gob) debe verificarse en una prueba de concepto durante los Sprints 1–2.

### 6. Diagnóstico de almacenamiento
El volumen estimado cinco años de datos históricos más la operación corriente— se mantiene en el orden de decenas de gigabytes gracias al particionado anual y a la compresión de PostgreSQL. El almacenamiento institucional lo cubre holgadamente. Para los respaldos se prevé un repositorio cloud cifrado, que añade resiliencia ante la pérdida del datacenter sin un costo significativo (la exposición en dólares del proyecto es del 1,4 % del contrato).

### 7. Diagnóstico de seguridad
Existe seguridad perimetral (firewall, antivirus), pero el SMIA añade controles de seguridad a nivel de aplicación y de datos:
1. Autenticación OAuth2/JWT y control de acceso por roles (RBAC) con bloqueo tras 3 intentos.
2. Cifrado en tránsito (TLS 1.3) y hashing Bcrypt de contraseñas; MFA para administradores.
3. Externalización de secretos (.env fuera del repositorio, GitHub Secrets) y despliegue por clave SSH.
4. Log de auditoría inmutable que registra el 100 % de las operaciones de escritura.
Hallazgo de la auditoría DevOps: el manual técnico del equipo aún usa credenciales por defecto y tags mutables en el pipeline; el diagnóstico recomienda corregirlos antes de producción (rotación de credenciales, versiones inmutables de las GitHub Actions, volúmenes Docker para persistencia).

### 8. Análisis FODA
| Fortalezas | Oportunidades |
| --- | --- |
| Datacenter y red institucional existentes | Stack de código abierto sin costo de licencias |
| Personal de la SMGA con conocimiento del dominio | Interoperabilidad con SIGIR/MONICA ya normada |
| Seguridad perimetral en operación | Apoyo de ASDI al programa «Basura 0» |
| **Debilidades** | **Amenazas** |
| Datos históricos dispersos y heterogéneos | Dependencia de los tiempos de la DTI |
| Ausencia de cultura DevOps y de capa GIS | Volatilidad cambiaria sobre servicios cloud |
| Sin pipeline de despliegue | APIs externas posiblemente no documentadas |

### 9. Análisis GAP
La brecha entre el estado actual y el estado objetivo se cierra durante los cinco sprints de desarrollo del Producto 4.
| Dimensión | Estado actual | Estado objetivo |
| --- | --- | --- |
| Centralización | Datos en silos por unidad | Plataforma única integrada |
| Geoespacial | Sin GIS | Visor PostGIS/GeoServer/Leaflet |
| Interoperabilidad | Manual / inexistente | REST con SIGIR/MONICA/155/i-Gob |
| Despliegue | Manual | CI/CD con Docker y GitHub Actions |
| Seguridad de aplicación | Solo perimetral | OAuth2/JWT, RBAC, auditoría inmutable |
| Trazabilidad | Parcial | Auditoría del 100 % de escrituras |

### 10. Escenario On-Premise
**Ventajas**
1. Soberanía total del dato ambiental dentro de la infraestructura municipal.
2. Sin costo recurrente en dólares; aprovecha la inversión existente del GAMLP.
3. Control directo sobre la seguridad física y la red.
**Desventajas**
1. Aprovisionamiento sujeto a los tiempos de la DTI (riesgo de cronograma).
2. Escalabilidad limitada por el hardware disponible.
3. Requiere capacidad operativa interna para mantenimiento y respaldos.

### 11. Escenario Cloud
**Ventajas**
1. Aprovisionamiento inmediato; no bloquea el inicio del desarrollo.
2. Escalabilidad elástica y servicios gestionados de respaldo y monitoreo.
**Desventajas**
1. Costo recurrente en dólares y exposición al riesgo cambiario.
2. Requiere un acuerdo institucional sobre la ubicación y soberanía del dato.

### 12. Comparativa
| Criterio | On-Premise | Cloud |
| --- | --- | --- |
| Costo inicial | Bajo (infraestructura existente) | Bajo (OPEX mensual) |
| Aprovisionamiento | Medio (depende de la DTI) | Rápido |
| Escalabilidad | Limitada | Alta |
| Soberanía del dato | Total | Requiere acuerdo |
| Riesgo cambiario | Nulo | Presente |
| Mantenimiento | Interno (GAMLP) | Compartido / gestionado |

### 13. Arquitectura de despliegue propuesta
La topología de producción aísla la base de datos y los microservicios en la red interna de Docker; solo el proxy Nginx queda expuesto. El mismo docker-compose se usa en el VPS de desarrollo y en el datacenter de producción, garantizando paridad de entornos.
```text
                 Internet / LAN GAMLP
                         |
                 [ Nginx 80/443 TLS ] <- unico punto expuesto
                         |
        -----------------------------------------
        |        |        |        |        |
     frontend  seguridad  ambiental  gis  reportes ... (red interna Docker)
        -----------------------------------------
                         |
              [ PostgreSQL 16 + PostGIS ] (volumen persistente)
                         |
              [ Respaldo cloud cifrado ]
```
| Servicio | Puerto | Exposición |
| --- | --- | --- |
| Nginx (proxy) | 80 / 443 | Pública (LAN/Internet) |
| Microservicios Spring Boot | 8081–8086 | Solo red interna Docker |
| PostgreSQL/PostGIS | 5432 | Solo red interna Docker |
| GeoServer | 8080 | Solo red interna (vía proxy) |
| Actuator (health) | /actuator/health | Interna (monitoreo) |

### 14. Plan de cierre de brechas
| Brecha | Acción de cierre | Momento |
| --- | --- | --- |
| Sin entorno provisto | Solicitar recursos a la DTI; usar VPS para no bloquear | Sprint 1 |
| Sin CI/CD | Configurar GitHub Actions + Docker | Sprint 1 |
| Sin capa GIS | Instalar PostGIS/GeoServer; visor base | Sprint 2 |
| Sin interoperabilidad | Pruebas de concepto SIGIR/MONICA | Sprints 1–2 |
| Credenciales por defecto | Rotación + .env + GitHub Secrets | Sprint 1 |
| Sin respaldos | Configurar pg_dump cifrado + réplica cloud | Sprint 2 |

### 15. Recomendación
Se recomienda un esquema híbrido pragmático: desarrollo y QA en un VPS cloud (aprovisionamiento inmediato, que no bloquea el cronograma de 90 días) y producción en el datacenter del GAMLP para garantizar la soberanía del dato, con respaldo cloud cifrado para resiliencia. Esta opción equilibra velocidad de arranque, control y costo, y es coherente con la baja exposición en dólares del presupuesto (1,4 % del contrato). El despliegue es idéntico en ambos entornos gracias a la contenerización con Docker, lo que elimina el riesgo de diferencias entre desarrollo y producción.

### 16. Evidencia del levantamiento de requerimientos (entrevistas)
El diagnóstico y la estrategia de despliegue se sustentan en las sesiones de entrevista y validación técnica realizadas con personal del GAMLP. Estas entrevistas no solo validaron requerimientos funcionales, sino que fijaron restricciones operativas de infraestructura, seguridad y despliegue que este informe recoge.

#### 16.1 Síntesis de entrevistas técnicas
| Código | Hallazgo principal | HU relacionadas |
| --- | --- | --- |
| ET-01 | Validación en tiempo real contra NB 62011 y Ley 1333; auditoría de intentos inválidos | HU-06, 07, 41 |
| ET-02 | Flujo de denuncia con estados: Registrada → En revisión → Asignada → Con informe → Cerrada | HU-25, 30, 31 |
| ET-03 | MVP no negociable: Residuos, Denuncias, Aire/Ruido (MONICA) y Administración/ Geodatabase | HU-09, 14, 15, 30 |
| ET-04 | «Tiempo real» por módulo: MONICA 15-30 min; denuncias instantáneo; residuos diario | HU-20, 21, 35 |
| ET-05 | Historial de versiones y bitácora inalterable; prohibido eliminar (solo baja lógica) | HU-38, 40, 41 |
| ET-06 | Roles granulares: Administrador, Operador, Validador y Consulta Externa | HU-02, 03, 40 |
| ET-07 | Exigencia de carga offline y sincronización diferida con resolución de conflictos | HU-20, 24, 30 |
| ET-08 | La consultoría asume el ETL: normalizar categorías, eliminar duplicados, marcar incompletos | HU-06, 18, 37 |
| ET-09 | El técnico que registra es responsable de la veracidad; garantía y soporte posterior | HU-02, 18, 41 |
| ET-10 | Accesibilidad WCAG 2.1; portal ciudadano con mapas de calor y estado de denuncias | HU-05, 15, 19 |

#### 16.2 Extractos que sustentan el diagnóstico de despliegue
Los siguientes extractos de las entrevistas fundamentan directamente las decisiones de infraestructura, seguridad y despliegue de este informe:
1. Contenedorización (C.2.8): la contraparte señaló que el uso de Docker es prácticamente una necesidad para garantizar portabilidad y homogeneidad entre entornos — base de la recomendación híbrida.
2. Persistencia (C.2.9): se planteó cómo gestionar los volúmenes para que la información ambiental no se pierda ante reinicios del contenedor — sustenta el uso de volúmenes Docker y respaldos.
3. Gestión de secretos (C.2.10): se requirió un manejo seguro de credenciales y variables de entorno sensibles — sustenta el uso de .env fuera del repositorio y GitHub Secrets.
4. Optimización (C.2.11): se exigieron imágenes ligeras para no saturar el ancho de banda interno en los despliegues — sustenta el multi-stage build de Docker.
5. Seguridad por tokens (C.2.4): se consultó por la seguridad basada en tokens — sustenta la autenticación OAuth2/JWT y la protección de los servicios REST.
6. Persistencia geográfica (C.2.6): se confirmó el uso de PostgreSQL para datos georreferenciados — sustenta la elección de PostgreSQL/PostGIS.
7. Interoperabilidad y seguridad (C.2.3): se advirtió que si el intercambio entre módulos falla o no cumple los protocolos de seguridad del GAMLP, el sistema no sirve — eleva la interoperabilidad y la seguridad a requisitos críticos.
8. Normativa TIC 337 (C.2.7): toda la documentación técnica debe ajustarse a la normativa TIC 337 del municipio — sustenta la estructura del Producto 5.
Coherencia: estas restricciones operativas confirman el stack y la estrategia adoptados en los Productos 2, 4 y 5 (Docker, PostgreSQL/PostGIS, REST, OAuth2/JWT, gestión de secretos y multi-stage build), de modo que el diagnóstico no es teórico sino derivado de las necesidades expresadas por el cliente.

### 17. Conclusiones
El GAMLP cuenta con la infraestructura base para alojar el SMIA en producción. Las brechas principales —ausencia de capa geoespacial, de interoperabilidad y de un pipeline de despliegue— se cierran en el Producto 4. El esquema híbrido recomendado protege el cronograma sin comprometer la soberanía del dato, y la contenerización garantiza un despliegue reproducible y portable entre el VPS de desarrollo y el datacenter de producción.

---

# PRODUCTO 4
## Desarrollo e Implementación de la Plataforma
**¿Cómo se construirá el sistema?** Requerimientos, trazabilidad, arquitectura, diagramas, prototipos, implementación y pruebas.

| Pregunta que responde | ¿Cómo se construirá el sistema? |
| --- | --- |
| Informe | Informe 2 |
| Responsable | Equipo de desarrollo |
| Límite | Día 80 · 07-jun-2026 |

### 4.1. Especificación de requerimientos
#### 4.1.1 Requisitos funcionales (RF)
El sistema implementa 41 requisitos funcionales, priorizados con MoSCoW y trazados a historias de usuario y casos de prueba.
| RF | Descripción | Prioridad |
| --- | --- | --- |
| RF-01 | Autenticación OAuth2/JWT | Must |
| RF-02 | CRUD de usuarios | Must |
| RF-03 | Roles RBAC (Admin/Técnico/Ciudadano) | Must |
| RF-04 | Bloqueo tras 3 intentos fallidos | Must |
| RF-06 | Gestión integrada de módulos (validación, persistencia, folios) | Must |
| RF-40 | Seguridad base y control de sesión | Must |
| RF-41 | Log de auditoría inmutable | Must |
| RF-07 | Aire/Red MONICA: gases y PM, promedios NB 62011 | Must |
| RF-08 | Calidad de agua: clasificación Ley 1333 | Must |
| RF-14 | Visor GIS interactivo (capas, zoom/pan) | Must |
| RF-15 | Capa Aire en mapa (semáforo ICA horario) | Must |
| RF-20 | Interoperabilidad de ingesta Red MONICA | Must |
| RF-10 | CRTV parque automotor: emisiones por placa | Must |
| RF-09 | Residuos GIR: manifiestos, pesaje, Ley 755 | Must |
| RF-11 | Monitoreo acústico: decibelios e isófonas | Must |
| RF-16 | Capas Residuos e Industrias en el visor | Must |
| RF-17 | Capa de monitoreo acústico en el visor | Must |
| RF-23 | Sincronización SIGIR bidireccional | Must |
| RF-36 | Validación de códigos Ley 755 / SIGIR | Must |
| RF-12 | Control industrial: efluentes, RAI, firma ADSIB | Must |
| RF-13 | AOP: licencias, PASA, alertas de vencimiento | Must |
| RF-18 | Reportes PDF/Excel con firma ADSIB, folio y QR | Must |
| RF-05 | Acceso ciudadano sin login + registro opcional | Should |
| RF-19 | Portal ciudadano de indicadores | Should |
| RF-29 | Recepción y registro de denuncias | Must |
| RF-30 | Denuncias Línea 155 (<2 min, georreferenciadas) | Must |
| RF-31 | Flujo de estados de denuncia | Should |
| RF-21 | Validación de esquemas de ingesta | Must |
| RF-22 | Alertas y notificaciones (patrón Observer) | Must |
| RF-24 | Confirmación de recepción de manifiestos | Must |
| RF-25 | Reintentos y cola de sincronización | Must |
| RF-26 | Log de errores de integración | Should |
| RF-27 | Interoperabilidad SNIA / i-Gob | Must |
| RF-28 | Exportación GeoJSON a sistemas externos | Must |
| RF-32 | Proyección WGS84 y precisión geoespacial | Must |
| RF-33 | Sincronización de capas externas | Must |
| RF-37 | Reportes consolidados de los 7 módulos | Must |
| RF-38 | Firma digital en reportes | Must |
| RF-39 | Reporte de inspecciones CRTV | Must |
| RF-34 | Sincronización de clausuras | Could |
| RF-35 | Notificaciones avanzadas al ciudadano | Could |

#### 4.1.2 Requisitos no funcionales (RNF)
| RNF | Descripción | Métrica de aceptación |
| --- | --- | --- |
| RNF-01 | Seguridad de acceso | OAuth2/JWT, Bcrypt, MFA admin, TLS 1.3 |
| RNF-02 | Rendimiento de consulta | Respuesta < 2 s en operaciones estándar |
| RNF-03 | Usabilidad | Curva de aprendizaje < 2 h para técnicos |
| RNF-04 | Disponibilidad | Uptime ≥ 99,5 % mensual |
| RNF-05 | Mantenibilidad | Código modular; cobertura ≥ 80 % |
| RNF-06 | Portabilidad | Contenedores Docker en Linux |
| RNF-07 | Escalabilidad | 500 usuarios concurrentes; 100k registros |
| RNF-08 | Accesibilidad | WCAG 2.1 AA; contraste ≥ 4,5:1 |
| RNF-09 | Tecnología | Stack 100 % de código abierto |
| RNF-10 | Rendimiento GIS | Mapa con 10k registros < 3 s |
| RNF-11 | Trazabilidad | Log inmutable del 100 % de escrituras |
| RNF-12 | Integridad | Restricciones referenciales y geoespaciales |
| RNF-13 | Persistencia histórica | Consulta de 5 gestiones < 5 s |

**RNF de DevOps**
1. Despliegue automatizado < 10 min vía GitHub Actions; contenedores reproducibles (multi-stage).
2. Cobertura JaCoCo ≥ 80 % y quality gate de SonarQube sin vulnerabilidades críticas antes de fusionar.
3. Backups diarios verificados; recuperación < 1 h; gestión cifrada de secretos.

### 4.2. Historias de usuario
Las 41 HU se redactan en formato «Como… / Quiero… / Para…». Se muestran ejemplos representativos por dominio; el catálogo completo con su estimación en SP figura en el Plan de Gestión (Producto 5-B).
* **HU-01 — Autenticación (Seguridad):** Como técnico de la SMGA, quiero iniciar sesión con un mecanismo seguro (OAuth2/JWT) para acceder solo a las funciones de mi rol y proteger la información ambiental.
* **HU-07 — Registro de calidad del aire (Ambiental):** Como técnico de la Red MONICA, quiero registrar concentraciones de gases y material particulado para que el sistema calcule automáticamente los promedios horarios y el ICA según la norma NB 62011.
* **HU-14 — Visor GIS (Geoespacial):** Como analista ambiental, quiero activar y desactivar capas en un mapa interactivo para visualizar el estado ambiental del municipio sin errores de renderizado.
* **HU-30 — Denuncia ciudadana (Ciudadanía):** Como ciudadano, quiero registrar una denuncia ambiental georreferenciada desde la Línea 155 para que sea atendida por la unidad correspondiente y poder seguir su estado.
* **HU-23 — Interoperabilidad (Integración):** Como administrador del sistema, quiero sincronizar los manifiestos de residuos con SIGIR de forma bidireccional para evitar la doble captura y mantener ambos sistemas consistentes.

### 4.3. Casos de uso
* **CU-01 — Registrar medición ambiental:** Descripción: un técnico registra una lectura de un módulo ambiental, que el sistema valida y persiste con folio único. Actores: Técnico (principal), Sistema de validación. Precondición: el técnico está autenticado y tiene rol con permiso de captura. Flujo principal: 1) el técnico selecciona el módulo y la estación; 2) ingresa parámetro, valor y unidad; 3) el sistema valida tipo, rango y geo-consistencia; 4) persiste la medición en < 500 ms; 5) genera folio único y registra el evento en el log de auditoría. Flujos alternos: 3a) si un valor está fuera de rango, el sistema rechaza el registro y muestra el motivo; 4a) si falla la persistencia, se notifica y se reintenta sin perder los datos capturados. Postcondición: la medición queda disponible para el visor GIS y los reportes.
* **CU-02 — Generar reporte oficial:** Descripción: un analista genera un reporte consolidado en PDF/Excel con firma digital ADSIB. Flujo principal: 1) el analista define el rango y los módulos; 2) el sistema agrega los datos; 3) genera el documento con folio y QR de integridad; 4) lo firma con el certificado ADSIB; 5) lo deja disponible para descarga (< 10 s). Flujos alternos: 2a) si no hay datos en el rango, el sistema avisa y no genera el documento; 4a) si el certificado no está disponible, el reporte se marca como «sin firmar» y se bloquea su uso oficial.
* **CU-03 — Atender denuncia ciudadana:** Flujo principal: 1) el ciudadano registra la denuncia georreferenciada; 2) el sistema crea un ticket en < 2 min; 3) la unidad responsable la toma; 4) actualiza el estado (Registrada → En proceso → Resuelta); 5) el ciudadano consulta el avance.

### 4.4. Matriz de trazabilidad
| Objetivo específico | RF | HU | Caso de prueba |
| --- | --- | --- | --- |
| Seguridad e identidad | RF-01.. 04, 40, 41 | HU-01.. 04 | CP-001.. 012, CP-070 |
| 7 módulos ambientales | RF-06.. 13 | HU-06.. 13 | CP-020.. 029 |
| Visor GIS | RF-14.. 17 | HU-14.. 17 | CP-030.. 033 |
| Reportes oficiales | RF-18, 37, 38 | HU-18, 37, 38 | CP-040.. 043 |
| Interoperabilidad | RF-20.. 28, 33, 34 | HU-20.. 28 | CP-050.. 059 |
| Ciudadanía / denuncias | RF-05, 19, 29.. 31 | HU-05, 19, 29.. 31 | CP-060.. 064 |

### 4.5. Arquitectura
#### 4.5.1 Filosofía arquitectónica
Filosofía Data-Driven: el dato ambiental validado es el eje del sistema; su captura, trazabilidad, procesamiento y difusión gobiernan todas las decisiones de diseño. El Diseño Centrado en el Usuario actúa como complemento en las interfaces (portal ciudadano y formularios técnicos).

#### 4.5.2 Estilo arquitectónico: microservicios + capas
A nivel macro, el sistema se organiza como microservicios independientes por dominio, desplegados como contenedores Docker en un monorepo. A nivel interno, cada microservicio se estructura en capas (presentación/API, lógica de negocio y acceso a datos). La comunicación entre servicios es REST y la autenticación se centraliza en el servicio de Seguridad.
| Microservicio | Responsabilidad |
| --- | --- |
| servicio-seguridad | Autenticación OAuth2/JWT, RBAC, bloqueo y auditoría (RF-01.. 04, 40, 41) |
| servicio-ambiental | Los 7 módulos de captura y validación ambiental |
| servicio-ciudadania | Portal público, denuncias y seguimiento (RF-05, 19, 29.. 31) |
| servicio-gis | Visor geoespacial, capas e isófonas (RF-14.. 17, 32) |
| servicio-reportes | Generación PDF/Excel con firma ADSIB (RF-18, 37, 38) |
| servicio-interoperabilidad | Sincronización con SIGIR, MONICA, SNIA, 155, i-Gob |

#### 4.5.3 Patrones utilizados
1. MVC por microservicio (Spring Boot): Model (entidades JPA y reglas), Controller (REST), Vista (respuestas JSON).
2. MVVM en el frontend Angular: enlace bidireccional entre formularios/dashboards y el modelo de datos.
3. Observer para alertas ambientales y notificaciones en tiempo real.
4. Factory Method para crear distintos tipos de reporte y de medición de forma desacoplada.
5. Singleton para la configuración por servicio y el control de conexiones a la base.

### 4.6. Stack tecnológico
| Capa | Tecnología (versión) |
| --- | --- |
| Frontend | Angular 17 (Node.js 20 LTS), patrón MVVM, responsivo |
| Backend | Java 21 (LTS) + Spring Boot, Maven 3.9.6 — microservicios REST |
| Base de datos | PostgreSQL 16 + PostGIS |
| GIS | PostGIS, GeoServer, visor Leaflet/OpenLayers (estándares OGC) |
| Contenedores | Docker (multi-stage), docker-compose, imágenes en GHCR |
| CI/CD | GitHub Actions, SonarQube 10 community, JaCoCo, Git Flow |
| Servidor / proxy | Linux (Ubuntu), Nginx como proxy inverso, TLS 1.3 |
| Seguridad | OAuth2/JWT, Bcrypt, MFA admin, firma digital ADSIB |

### 4.7. Diagramas
#### 4.7.1. Diagramas de Clases
Este apartado describe la estructura estática del Sistema SMIA, representando las clases de objetos, sus atributos, métodos y las relaciones de asociación, herencia o dependencia que existen entre ellos para dar soporte a la lógica de negocio.

## DC-01 — Ciudadanía

![DC-Ciudadania](Diagramas/Diagramas_de_Clase/DC-Ciudadania.png)

Fuente: Elaboración propia.

---

## DC-02 — GIS

![DC-GIS](Diagramas/Diagramas_de_Clase/DC-GIS.png)

Fuente: Elaboración propia.

---

## DC-03 — Interoperabilidad

![DC-Interoperabilidad](Diagramas/Diagramas_de_Clase/DC-Interoperabilidad.png)

Fuente: Elaboración propia.

---

## DC-04 — Módulos Ambientales

![DC-ModulosAmbientales](Diagramas/Diagramas_de_Clase/DC-ModulosAmbientales.png)

Fuente: Elaboración propia.

---

## DC-05 — Reportes

![DC-Reportes](Diagramas/Diagramas_de_Clase/DC-Reportes.png)

Fuente: Elaboración propia.

---

## DC-06 — Seguridad

![DC-Seguridad](Diagramas/Diagramas_de_Clase/DC-Seguridad.png)

Fuente: Elaboración propia.

---

## DC-07 — Diagrama de Clase Unificado

![DC-Unificado](Diagramas/Diagramas_de_Clase/Diagramas%20de%20clase%20Unificado.png)

Fuente: Elaboración propia.

---

#### 4.7.2 Diagramas de Actividades
## DA-01 — Actualizar Estado

![DA-Actualizar](Diagramas/Diagramas_de_Actividad/DA-ACTUALIZAR.png)

Fuente: Elaboración propia.

---

## DA-02 — Gestión Administrativa

![DA-Administrador](Diagramas/Diagramas_de_Actividad/DA-ADMINISTRADOR.png)

Fuente: Elaboración propia.

---

## DA-03 — Gestión Administrativa Complementaria

![DA-Administrador2](Diagramas/Diagramas_de_Actividad/DA-ADMINISTRADOR2.png)

Fuente: Elaboración propia.

---

## DA-04 — Interacción Ciudadana

![DA-Ciudadano](Diagramas/Diagramas_de_Actividad/DA-CIUDADANO.png)

Fuente: Elaboración propia.

---

## DA-05 — Seguimiento Ciudadano

![DA-Ciudadano2](Diagramas/Diagramas_de_Actividad/DA-CIUDADANO2.png)

Fuente: Elaboración propia.

---

## DA-06 — Consulta Ciudadana

![DA-Ciudadano3](Diagramas/Diagramas_de_Actividad/DA-CIUDADANO3.png)

Fuente: Elaboración propia.

---

## DA-07 — Consulta de Historial

![DA-ConsultarHistorial](Diagramas/Diagramas_de_Actividad/DA-CONSULTAR_HISTORIAL.png)

Fuente: Elaboración propia.

---

## DA-08 — Envío de Información

![DA-Enviar](Diagramas/Diagramas_de_Actividad/DA-ENVIAR.png)

Fuente: Elaboración propia.

---

## DA-09 — Intercambio de Datos

![DA-Intercambiar](Diagramas/Diagramas_de_Actividad/DA-INTERCAMBIAR.png)

Fuente: Elaboración propia.

---

## DA-10 — Validación Normativa

![DA-Normativa](Diagramas/Diagramas_de_Actividad/DA-NORMATIVA.png)

Fuente: Elaboración propia.

---

## DA-11 — Registro de Información

![DA-Registrar](Diagramas/Diagramas_de_Actividad/DA-REGISTRAR.png)

Fuente: Elaboración propia.

---

## DA-12 — Reporte Ambiental

![DA-Reportar](Diagramas/Diagramas_de_Actividad/DA-REPORTAR.png)

Fuente: Elaboración propia.

---

## DA-13 — Sincronización de Datos

![DA-Sincronizar](Diagramas/Diagramas_de_Actividad/DA-SINCRONIZAR.png)

Fuente: Elaboración propia.

---

## DA-14 — Operaciones Técnico Ambiental

![DA-TecnicoAmbiental](Diagramas/Diagramas_de_Actividad/DA-TECNICO_AMBIENTAL.png)

Fuente: Elaboración propia.

---

## DA-15 — Operaciones Técnico Ambiental Complementarias

![DA-TecnicoAmbiental2](Diagramas/Diagramas_de_Actividad/DA-TECNICO_AMBIENTAL2.png)

Fuente: Elaboración propia.

---

## DA-16 — Validaciones Técnicas Ambientales

![DA-TecnicoAmbiental3](Diagramas/Diagramas_de_Actividad/DA-TECNICO_AMBIENTAL3.png)

Fuente: Elaboración propia.

---

## DA-17 — Gestión Operativa Ambiental

![DA-TecnicoAmbiental4](Diagramas/Diagramas_de_Actividad/DA-TECNICO_AMBIENTAL4.png)

Fuente: Elaboración propia.

---

## DA-18 — Validación de Información

![DA-Validar](Diagramas/Diagramas_de_Actividad/DA-VALIDAR.png)

Fuente: Elaboración propia.

---


#### 4.7.3 Diagramas de Estado

## DE-01 — Seguridad

![DE-Seguridad](Diagramas/Diagramas_de_Estado/DE%20SEGURIDAD%20.png)

Fuente: Elaboración propia.

---

## DE-02 — Ciudadanía

![DE-Ciudadania](Diagramas/Diagramas_de_Estado/DE-CIUDADANIA.png)

Fuente: Elaboración propia.

---

## DE-03 — Exportación de Reportes

![DE-Exportacion](Diagramas/Diagramas_de_Estado/DE-EXPORTACION.png)

Fuente: Elaboración propia.

---

## DE-04 — GIS

![DE-GIS](Diagramas/Diagramas_de_Estado/DE-GIS.png)

Fuente: Elaboración propia.

---

## DE-05 — Integración de Sistemas

![DE-Integracion](Diagramas/Diagramas_de_Estado/DE-INTEGRACION.png)

Fuente: Elaboración propia.

---

## DE-06 — Medición Ambiental

![DE-MedicionAmbiental](Diagramas/Diagramas_de_Estado/DE-MEDICION_AMBIENTAL.png)

Fuente: Elaboración propia.

---

## DE-07 — Seguimiento de Denuncias

![DE-Seguimiento](Diagramas/Diagramas_de_Estado/DE-SEGUIMIENTO.png)

Fuente: Elaboración propia.

---

## DE-08 — Estado del Sensor

![DE-Sensor](Diagramas/Diagramas_de_Estado/DE-SENSOR.png)

Fuente: Elaboración propia.

---

## DE-09 — Estado de Sesión

![DE-Sesion](Diagramas/Diagramas_de_Estado/DE-SESION.png)

Fuente: Elaboración propia.

---

## DE-10 — Estado del Usuario

![DE-Usuario](Diagramas/Diagramas_de_Estado/DE-USUARIO.png)

Fuente: Elaboración propia.

---


#### 4.7.5 Diagrama de Despliegue
Infraestructura física y lógica: Usuarios/Canales, Seguridad/Edge, Subsistemas Ambientales, Microservicios, Eventos/Alertas, Datos/Persistencia, DevOps/Operaciones, Integraciones Externas.

![DD-Despliegue](Diagramas/DIAGRAMA-DESPLIEGUE.png)

Fuente: Elaboración propia.

---

#### 4.7.6 Arquitectura lógica
Seis microservicios, tres capas (Presentación/API, Lógica de Negocio, Acceso a Datos). Bus de Comunicación REST.

![DD-Despliegue](Diagramas/DiagramaArquitecturalogica.png)

#### 4.7.7 Arquitectura física
Red segmentada (VLAN), perímetro de seguridad (DMZ con Nginx), almacenamiento persistente, enlaces externos.

![DD-Despliegue](Diagramas/DiagramaArquitecturafisica.png)

### 4.8. Prototipos
| Pantalla | Contenido y elementos principales |
| --- | --- |
| Login | Acceso OAuth2/JWT, recuperación de contraseña y MFA para administradores. |
| Dashboard | Indicadores ambientales por módulo, semáforo ICA, accesos rápidos y alertas. |
| Gestión de usuarios | CRUD de usuarios, asignación de roles RBAC y bloqueo por intentos. |
| Monitoreo | Formularios de captura por módulo con validación en línea y folio automático. |
| Reportes | Selección de rango y módulos, vista previa y descarga PDF/Excel firmada. |
| Portal ciudadano | Indicadores públicos, mapa de capas y registro/seguimiento de denuncias. |

### 4.9. Implementación
#### 4.9.1 Desarrollo
Estructura del monorepo:
```text
smia/
├── .github/workflows/cicd.yml
├── servicio-seguridad/
├── servicio-ambiental/
├── servicio-gis/
├── servicio-reportes/
── servicio-ciudadania/
├── servicio-interoperabilidad/
├── frontend/
── docker-compose.yml
```
#### 4.9.2 Integración
Servicio-interoperabilidad (SIGIR, Red MONICA, Línea 155, i-Gob).
#### 4.9.3 Migración
Procesos ETL incrementales y validación por muestreo.
#### 4.9.4 Despliegue (pipeline CI/CD)
```yaml
# .github/workflows/cicd.yml (resumen de etapas)
1) mvn clean verify            # compila + pruebas + cobertura JaCoCo
2) SonarQube scan              # quality gate (sin vulnerabilidades críticas)
3) docker build (multi-stage)  # imagen por microservicio
4) docker push ghcr.io/...     # publicación en GitHub Container Registry
5) ssh-action -> servidor      # docker compose pull && up -d
```

### 4.10. Pruebas
| Tipo de prueba | Alcance | Criterio de éxito |
| --- | --- | --- |
| Unitarias | Lógica de cada microservicio (JUnit) | Cobertura JaCoCo ≥ 80 % |
| Integración | APIs entre servicios y con la BD | Contratos REST sin errores |
| Sistema | Flujos completos end-to-end | Los 41 RF verificados |
| Aceptación | Validación con la SMGA | Criterios de HU aprobados |
| Seguridad | SAST/DAST, manejo de secretos | Sin vulnerabilidades críticas |
| Rendimiento | Carga del visor GIS y consultas | GIS < 3 s; consultas < 2 s |

---

# PRODUCTO 5
## Documentación Técnica y Administrativa
**¿Cómo se operará y mantendrá el sistema?** Ocho documentos conforme a la normativa TIC del GAMLP.

| Pregunta que responde | ¿Cómo se operará y mantendrá? |
| --- | --- |
| Informe | Informe 2 |
| Responsable | QA / Documentación |
| Límite | Día 80 · 07-jun-2026 |

### 0. Presentación del Producto 5
| Sub. | Documento | Responsable |
| --- | --- | --- |
| A | Documento de Visión del Proyecto | Analista de Sistemas |
| B | Documento del Plan del Proyecto | Gerente de Proyecto |
| C | Manual Técnico | Coordinador Técnico / DevOps |
| D | Manual de Administración y Mantenimiento | DevOps |
| E | Manual de Contingencias y Seguridad | DevOps / QA |
| F | Manual de Instalación y Configuración | DevOps |
| G | Manual de Usuario | QA / Documentación |
| H | Documento de Diccionario de Datos | Arquitecto de Datos |

### A. Documento de Visión del Proyecto
* **A.1 Problema:** Información fragmentada en siete unidades técnicas...
* **A.2 Objetivos:** Centralizar, georreferenciar y difundir...
* **A.3 Stakeholders:** SMGA, DTI, ASDI, Ciudadanía, Consultora.
* **A.4 Beneficios:** Reducción de tiempo, eliminación de doble captura, transparencia, sostenibilidad.
* **A.5 Visión:** Plataforma única...

### B. Documento del Plan del Proyecto
* **B.1 Resumen del plan de gestión:** Acta, Alcance, Tiempo, Costo, Calidad, Riesgos, Comunicaciones, Equipo.
* **B.2 Estimación del tamaño:** 172 SP, 41 HU, 5 sprints.

### C. Manual Técnico
* **C.1-C.4 Descripción, Filosofía, Microservicios, Arquitectura lógica.**
* **C.5 Entorno de contenedores (Docker):** Dockerfile multi-stage.
* **C.6 Orquestación con Docker Compose:** docker-compose.yml.
* **C.7 Calidad de código:** SonarQube + JaCoCo.
* **C.8 Flujo de trabajo con Git:** Git Flow.
* **C.9 Pipeline CI/CD:** GitHub Actions.
* **C.10 Estructura del código y APIs.**

### D. Manual de Administración y Mantenimiento
* **D.1 Gestión de usuarios:** CRUD, RBAC, bloqueo.
* **D.2 Logs:** Auditoría inmutable.
* **D.3 Respaldos:** pg_dump cifrado, réplica cloud.
* **D.4 Monitoreo:** /actuator/health.
* **D.5 Actualizaciones:** Pipeline CI/CD, rollback.

### E. Manual de Contingencias y Seguridad
* **E.1 Riesgos operativos.**
* **E.2 Gestión de incidentes:** Caída, corrupción, fuga, acceso no autorizado.
* **E.3 Recuperación:** RPO ≤ 24 h, RTO < 1 h.
* **E.4 BCP:** Formularios offline.
* **E.5 DRP:** Imágenes en GHCR, respaldos en cloud.
* **E.6 Buenas prácticas:** .env, credenciales, volúmenes, TLS.

### F. Manual de Instalación y Configuración
* **F.1 Requisitos:** Java 21, Maven 3.9.6, Docker, Postgres 16, PostGIS 3.x, Node 20, Angular 17, Nginx, Git.
* **F.2-F.7 Pasos de instalación y verificación.**

### G. Manual de Usuario
* **G.1-G.3 Acceso, seguridad, RBAC.**
* **G.4 Procedimientos:** Administrador (Informe Anual), Técnico (Inspección).
* **G.5 Resolución de problemas.**
* **G.6 Glosario.**

### H. Documento de Diccionario de Datos
Tablas: rol, usuario, modulo, estacion, medicion, manifiesto_residuo, inspeccion_crtv, control_industrial, seguimiento_aop, denuncia, reporte, log_auditoria, sync_externa. (Detalles de campos, tipos, restricciones).

---

# PRODUCTO 6
## Capacitación en Manejo y Administración de la Plataforma
**¿Cómo se transferirá el conocimiento al cliente?** Plan, cronograma, materiales, evaluación, actas y certificados.

| Pregunta que responde | ¿Cómo se transferirá el conocimiento? |
| --- | --- |
| Informe | Informe 3 |
| Responsable | Coord. Técnico + equipo |
| Límite | Día 90 · 17-jun-2026 |

### 1. Objetivo
Transferir al personal del GAMLP las competencias necesarias para operar, administrar y mantener el SMIA de forma autónoma.

### 2. Público objetivo
| Perfil | N° aprox. | Enfoque |
| --- | --- | --- |
| Administradores | 2–3 | Seguridad, usuarios, respaldos, CI/CD |
| Técnicos | 10–14 | Captura, GIS, firma, reportes |
| Directivos | 3–5 | Dashboards, KPIs, Informe Anual |

### 3. Alcance
Incluido: Manejo funcional, administración, mantenimiento básico. No incluido: Desarrollo de software, soporte posterior al día 90.

### 4. Metodología de capacitación
Andragogía, «aprender haciendo» (30 % exposición, 70 % práctica).

### 5. Contenido detallado por módulo ambiental
Aire, Agua, Residuos, CRTV, Ruido, Industrias, AOP.

### 6. Plan de capacitación
| Tema | Duración | Público |
| --- | --- | --- |
| Introducción al SMIA | 2 h | Todos |
| Acceso, seguridad y RBAC | 2 h | Admin / Técnicos |
| Captura y validación | 6 h | Técnicos |
| Visor GIS | 3 h | Técnicos / Directivos |
| Reportes oficiales | 3 h | Técnicos / Directivos |
| Administración | 2 h | Administradores |
| Respaldos y CI/CD | 2 h | Administradores |
| Dashboards y KPIs | 2 h | Directivos |
| Evaluación y cierre | 2 h | Todos |

### 7. Cronograma
Jornada 1 (81–82), Jornada 2 (83–85), Jornada 3 (86–88), Jornada 4 (89–90).

### 8. Materiales
Manuales, presentaciones, guías rápidas, videos, entorno de práctica.

### 9. Evaluación
Ejercicio práctico (60 %), Cuestionario (20 %), Lista de verificación (20 %). Umbral ≥ 80 %.

### 10. Transferencia tecnológica
Código fuente, imágenes, BD, documentación, accesos. Propiedad intelectual al GAMLP.

### 11. Actas (modelo)
Acta de Transferencia Tecnológica.

### 12. Certificados (modelo)
Certificado de Participación.

### 13. Conclusión
Apropiación del SMIA por parte del GAMLP.

---

# Anexos

### Presentación de los anexos
| Anexo | Contenido |
| --- | --- |
| A | Entrevistas y sesiones de definición técnica (ET-01 a ET-10) |
| B | Extractos de entrevistas y observaciones técnicas |
| C | Catálogo de requerimientos (41 RF y RNF) |
| D | Backlog del producto y estimación |
| E | Matriz de trazabilidad |
| F | Matriz RACI completa |
| G | Registro de riesgos |
| H | Detalle presupuestario |
| I | Seguimiento del release (burndown) y cronograma |
| J | Acrónimos y siglas |
| K | Fuentes y documentos de referencia |

### Anexo A — Entrevistas y sesiones de definición técnica
ET-01 a ET-10 (Validación, Denuncias, MVP, Tiempo real, Historial, Roles, Offline, ETL, Responsabilidad, Accesibilidad).

### Anexo B — Extractos de entrevistas y observaciones técnicas
C.2.1 a C.2.12 (Centralización, Históricos, Interoperabilidad, Seguridad, Servicios, Persistencia, Normativa, Docker, Volúmenes, Secretos, Optimización, Versiones).

### Anexo C — Catálogo de requerimientos
C.1 Requisitos funcionales (41) y C.2 Requisitos no funcionales.

### Anexo D — Backlog del producto y estimación
172 SP, 41 HU, 5 sprints.

### Anexo E — Matriz de trazabilidad
Objetivo, RF, HU, Entrevista, Caso de prueba.

### Anexo F — Registro de riesgos
R1 a R8.

### Anexo G — Detalle presupuestario
RRHH y Consolidación.

### Anexo H — Seguimiento del release y cronograma
Cronograma maestro y Release burndown (Semanas 1-8).

### Anexo I — Acrónimos y siglas
SMIA, GAMLP, SMGA, MONICA, SIGIR, SNIA, ADSIB, ETL, GIS, ICA, MVP, RF/RNF, RTM, SP, RBAC, CI/CD.

### Anexo J — Fuentes y documentos de referencia
TDR, Guía de RF, Arquitectura, Manuales, Plantillas, Normativa (NB 62011, Ley 1333, Ley 755, TIC 337).
