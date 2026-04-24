# Plugin de Certificado de Publicación

## Descripción

Este plugin envía automáticamente un certificado de publicación por correo electrónico a los autores cuando su artículo es publicado oficialmente en OJS.

## Características

- Envío automático de certificados de publicación cuando un artículo es publicado
- Incluye todas las variables necesarias: DOI, ISSN, fecha de publicación, autores con ORCID, páginas, etc.
- Personalizable a través de las plantillas de correo de OJS
- Compatible con OJS 3.4.0.8

## Instalación

### Paso 1: Verificar estructura de archivos

Asegúrate de que todos los archivos del plugin estén en su lugar:

```
plugins/generic/publicationCertificate/
├── PublicationCertificatePlugin.php
├── version.xml
├── emailTemplates.xml
├── classes/
│   ├── PublicationCertificateMailable.php
│   └── PublicationCertificateEmailVariable.php
├── locale/
│   ├── es_ES/
│   │   └── locale.po
│   └── en_US/
│       └── locale.po
└── README.md
```

### Paso 2: Instalar el plugin

1. Accede al panel de administración de OJS
2. Ve a **Configuración > Plugins > Plugins Genéricos**
3. Busca "Certificado de Publicación" en la lista
4. Haz clic en **Habilitar** para activar el plugin

### Paso 3: Verificar la plantilla de correo

1. Ve a **Configuración > Flujo de trabajo > Correos electrónicos**
2. Busca la plantilla "Certificado de Publicación" (PUBLICATION_CERTIFICATE)
3. Verifica que esté habilitada
4. Personaliza el contenido según tus necesidades

### Paso 4: Probar el plugin

1. Publica un artículo de prueba
2. Verifica que el correo se envíe automáticamente a los autores
3. Revisa que todas las variables se reemplacen correctamente

## Variables Disponibles

El plugin proporciona las siguientes variables personalizadas:

- `{$currentDate}` - Fecha actual del sistema
- `{$journalIssn}` - ISSN de la revista (online o print)
- `{$issueVolume}` - Volumen del número
- `{$issueNumber}` - Número del issue
- `{$issueYear}` - Año del número
- `{$publicationDate}` - Fecha exacta de publicación del artículo
- `{$authorsWithOrcid}` - Lista completa de autores con ORCID y afiliación
- `{$articleDoi}` - DOI del artículo
- `{$startingPage}` - Página inicial del artículo
- `{$endingPage}` - Página final del artículo
- `{$editorRole}` - Cargo/título del editor

Además, puedes usar todas las variables estándar de OJS:
- `{$recipientName}` - Nombre del autor
- `{$submissionTitle}` - Título del artículo
- `{$contextName}` - Nombre de la revista
- `{$submissionPublishedUrl}` - URL del artículo publicado
- `{$senderName}` - Nombre del editor
- `{$senderEmail}` - Correo electrónico del editor

## Desinstalación / Reversión

### Método 1: Deshabilitar el plugin (Recomendado)

1. Ve a **Configuración > Plugins > Plugins Genéricos**
2. Busca "Certificado de Publicación"
3. Haz clic en **Deshabilitar**

Esto detendrá el envío automático de correos sin eliminar los archivos.

### Método 2: Eliminar completamente el plugin

**ADVERTENCIA: Esto eliminará todos los archivos del plugin.**

1. Deshabilita el plugin primero (ver Método 1)
2. Elimina el directorio completo:
   ```bash
   rm -rf plugins/generic/publicationCertificate
   ```
3. Limpia la caché de OJS:
   ```bash
   php tools/rebuildSearchIndex.php
   ```

### Método 3: Reversión de cambios en base de datos

Si necesitas eliminar las plantillas de correo creadas:

1. Accede a la base de datos MySQL
2. Ejecuta las siguientes consultas (reemplaza `PUBLICATION_CERTIFICATE` con el email_key):

```sql
-- Eliminar configuración de la plantilla
DELETE FROM email_templates WHERE email_key = 'PUBLICATION_CERTIFICATE';

-- Eliminar contenido de la plantilla
DELETE FROM email_templates_settings WHERE email_id IN (
    SELECT email_id FROM email_templates WHERE email_key = 'PUBLICATION_CERTIFICATE'
);

-- Eliminar datos por defecto (si existen)
DELETE FROM email_templates_default_data WHERE email_key = 'PUBLICATION_CERTIFICATE';
```

## Solución de Problemas

### El correo no se envía

1. Verifica que el plugin esté habilitado
2. Verifica que la plantilla de correo esté habilitada
3. Revisa los logs de error de PHP (`error_log`)
4. Verifica la configuración de correo de OJS

### Las variables no se reemplazan

1. Verifica que estés usando la sintaxis correcta: `{$variableName}`
2. Asegúrate de que el artículo tenga todos los datos necesarios (DOI, páginas, etc.)
3. Revisa que el issue esté correctamente asociado al artículo

### Error al publicar artículo

1. Revisa los logs de error
2. Verifica que todos los archivos del plugin estén presentes
3. Asegúrate de que los permisos de archivos sean correctos

## Archivos Modificados/Creados

### Archivos Nuevos (Plugin)
- `plugins/generic/publicationCertificate/PublicationCertificatePlugin.php`
- `plugins/generic/publicationCertificate/version.xml`
- `plugins/generic/publicationCertificate/emailTemplates.xml`
- `plugins/generic/publicationCertificate/classes/PublicationCertificateMailable.php`
- `plugins/generic/publicationCertificate/classes/PublicationCertificateEmailVariable.php`
- `plugins/generic/publicationCertificate/locale/es_ES/locale.po`
- `plugins/generic/publicationCertificate/locale/en_US/locale.po`

### Archivos NO Modificados
- **No se modifican archivos del core de OJS**
- **No se modifican archivos de otros plugins**
- El plugin es completamente independiente y seguro

## Soporte

Para reportar problemas o solicitar ayuda:
1. Revisa los logs de error de PHP
2. Verifica la configuración del plugin
3. Consulta la documentación de OJS sobre plugins

## Versión

- Versión del plugin: 1.0.0
- Compatible con: OJS 3.4.0.8
- Fecha de creación: 2024-01-01

