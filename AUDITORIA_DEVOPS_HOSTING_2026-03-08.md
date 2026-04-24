# AUDITORÍA DEVOPS COMPLETA — HOSTING
**Fecha:** 8 de marzo de 2026  
**Modo:** Solo lectura (diagnóstico)  
**Alcance:** `/home/zts5eyzr4hri` (raíz del hosting)

---

## RESUMEN EJECUTIVO

| Métrica | Valor |
|---------|-------|
| **Espacio total home** | 26 GB |
| **Espacio partición** | 1008 GB (397 GB usados, 42%) |
| **Proyectos principales** | 8+ aplicaciones web |
| **Riesgos críticos** | 2 (logs gigantes, permisos moodledata) |
| **Oportunidad ahorro** | ~12–15 GB estimados |

---

## FASE 1 — ESTADO DEL SERVIDOR

### Sistema operativo
- **OS:** Linux (RHEL/CentOS 8, cPanel)
- **Hostname:** p3plmcpnl504280.prod.phx3.secureserver.net
- **Kernel:** 4.18.0-553.54.1.lve.el8.x86_64

### Recursos
| Recurso | Total | Usado | Disponible |
|---------|-------|-------|------------|
| **CPU** | 16 cores | Normal | — |
| **RAM** | 93 GiB | 13 GiB | 73 GiB |
| **Disco** | 1008 GB | 397 GB (42%) | 571 GB |

### Procesos activos (principales)
- **lsphp** — PHP/LiteSpeed (varios workers)
- **Cursor Server** — IDE remoto
- **git** — operaciones de control de versiones

**Procesos sospechosos:** ninguno detectado.

---

## FASE 2 — MAPEO DEL HOSTING

### Estructura principal

```
/home/zts5eyzr4hri/
├── public_html/          (8.1 GB) — Sitios web principales
├── RELATIC PANAMÁ */     (~6.5 GB) — Backups duplicados
├── moodledata/           (237 MB) — Moodle (_classroom)
├── relaticV1-deploy/     (130 MB) — Deploy Relatic
├── application_backups/ (90 MB)
├── tmp/                  (39 MB)
├── logs/                 (9 MB)
├── .cursor-server/       (6.7 GB) — Cursor IDE
├── .vscode-server/       (1.6 GB) — VS Code
├── .trash/               (949 MB) — Papelera
├── .antigravity-server/ (384 MB)
├── .nvm/                 (261 MB) — Node.js
└── [otros]
```

### Clasificación por tecnología

| Tecnología | Proyectos |
|------------|-----------|
| **PHP/OJS (PKP)** | _journals, _posters, _books, revistas.editorialecuador.org |
| **WordPress** | _blog |
| **Moodle** | _classroom |
| **PHP/Laravel-like** | _events (_crupe), api, relaticV1-deploy |
| **Estáticos** | _index, _protect |

### Carpetas huérfanas / incompletas
- **bfg/** — vacía (posible uso de BFG Repo-Cleaner)
- **devmoodledata/** — vacía (Moodle dev no usado)

---

## FASE 3 — ANÁLISIS DE ALMACENAMIENTO

### Top 30 carpetas más grandes

| # | Ruta | Tamaño |
|---|------|--------|
| 1 | /home/zts5eyzr4hri | 26 GB |
| 2 | public_html | 8.1 GB |
| 3 | .cursor-server | 6.7 GB |
| 4 | .cursor-server/data | 5.0 GB |
| 5 | .cursor-server/data/snapshots | 4.7 GB |
| 6 | .cursor-server/data/snapshots/roots/zts5eyzr4hri-e4389ba9 | 4.3 GB |
| 7 | .cursor-server/data/snapshots/roots/.../objects/pack | 4.2 GB |
| 8 | public_html/_events | 2.1 GB |
| 9 | public_html/_events/_crupe/api/uploads | 1.8 GB |
| 10 | RELATIC PANAMÁ 3-03-2026 | 1.7 GB |
| 11 | .cursor-server/bin/linux-x64 | 1.7 GB |
| 12 | .vscode-server | 1.6 GB |
| 13 | RELATIC PANAMÁ 23-01-2026 | 1.6 GB |
| 14 | RELATIC PANAMÁ 21-02-2026 | 1.6 GB |
| 15 | RELATIC PANAMÁ 10-02-2026 | 1.6 GB |
| 16 | public_html/_journals | 1.6 GB |
| 17 | public_html/dev/_journals | 1.5 GB |
| 18 | public_html/_posters | 1.4 GB |
| 19 | .vscode-server/cli/servers | 1.2 GB |
| 20 | .trash | 949 MB |
| 21 | public_html/revistas.editorialecuador.org | 614 MB |
| 22 | public_html/_posters/_files | 596 MB |
| 23 | public_html/_books | 488 MB |
| 24 | public_html/_classroom | 406 MB |
| 25 | .antigravity-server | 384 MB |
| 26 | public_html/dev/_journals/_files | 379 MB |
| 27 | public_html/_journals/_files | 375 MB |
| 28 | moodledata | 237 MB |
| 29 | relaticV1-deploy | 130 MB |
| 30 | application_backups | 90 MB |

### Archivos > 50 MB

| Archivo | Tamaño | Origen |
|---------|--------|--------|
| RELATIC PANAMÁ */backup_total.zip | 1.6–1.7 GB c/u | Backups manuales |
| _events/_crupe/api/uploads/68934cc16c168_1754483905.docx.zip | 855 MB | Upload de evento |
| .trash/.git.zip | 669 MB | Backup git en papelera |
| .cursor-server/.../pack-*.pack | 350–610 MB | Snapshots Cursor |
| public_html/_journals/error_log | 373 MB | **Log PHP** |
| public_html/dev/_journals/error_log | 372 MB | **Log PHP** |
| .git/objects/pack/pack-*.pack | 286 MB | Repo git principal |
| public_html/_posters/error_log | 243 MB | **Log PHP** |
| IPGeoDB.mmdb (×5 copias) | 126 MB c/u | Base geolocalización OJS |
| Binarios node/vscode | 93–121 MB | Herramientas dev |

### Archivos > 100 MB
Los mismos que > 50 MB, más varios packs de Cursor.

### Archivos > 500 MB
- backup_total.zip (×4 copias) — 1.6–1.7 GB c/u
- 68934cc16c168_1754483905.docx.zip — 855 MB
- .trash/.git.zip — 669 MB
- Varios pack-*.pack de Cursor — 350–610 MB

---

## FASE 4 — ARCHIVOS HUÉRFANOS

| Ubicación | Descripción |
|-----------|-------------|
| **bfg/** | Carpeta vacía, posible residuo de BFG Repo-Cleaner |
| **devmoodledata/** | Vacía, Moodle dev no configurado |
| **.trash/** | 949 MB: .git.zip, .git, .git.1 — residuos de operaciones |
| **RELATIC PANAMÁ 11-01-2026** | Backup antiguo (7 MB) vs ~1.6 GB de los demás |

---

## FASE 5 — ARCHIVOS REGENERABLES

| Tipo | Ubicación | Tamaño | Clasificación |
|------|------------|--------|----------------|
| **Cache OJS** | _journals, _posters, _books, revistas.../cache | ~290 MB | Probablemente seguro |
| **Cache Cursor** | .cursor-server/data/snapshots | ~4.7 GB | No eliminar (IDE) |
| **Logs Cursor** | .cursor-server/data/logs | ~200 MB | Seguro de eliminar (antiguos) |
| **node_modules** | .cursor-server, .antigravity-server, .vscode-server | Incluido en total | No eliminar |
| **vendor** | public_html, relaticV1-deploy | ~46 MB + 130 MB | Regenerable con composer |
| **.trash** | .trash | 949 MB | Seguro si no se necesita recuperar |
| **tmp** | tmp/ | 39 MB | Probablemente seguro |
| **moodledata/localcache** | moodledata/localcache | Parte de 237 MB | Regenerable |

---

## FASE 6 — DUPLICADOS

| Archivo/Contenido | Copias | Tamaño c/u | Impacto total |
|-------------------|--------|------------|---------------|
| **IPGeoDB.mmdb** | 5 | 126 MB | 630 MB |
| **backup_total.zip** (RELATIC) | 5 | 7 MB – 1.7 GB | ~6.5 GB |
| **pack-e742b2e5737ef...** (git OJS) | 4 | 131 MB | 524 MB |
| **_journals** (prod + dev) | 2 | ~1.5 GB | Duplicación intencional dev |

---

## FASE 7 — AUDITORÍA DE SEGURIDAD

### Patrones de malware PHP
- **base64_decode, gzinflate, str_rot13:** detectados en librerías legítimas (WordPress, Moodle, PKP/OJS, PHPMailer, PHPSpreadsheet). **Sin evidencia de malware.**

### Archivos por nombre (shell.php, cmd.php, upload.php)
- `_classroom/webservice/upload.php` — Moodle
- `_classroom/cohort/upload.php` — Moodle
- `_blog/wp-admin/upload.php` — WordPress
- `_blog/wp-includes/Text/Diff/Engine/shell.php` — WordPress (Diff)
- `_events/_crupe/api/upload.php` — **Custom:** valida extensiones, genera nombres únicos. Revisar que uploads/ no sea ejecutable.

### PHP en ubicaciones sensibles
- `*/assets/*.php` — WordPress y Symfony (legítimos)
- `symfony-ghost.svg.php` — recurso Symfony

### Conclusión seguridad PHP
No se detectó malware. Los patrones encontrados pertenecen a frameworks conocidos.

---

## FASE 8 — PERMISOS

### Permisos 777
- **Ningún archivo** con 777.

### Permisos excesivos (directorios)
- **moodledata/** y subdirectorios — 777 (común en Moodle para uploads/cache). **Riesgo medio:** permite escritura a cualquier usuario del sistema.

### Archivos con escritura para otros (o+w)
- Archivos en `.cursor-server/data/User/History`
- Archivos en `moodledata/localcache` (cache Moodle)

---

## FASE 9 — ARCHIVOS MODIFICADOS RECIENTEMENTE

| Período | Cantidad |
|---------|----------|
| Últimas 24 h | 2,007 |
| Últimos 7 días | 14,319 |
| Últimos 30 días | 73,886 |

Principales zonas de modificación reciente: `dev/_journals`, cache, logs, scheduledTaskLogs.

---

## FASE 10 — DEPENDENCIAS PESADAS

| Carpeta | Tamaño | Duplicaciones | Regenerable |
|---------|--------|---------------|-------------|
| .cursor-server | 6.7 GB | — | No |
| .vscode-server | 1.6 GB | Varias versiones | No |
| .antigravity-server | 384 MB | — | No |
| .nvm | 261 MB | — | Sí (reinstalar Node) |
| public_html/vendor | 46 MB | — | Sí (composer install) |
| relaticV1-deploy/vendor | ~80 MB | — | Sí |

---

## FASE 11 — LOGS GIGANTES

| Archivo | Tamaño | Acción recomendada |
|---------|--------|---------------------|
| public_html/_journals/error_log | **373 MB** | Vaciar o rotar |
| public_html/dev/_journals/error_log | **372 MB** | Vaciar o rotar |
| public_html/_posters/error_log | **243 MB** | Vaciar o rotar |
| .cursor-server/.../Cursor Indexing & Retrieval.*.log | 24–25 MB | Eliminar sesiones antiguas |

**Total logs PHP:** ~988 MB. Rotación recomendada.

---

## FASE 12 — RENDIMIENTO

- No se detectaron scripts con consumo anómalo de CPU.
- Procesos lsphp normales para hosting compartido.

---

## FASE 13 — EVALUACIÓN DE IMPACTO

Antes de eliminar o modificar:
- **public_html/** — producción activa. No tocar sin backup.
- **dev/** — entorno de desarrollo. Revisar antes de limpiar.
- **RELATIC PANAMÁ *** — backups. Conservar al menos el más reciente.
- **.cursor-server, .vscode-server** — herramientas de desarrollo. Mantener si se usan.

---

## REPORTE FINAL — RECOMENDACIONES

### Prioridad alta

| Acción | Impacto almacenamiento | Riesgo |
|--------|-------------------------|--------|
| Vaciar/rotar error_log de _journals, dev/_journals, _posters | ~988 MB | Bajo |
| Revisar y configurar rotación de logs PHP (logrotate) | Evita crecimiento futuro | Bajo |

### Prioridad media

| Acción | Impacto almacenamiento | Riesgo |
|--------|-------------------------|--------|
| Eliminar backups RELATIC antiguos (conservar 1–2 recientes) | ~4–5 GB | Medio (verificar que no se necesiten) |
| Limpiar .trash (si no se necesita recuperar) | 949 MB | Bajo |
| Eliminar carpeta bfg/ vacía | Mínimo | Bajo |
| Evaluar devmoodledata/ si no se usa | Mínimo | Bajo |

### Prioridad baja

| Acción | Impacto almacenamiento | Riesgo |
|--------|-------------------------|--------|
| Unificar IPGeoDB.mmdb (symlink o copia única) | ~500 MB | Medio (requiere cambios en OJS) |
| Limpiar logs antiguos de Cursor | ~200 MB | Bajo |
| Revisar permisos moodledata (ajustar a 755/775) | — | Medio (puede afectar Moodle) |

### No recomendado sin análisis previo

- Eliminar .cursor-server / .vscode-server (herramientas activas)
- Eliminar public_html/dev (entorno de desarrollo)
- Eliminar vendor sin plan de regeneración

---

## ANEXO — ESTRUCTURA public_html

```
public_html/
├── api/              — API Relatic
├── assets/
├── _blog/            — WordPress
├── _books/           — OJS (libros)
├── _classroom/       — Moodle
├── _events/           — Eventos (_crupe)
├── _index/
├── _journals/        — OJS (revistas) — PRODUCCIÓN
├── _posters/         — OJS (pósters)
├── _protect/
├── dev/              — Entorno desarrollo
│   ├── _classroom/
│   └── _journals/
├── editorialecuador.org/
├── revistas.editorialecuador.org/  — OJS
├── revistasrelatic.org/
├── vendor/           — Composer (compartido)
└── [scripts PHP varios]
```

---

*Auditoría realizada en modo solo lectura. No se modificó ningún archivo.*
