# Solución de Problemas - Plugin de Certificado de Publicación

## Problema: La publicación se queda recargando / tarda mucho

### ✅ SOLUCIONADO
El plugin ahora envía correos de forma **asíncrona** usando Jobs de Laravel. Esto significa que:
- La publicación se completa inmediatamente
- Los correos se envían en segundo plano sin bloquear la interfaz
- Si hay problemas con el SMTP, no afectará la publicación

## Problema: Los correos no están llegando

### Diagnóstico
Los logs muestran errores de conexión SMTP:
```
Connection could not be established with host "smtpout.secureserver.net:587": 
Connection timed out
```

### Posibles causas y soluciones

#### 1. Problema de conectividad del servidor SMTP
El servidor `smtpout.secureserver.net` puede estar:
- Bloqueado por firewall
- Con problemas de conectividad desde tu servidor
- Requiriendo una IP específica autorizada

**Solución:**
- Verifica que tu servidor pueda conectarse al puerto 587 de `smtpout.secureserver.net`
- Prueba desde la línea de comandos:
  ```bash
  telnet smtpout.secureserver.net 587
  # O
  nc -zv smtpout.secureserver.net 587
  ```

#### 2. Configuración SMTP incorrecta
Verifica en `config.inc.php`:
```php
[email]
default = smtp
smtp = On
smtp_server = smtpout.secureserver.net
smtp_port = 587
smtp_auth = PLAIN  # O TLS, SSL según tu proveedor
smtp_username = desarrolloyoperaciones@relaticpanama.org
smtp_password = Java.2022
```

**Posibles ajustes:**
- Cambiar `smtp_auth` a `TLS` o `SSL` según lo que requiera tu proveedor
- Verificar que el puerto sea el correcto (587 para TLS, 465 para SSL, 25 para sin encriptación)
- Verificar credenciales

#### 3. Timeout muy corto
Si el servidor SMTP responde lento, puedes aumentar el timeout.

**Solución temporal:** El plugin ahora usa Jobs asíncronos, así que el timeout no afectará la publicación, pero los correos pueden fallar si el SMTP es muy lento.

#### 4. Verificar logs
Revisa los logs para ver errores específicos:
```bash
# Log del plugin
tail -f cache/publication_certificate.log

# Log de errores de PHP
tail -f error_log | grep -i smtp
```

### Verificar que los Jobs se están ejecutando

Los correos ahora se envían mediante Jobs. Verifica que Laravel esté procesando la cola:

```bash
# Ver jobs en cola
php artisan queue:work --once

# O ejecutar el worker continuamente (en producción usar supervisor)
php artisan queue:work
```

En OJS, los jobs se procesan automáticamente cuando hay actividad en el sitio, pero puedes ejecutarlos manualmente.

## Verificar el estado del envío

1. **Revisar el log del plugin:**
   ```bash
   cat cache/publication_certificate.log
   ```
   
   Deberías ver mensajes como:
   ```
   → RESUMEN: X correos encolados para envío asíncrono
   Job: ✓ Correo enviado exitosamente a email@ejemplo.com
   ```

2. **Revisar la tabla de jobs:**
   ```sql
   SELECT * FROM jobs ORDER BY id DESC LIMIT 10;
   SELECT * FROM failed_jobs ORDER BY id DESC LIMIT 10;
   ```

## Prueba manual del envío

Puedes probar el envío manualmente sin publicar un artículo:

```bash
php plugins/generic/publicationCertificate/sendTestEmail.php [email_destino]
```

Esto te ayudará a diagnosticar si el problema es del SMTP o del plugin.

## Contactar al proveedor de hosting

Si el problema persiste, contacta a tu proveedor de hosting (GoDaddy en este caso) y pregunta:
1. ¿Hay restricciones de firewall para conexiones SMTP salientes?
2. ¿Necesitan autorizar la IP de tu servidor?
3. ¿Cuál es la configuración SMTP recomendada para servidores compartidos?

## Alternativa: Usar otro servidor SMTP

Si `smtpout.secureserver.net` sigue dando problemas, puedes usar otro servidor SMTP:
- Gmail SMTP (requiere configuración especial)
- SendGrid
- Mailgun
- Amazon SES
- Otro servidor SMTP de tu proveedor

Solo necesitas actualizar la configuración en `config.inc.php`.

