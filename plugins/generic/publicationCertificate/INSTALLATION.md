# Guía de Instalación - Plugin Certificado de Publicación

## Resumen

Este plugin envía automáticamente certificados de publicación por correo electrónico a los autores cuando sus artículos son publicados oficialmente en OJS 3.4.0.8.

## Archivos Creados

### Estructura del Plugin

```
plugins/generic/publicationCertificate/
├── PublicationCertificatePlugin.php      # Plugin principal
├── version.xml                           # Información de versión
├── emailTemplates.xml                    # Registro de plantilla de correo
├── README.md                             # Documentación general
├── INSTALLATION.md                        # Esta guía
├── REVERSION.md                          # Guía de reversión
├── classes/
│   ├── PublicationCertificateMailable.php           # Clase de correo
│   └── PublicationCertificateEmailVariable.php      # Variables personalizadas
└── locale/
    ├── es_ES/
    │   └── locale.po                      # Traducciones en español
    └── en_US/
        └── locale.po                      # Traducciones en inglés
```

## Instalación Paso a Paso

### Paso 1: Verificar Archivos

Asegúrate de que todos los archivos estén presentes:

```bash
cd /home/zts5eyzr4hri/public_html/relaticpanama.org/_journals
ls -la plugins/generic/publicationCertificate/
```

Debes ver todos los archivos listados arriba.

### Paso 2: Verificar Permisos

```bash
# Los archivos deben ser legibles por el servidor web
chmod -R 755 plugins/generic/publicationCertificate/
```

### Paso 3: Instalar el Plugin desde OJS

1. **Accede al panel de administración:**
   - URL: `https://tu-dominio.com/index.php/[ruta-journal]/management`

2. **Navega a Plugins:**
   - Menú: **Configuración > Plugins**
   - Pestaña: **Plugins Genéricos**

3. **Busca el plugin:**
   - Busca "Certificado de Publicación" o "Publication Certificate"

4. **Habilita el plugin:**
   - Haz clic en el botón **Habilitar**

5. **Verifica la instalación:**
   - El plugin debe aparecer como "Habilitado"
   - No debe haber errores en la página

### Paso 4: Verificar la Plantilla de Correo

1. **Navega a Correos Electrónicos:**
   - Menú: **Configuración > Flujo de trabajo > Correos electrónicos**

2. **Busca la plantilla:**
   - Busca "Certificado de Publicación" o "PUBLICATION_CERTIFICATE"

3. **Verifica el estado:**
   - Debe estar habilitada por defecto
   - Debe tener asunto y cuerpo predefinidos

4. **Personaliza si es necesario:**
   - Puedes editar el asunto y cuerpo
   - Usa las variables disponibles (ver más abajo)

### Paso 5: Probar el Plugin

1. **Publica un artículo de prueba:**
   - Crea o usa un artículo existente
   - Asegúrate de que tenga:
     - Autores con correo electrónico
     - DOI (si está disponible)
     - Páginas (si aplica)
     - Issue asociado

2. **Publica el artículo:**
   - Ve al flujo de trabajo del artículo
   - Publica el artículo oficialmente

3. **Verifica el correo:**
   - Revisa el correo de los autores
   - Verifica que todas las variables se reemplacen correctamente

## Variables Disponibles

### Variables Personalizadas (11 nuevas)

- `{$currentDate}` - Fecha actual (DD/MM/YYYY)
- `{$journalIssn}` - ISSN de la revista
- `{$issueVolume}` - Volumen del número
- `{$issueNumber}` - Número del issue
- `{$issueYear}` - Año del número
- `{$publicationDate}` - Fecha de publicación (DD/MM/YYYY)
- `{$authorsWithOrcid}` - Autores con ORCID y afiliación
- `{$articleDoi}` - DOI del artículo
- `{$startingPage}` - Página inicial
- `{$endingPage}` - Página final
- `{$editorRole}` - Cargo del editor

### Variables Estándar de OJS

- `{$recipientName}` - Nombre del autor
- `{$submissionTitle}` - Título del artículo
- `{$contextName}` - Nombre de la revista
- `{$submissionPublishedUrl}` - URL del artículo publicado
- `{$senderName}` - Nombre del editor
- `{$senderEmail}` - Correo del editor

## Configuración Adicional

### Personalizar el Remitente

El plugin usa por defecto el contacto de la revista. Para cambiar:

1. Ve a **Configuración > Revista > Contacto**
2. Actualiza el nombre y correo del contacto
3. El plugin usará estos datos automáticamente

### Personalizar la Plantilla

1. Ve a **Configuración > Flujo de trabajo > Correos electrónicos**
2. Busca "Certificado de Publicación"
3. Haz clic en **Editar**
4. Modifica el asunto y cuerpo según tus necesidades
5. Guarda los cambios

## Solución de Problemas

### El plugin no aparece en la lista

**Solución:**
```bash
# Verifica que los archivos existan
ls -la plugins/generic/publicationCertificate/PublicationCertificatePlugin.php

# Verifica permisos
chmod 644 plugins/generic/publicationCertificate/PublicationCertificatePlugin.php

# Limpia la caché
rm -rf cache/t_* cache/fc-*
```

### El correo no se envía

**Verificaciones:**
1. ¿El plugin está habilitado?
2. ¿La plantilla de correo está habilitada?
3. ¿El artículo tiene autores con correo?
4. ¿La configuración de correo de OJS es correcta?

**Revisar logs:**
```bash
tail -f error_log
# Busca mensajes relacionados con "PublicationCertificatePlugin"
```

### Las variables no se reemplazan

**Verificaciones:**
1. ¿Estás usando la sintaxis correcta? `{$variableName}`
2. ¿El artículo tiene todos los datos necesarios?
3. ¿El issue está correctamente asociado?

## Desinstalación

Ver `REVERSION.md` para instrucciones completas de reversión.

**Método rápido:**
1. Ve a **Configuración > Plugins > Plugins Genéricos**
2. Busca "Certificado de Publicación"
3. Haz clic en **Deshabilitar**

## Soporte

Para problemas o preguntas:
1. Revisa los logs de error
2. Consulta `README.md` y `REVERSION.md`
3. Verifica la configuración del plugin

## Notas de Seguridad

- ✅ El plugin NO modifica archivos del core de OJS
- ✅ El plugin NO afecta otros plugins
- ✅ El plugin es completamente reversible
- ✅ No se requieren cambios en la base de datos manualmente

## Versión

- **Versión del plugin:** 1.0.0
- **Compatible con:** OJS 3.4.0.8
- **Fecha de creación:** 2024-01-01

