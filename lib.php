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

/**
 * Tema nemesis: funciones del tema.
 *
 * @package    theme_nemesis
 * @copyright  2026 Nemesis & Unica
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/** Cuántos programas se pueden mostrar en la portada. */
define('THEME_NEMESIS_PROGRAMAS', 6);

/** Cuántos beneficios ("por qué estudiar con nosotros") tiene la portada. */
define('THEME_NEMESIS_BENEFICIOS', 3);

/**
 * Áreas de archivos (imágenes) que se suben desde la configuración del tema.
 *
 * @return string[]
 */
function theme_nemesis_areas_de_archivos(): array {
    $areas = ['heroimage', 'loginbackgroundimage'];
    for ($n = 1; $n <= THEME_NEMESIS_PROGRAMAS; $n++) {
        $areas[] = 'programa' . $n . 'imagen';
    }
    return $areas;
}

/**
 * SCSS principal: el preset de Boost y, encima, el diseño del tema.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_nemesis_get_main_scss_content($theme) {
    global $CFG;

    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $scss .= "\n" . file_get_contents(__DIR__ . '/scss/nemesis.scss');

    return $scss;
}

/**
 * SCSS que va antes de todo: los colores y tipografías de la marca.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_nemesis_get_pre_scss($theme) {
    $scss = file_get_contents(__DIR__ . '/scss/pre.scss');

    // Color principal elegido en la configuración (si se dejó vacío, queda el azul marino del logo).
    if (!empty($theme->settings->brandcolor)) {
        $scss .= '$primary: ' . $theme->settings->brandcolor . ";\n";
    }

    if (!empty($theme->settings->scsspre)) {
        $scss .= "\n" . $theme->settings->scsspre;
    }

    return $scss;
}

/**
 * SCSS que va al final: lo que se escriba en "SCSS sin procesar".
 *
 * @param theme_config $theme
 * @return string
 */
function theme_nemesis_get_extra_scss($theme) {
    return !empty($theme->settings->scss) ? $theme->settings->scss : '';
}

/**
 * CSS precompilado de respaldo (si el SCSS no se pudiera compilar).
 *
 * @return string
 */
function theme_nemesis_get_precompiled_css() {
    global $CFG;
    return file_get_contents($CFG->dirroot . '/theme/boost/style/moodle.css');
}

/**
 * Entrega las imágenes subidas en la configuración del tema.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_nemesis_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel == CONTEXT_SYSTEM && in_array($filearea, theme_nemesis_areas_de_archivos(), true)) {
        $theme = theme_config::load('nemesis');
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    }
    send_file_not_found();
}
