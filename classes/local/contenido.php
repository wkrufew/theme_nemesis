<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_nemesis\local;

use core\url;

/**
 * Datos de las pantallas con diseño propio: portada, tablero, curso e inicio de sesión.
 *
 * Todo texto sale de la configuración del tema; si un campo se deja vacío, se usa el texto
 * por defecto del paquete de idioma. Los textos se escapan en las plantillas (no aceptan HTML).
 *
 * @package    theme_nemesis
 * @copyright  2026 IST Cumandá
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class contenido {

    /** Datos de contacto por defecto (los oficiales del instituto). */
    private const CORREO = 'institutosuperiortecnologicocu@gmail.com';
    /** Teléfono por defecto. */
    private const TELEFONO = '+593 98 489 7818';
    /** WhatsApp por defecto (solo números, con código de país). */
    private const WHATSAPP = '593984897818';
    /** Dirección por defecto. */
    private const DIRECCION = 'Barrio Los Artesanos, Av. 10 de Agosto, vía Suncamal — Cumandá, Chimborazo';

    /**
     * Lo que necesita el layout "drawers" de la página actual. Vacío si la página no tiene diseño propio.
     *
     * @param \moodle_page $page
     * @param \renderer_base $output
     * @return array
     */
    public static function para_pagina($page, $output): array {
        if ($page->pagelayout === 'frontpage' && $page->pagetype === 'site-index') {
            return ['landing' => self::portada($page->theme, $output), 'clase' => 'nemesis-landing'];
        }

        if ($page->pagelayout === 'mydashboard' && $page->pagetype === 'my-index' && isloggedin() && !isguestuser()) {
            return ['tablero' => self::tablero(), 'clase' => 'nemesis-dashboard'];
        }

        if ($page->pagelayout === 'course' && !empty($page->course->id) && $page->course->id != SITEID
                && strpos($page->pagetype, 'course-view') === 0) {
            return ['curso' => self::curso($page->course, $output), 'clase' => 'nemesis-course'];
        }

        return [];
    }

    /**
     * Panel de bienvenida del inicio de sesión.
     *
     * @param \theme_config $theme
     * @param \renderer_base $output
     * @return array
     */
    public static function login($theme, $output): array {
        $imagen = $theme->setting_file_url('loginbackgroundimage', 'loginbackgroundimage')
            ?: $output->image_url('hero', 'theme')->out(false);

        $puntos = [];
        foreach (self::beneficios($theme) as $beneficio) {
            $puntos[] = $beneficio['titulo'];
        }
        $logo = $output->get_logo_url();

        return [
            'titulo' => self::ajuste($theme, 'logintitulo', get_string('def_logintitulo', 'theme_nemesis')),
            'texto' => self::ajuste($theme, 'logintexto', get_string('def_logintexto', 'theme_nemesis')),
            'imagen' => $imagen,
            'logo' => $logo ? $logo->out(false) : $output->image_url('logo', 'theme')->out(false),
            'puntos' => $puntos,
            'anio' => date('Y'),
        ];
    }

    /**
     * Portada pública: presentación, beneficios, programas y contacto.
     *
     * @param \theme_config $theme
     * @param \renderer_base $output
     * @return array
     */
    private static function portada($theme, $output): array {
        $imagen = $theme->setting_file_url('heroimage', 'heroimage')
            ?: $output->image_url('hero', 'theme')->out(false);

        $programas = self::programas($theme);
        $contacto = self::contacto($theme);
        $logueado = isloggedin() && !isguestuser();

        return [
            'etiqueta' => self::ajuste($theme, 'heroetiqueta', get_string('def_heroetiqueta', 'theme_nemesis')),
            'titulo' => self::ajuste($theme, 'herotitulo', get_string('def_herotitulo', 'theme_nemesis')),
            'subtitulo' => self::ajuste($theme, 'herosubtitulo', get_string('def_herosubtitulo', 'theme_nemesis')),
            'boton' => self::ajuste($theme, 'heroboton', get_string('def_heroboton', 'theme_nemesis')),
            'imagen' => $imagen,
            'logueado' => $logueado,
            'loginurl' => (new url('/login/index.php'))->out(false),
            'miareaurl' => (new url('/my/'))->out(false),
            'beneficios' => self::beneficios($theme),
            'programas' => $programas,
            'hayprogramas' => !empty($programas),
            'contacto' => $contacto,
            'haycontacto' => !empty($contacto['items']),
        ];
    }

    /**
     * Los beneficios ("por qué estudiar con nosotros"), cada uno con su ícono.
     *
     * @param \theme_config $theme
     * @return array
     */
    private static function beneficios($theme): array {
        $iconos = [1 => 'esreloj', 2 => 'esdocente', 3 => 'esprogreso'];
        $lista = [];
        for ($n = 1; $n <= THEME_NEMESIS_BENEFICIOS; $n++) {
            $lista[] = [
                'titulo' => self::ajuste($theme, "beneficio{$n}titulo", get_string("def_beneficio{$n}titulo", 'theme_nemesis')),
                'texto' => self::ajuste($theme, "beneficio{$n}texto", get_string("def_beneficio{$n}texto", 'theme_nemesis')),
                $iconos[$n] => true,
            ];
        }
        return $lista;
    }

    /**
     * Programas configurados (solo los que tienen nombre). Sin programas, la sección no se muestra.
     *
     * @param \theme_config $theme
     * @return array
     */
    private static function programas($theme): array {
        $tipos = ['licenciatura', 'maestria', 'especializacion', 'curso'];
        $lista = [];
        for ($n = 1; $n <= THEME_NEMESIS_PROGRAMAS; $n++) {
            $titulo = self::ajuste($theme, "programa{$n}titulo");
            if ($titulo === '') {
                continue;
            }
            $tipo = self::ajuste($theme, "programa{$n}tipo", 'licenciatura');
            if (!in_array($tipo, $tipos, true)) {
                $tipo = 'licenciatura';
            }
            $modalidad = self::ajuste($theme, "programa{$n}modalidad");
            $duracion = self::ajuste($theme, "programa{$n}duracion");
            $lista[] = [
                'titulo' => $titulo,
                'tipo' => get_string('tipo' . $tipo, 'theme_nemesis'),
                'esmaestria' => $tipo === 'maestria',
                'meta' => implode(' · ', array_filter([$modalidad, $duracion])),
                'descripcion' => self::ajuste($theme, "programa{$n}descripcion"),
                'enlace' => self::ajuste($theme, "programa{$n}enlace"),
                'imagen' => $theme->setting_file_url("programa{$n}imagen", "programa{$n}imagen"),
                'inicial' => \core_text::strtoupper(\core_text::substr($titulo, 0, 1)),
            ];
        }
        return $lista;
    }

    /**
     * Datos de contacto con sus enlaces (correo, teléfono, WhatsApp, dirección, horario).
     *
     * @param \theme_config $theme
     * @return array
     */
    private static function contacto($theme): array {
        // Vacío = dato oficial del instituto; "-" = no mostrar ese dato.
        $oculto = fn(string $valor): string => $valor === '-' ? '' : $valor;
        $correo = $oculto(self::ajuste($theme, 'contactocorreo', self::CORREO));
        $telefono = $oculto(self::ajuste($theme, 'contactotelefono', self::TELEFONO));
        $whatsapp = preg_replace('/\D+/', '', $oculto(self::ajuste($theme, 'contactowhatsapp', self::WHATSAPP)));
        $direccion = $oculto(self::ajuste($theme, 'contactodireccion', self::DIRECCION));
        $horario = $oculto(self::ajuste($theme, 'contactohorario'));

        $items = [];
        if ($correo !== '' && validate_email($correo)) {
            $items[] = ['etiqueta' => get_string('correo', 'theme_nemesis'), 'valor' => $correo,
                'enlace' => 'mailto:' . $correo, 'escorreo' => true];
        }
        if ($telefono !== '') {
            $items[] = ['etiqueta' => get_string('telefono', 'theme_nemesis'), 'valor' => $telefono,
                'enlace' => 'tel:' . preg_replace('/[^\d+]/', '', $telefono), 'estelefono' => true];
        }
        if ($whatsapp !== '') {
            $items[] = ['etiqueta' => get_string('whatsapp', 'theme_nemesis'), 'valor' => get_string('escribenos', 'theme_nemesis'),
                'enlace' => 'https://wa.me/' . $whatsapp, 'externo' => true, 'eswhatsapp' => true];
        }
        if ($direccion !== '') {
            $items[] = ['etiqueta' => get_string('direccion', 'theme_nemesis'), 'valor' => $direccion, 'esdireccion' => true];
        }
        if ($horario !== '') {
            $items[] = ['etiqueta' => get_string('horario', 'theme_nemesis'), 'valor' => $horario, 'eshorario' => true];
        }

        return [
            'titulo' => self::ajuste($theme, 'contactotitulo', get_string('def_contactotitulo', 'theme_nemesis')),
            'texto' => self::ajuste($theme, 'contactotexto', get_string('def_contactotexto', 'theme_nemesis')),
            'items' => $items,
        ];
    }

    /**
     * Saludo del tablero según la hora del estudiante, con accesos rápidos.
     *
     * @return array
     */
    private static function tablero(): array {
        global $USER;

        $hora = (int) (new \DateTime('now', \core_date::get_user_timezone_object()))->format('G');
        if ($hora >= 5 && $hora < 12) {
            $saludo = get_string('saludomanana', 'theme_nemesis');
        } else if ($hora >= 12 && $hora < 19) {
            $saludo = get_string('saludotarde', 'theme_nemesis');
        } else {
            $saludo = get_string('saludonoche', 'theme_nemesis');
        }

        $cursos = count(enrol_get_my_courses('id'));
        if ($cursos === 0) {
            $resumen = get_string('sincursos', 'theme_nemesis');
        } else if ($cursos === 1) {
            $resumen = get_string('uncursoactivo', 'theme_nemesis');
        } else {
            $resumen = get_string('cursosactivos', 'theme_nemesis', $cursos);
        }

        $nombre = trim((string) $USER->firstname) !== '' ? format_string($USER->firstname) : fullname($USER);

        return [
            'saludo' => $saludo,
            'nombre' => $nombre,
            'fecha' => userdate(time(), get_string('strftimedaydate', 'langconfig')),
            'resumen' => $resumen,
            'atajos' => [
                ['texto' => get_string('atajomiscursos', 'theme_nemesis'),
                    'url' => (new url('/my/courses.php'))->out(false), 'escursos' => true],
                ['texto' => get_string('atajocalendario', 'theme_nemesis'),
                    'url' => (new url('/calendar/view.php', ['view' => 'month']))->out(false), 'escalendario' => true],
                ['texto' => get_string('atajocalificaciones', 'theme_nemesis'),
                    'url' => (new url('/grade/report/overview/index.php'))->out(false), 'esnotas' => true],
                ['texto' => get_string('atajomensajes', 'theme_nemesis'),
                    'url' => (new url('/message/index.php'))->out(false), 'esmensajes' => true],
            ],
        ];
    }

    /**
     * Cabecera del curso: imagen, categoría, nombre, fechas y progreso del estudiante.
     *
     * @param \stdClass $course
     * @param \renderer_base $output
     * @return array
     */
    private static function curso($course, $output): array {
        global $CFG;
        require_once($CFG->libdir . '/completionlib.php');

        $contexto = \context_course::instance($course->id);

        $imagen = \core_course\external\course_summary_exporter::get_course_image($course);
        if (!$imagen) {
            $imagen = $output->get_generated_image_for_id($course->id);
        }

        $categoria = '';
        $cat = \core_course_category::get($course->category, IGNORE_MISSING, true);
        if ($cat) {
            $categoria = $cat->get_formatted_name();
        }

        // Null si el curso no usa finalización o el usuario no es un estudiante con seguimiento.
        $progreso = \core_completion\progress::get_course_progress_percentage($course);
        $formato = get_string('strftimedate', 'langconfig');

        return [
            'nombre' => format_string($course->fullname, true, ['context' => $contexto]),
            'corto' => format_string($course->shortname, true, ['context' => $contexto]),
            'categoria' => $categoria,
            'imagen' => $imagen,
            'inicio' => !empty($course->startdate) ? userdate($course->startdate, $formato) : '',
            'fin' => !empty($course->enddate) ? userdate($course->enddate, $formato) : '',
            'tieneprogreso' => $progreso !== null,
            'progreso' => $progreso !== null ? (int) round((float) $progreso) : 0,
        ];
    }

    /**
     * Valor de una configuración del tema, o el valor por defecto si está vacía.
     *
     * @param \theme_config $theme
     * @param string $nombre
     * @param string $pordefecto
     * @return string
     */
    private static function ajuste($theme, string $nombre, string $pordefecto = ''): string {
        $valor = trim((string) ($theme->settings->$nombre ?? ''));
        return $valor !== '' ? $valor : $pordefecto;
    }
}
