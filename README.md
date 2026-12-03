# Tema Nemesis — Nemesis & Unica

Tema de Moodle 5.3 para licenciaturas y maestrías. Es un tema hijo de **Boost**: hereda todo de Boost y cambia la apariencia con la marca Nemesis & Unica.

- **Colores:** azul marino #063370 (el del logo) y dorado #C9A24B.
- **Tipografías:** Poppins para la interfaz y Playfair Display para los títulos.

## Qué cambia

| Pantalla | Qué tiene |
|---|---|
| Inicio de sesión | Panel de bienvenida azul con el monograma, título, texto y tres puntos destacados. Si se sube una foto, va de fondo. |
| Portada (`site-index`) | Presentación (fondo azul con el monograma, o la foto que se suba), botón de ingreso, tres beneficios, hasta seis programas y una franja de contacto (solo con los datos que se escriban). |
| Tablero (`my-index`) | Saludo según la hora, cantidad de cursos activos y accesos rápidos a cursos, calendario, notas y mensajes. |
| Página del curso (`course-view`) | Cabecera con la imagen del curso, la categoría, las fechas y el progreso del estudiante, si el curso usa finalización. |
| Resto de Moodle | Estilo general de Boost con los colores, tipografías y bordes de la marca. |

Todos los textos, las imágenes y los programas se editan en **Administración del sitio > Apariencia > Temas > Nemesis**. Un texto vacío usa el texto por defecto.

## Estructura

```
version.php, config.php, lib.php, settings.php
classes/local/contenido.php        Datos de cada pantalla (portada, tablero, curso, login)
classes/output/core_renderer.php   Logo de la marca por defecto
layout/drawers.php, layout/login.php   Copias de Boost 5.3 con lo mínimo agregado
templates/                         drawers (copia de Boost), portada, portada_contacto, tablero, curso
templates/core/login_panel.mustache  Panel izquierdo del inicio de sesión
templates/core/email_html.mustache   Marco con la marca para todos los correos en HTML
scss/pre.scss                      Variables de marca
scss/nemesis.scss                  Diseño
fonts/                             Poppins y Playfair Display (licencia SIL OFL 1.1)
pix/                               Logo azul, monograma blanco (fondos oscuros) y captura del tema
lang/es, lang/en                   Textos
```

## Correos

`templates/core/email_html.mustache` envuelve **todos** los correos en HTML que envía Moodle: encabezado azul con el monograma, cuerpo en tarjeta blanca, botón "Ir a la plataforma" y pie. El cuerpo lo sigue armando Moodle (o el módulo que envía el correo).

El **texto** del correo de credenciales no está en el tema: se cambia en **Administración del sitio > Idioma > Personalización del idioma > Español (es) > core (moodle.php)**. Va en una sola línea, porque Moodle convierte cada salto de línea en un `<br>`.

- `newusernewpasswordsubj` (asunto; Moodle le antepone el nombre del sitio):

```
Tus datos de acceso
```

- `newusernewpasswordtext` (cuerpo):

```
<p>Hola, <strong>{$a->firstname}</strong>:</p><p>Te damos la bienvenida a <strong>{$a->sitename}</strong>. Ya creamos tu cuenta en el aula virtual y estos son tus datos de acceso:</p><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 4px 0 20px; background-color: #F5F7FA; border: 1px solid #E1E6EE; border-left: 4px solid #C9A24B; border-radius: 10px;"><tr><td style="padding: 16px 20px; font-family: Arial, Helvetica, sans-serif; font-size: 15px; line-height: 2; color: #1B2433;"><span style="color: #5C6577;">Usuario:</span> <strong style="font-family: Consolas, 'Courier New', monospace; font-size: 16px; color: #063370;">{$a->username}</strong><br><span style="color: #5C6577;">Contraseña temporal:</span> <strong style="font-family: Consolas, 'Courier New', monospace; font-size: 16px; color: #063370;">{$a->newpassword}</strong></td></tr></table><p>Por tu seguridad, la primera vez que ingreses te pediremos cambiar esta contraseña por una que solo tú conozcas.</p><p><a href="{$a->link}">Ingresa aquí a {$a->sitename}</a></p><p style="font-size: 13px; color: #5C6577;">Si el enlace no funciona, copia esta dirección en tu navegador: {$a->link}</p><p>Saludos,<br>{$a->signoff}</p>
```

## Instalación en el servidor

El tema va en `public/theme/nemesis`, porque desde Moodle 5.1 los plugins están dentro de `public/`.

```bash
cd /var/www/istc/nemesis/moodle/public/theme
git clone <URL-DEL-REPOSITORIO> nemesis

# Que el git de Moodle ignore la carpeta del tema
cd /var/www/istc/nemesis/moodle
echo "public/theme/nemesis/" >> .git/info/exclude

# Instalar el plugin, activarlo como tema del sitio y limpiar la caché
sudo -u www-data php8.3 admin/cli/upgrade.php --non-interactive
sudo -u www-data php8.3 admin/cli/cfg.php --name=theme --set=nemesis
sudo -u www-data php8.3 admin/cli/purge_caches.php
```

## Actualizar

```bash
cd /var/www/istc/nemesis/moodle/public/theme/nemesis && git pull
cd /var/www/istc/nemesis/moodle
sudo -u www-data php8.3 admin/cli/upgrade.php --non-interactive
sudo -u www-data php8.3 admin/cli/purge_caches.php
```

## Volver a Boost (si algo falla)

```bash
cd /var/www/istc/nemesis/moodle
sudo -u www-data php8.3 admin/cli/cfg.php --name=theme --set=boost
sudo -u www-data php8.3 admin/cli/purge_caches.php
```

## Al actualizar Moodle

`layout/drawers.php`, `layout/login.php` y `templates/drawers.mustache` son copias de Boost 5.3. Si una actualización de Moodle cambia esos archivos en Boost, hay que copiar los cambios aquí y conservar las líneas marcadas con "nemesis".
