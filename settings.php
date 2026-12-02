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
 * Tema nemesis: configuración (Administración del sitio > Apariencia > Temas > Nemesis).
 *
 * Los textos que se dejan vacíos usan el texto por defecto del idioma.
 *
 * @package    theme_nemesis
 * @copyright  2026 Nemesis & Unica
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/lib.php');

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs('themesettingnemesis', get_string('configtitle', 'theme_nemesis'));
    $imagenes = ['maxfiles' => 1, 'accepted_types' => ['.jpg', '.jpeg', '.png', '.webp']];

    // General: color e imágenes de fondo.
    $page = new admin_settingpage('theme_nemesis_general', get_string('tabgeneral', 'theme_nemesis'));

    $setting = new admin_setting_configcolourpicker('theme_nemesis/brandcolor',
        get_string('brandcolor', 'theme_nemesis'), get_string('brandcolor_desc', 'theme_nemesis'), '');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    foreach (['heroimage', 'loginbackgroundimage'] as $area) {
        $setting = new admin_setting_configstoredfile('theme_nemesis/' . $area,
            get_string($area, 'theme_nemesis'), get_string($area . '_desc', 'theme_nemesis'), $area, 0, $imagenes);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $page->add($setting);
    }
    $settings->add($page);

    // Inicio de sesión.
    $page = new admin_settingpage('theme_nemesis_login', get_string('tablogin', 'theme_nemesis'));
    $page->add(new admin_setting_configtext('theme_nemesis/logintitulo',
        get_string('logintitulo', 'theme_nemesis'), get_string('textopordefecto', 'theme_nemesis',
            get_string('def_logintitulo', 'theme_nemesis')), '', PARAM_TEXT));
    $page->add(new admin_setting_configtextarea('theme_nemesis/logintexto',
        get_string('logintexto', 'theme_nemesis'), get_string('textopordefecto', 'theme_nemesis',
            get_string('def_logintexto', 'theme_nemesis')), '', PARAM_TEXT));
    $settings->add($page);

    // Portada: presentación y beneficios.
    $page = new admin_settingpage('theme_nemesis_portada', get_string('tabportada', 'theme_nemesis'));
    foreach (['heroetiqueta', 'herotitulo', 'herosubtitulo', 'heroboton'] as $campo) {
        $clase = $campo === 'herosubtitulo' ? 'admin_setting_configtextarea' : 'admin_setting_configtext';
        $page->add(new $clase('theme_nemesis/' . $campo, get_string($campo, 'theme_nemesis'),
            get_string('textopordefecto', 'theme_nemesis', get_string('def_' . $campo, 'theme_nemesis')), '', PARAM_TEXT));
    }
    for ($n = 1; $n <= THEME_NEMESIS_BENEFICIOS; $n++) {
        $page->add(new admin_setting_heading('theme_nemesis/beneficio' . $n . 'encabezado',
            get_string('beneficioencabezado', 'theme_nemesis', $n), ''));
        $page->add(new admin_setting_configtext('theme_nemesis/beneficio' . $n . 'titulo',
            get_string('beneficiotitulo', 'theme_nemesis'), get_string('textopordefecto', 'theme_nemesis',
                get_string('def_beneficio' . $n . 'titulo', 'theme_nemesis')), '', PARAM_TEXT));
        $page->add(new admin_setting_configtextarea('theme_nemesis/beneficio' . $n . 'texto',
            get_string('beneficiotexto', 'theme_nemesis'), get_string('textopordefecto', 'theme_nemesis',
                get_string('def_beneficio' . $n . 'texto', 'theme_nemesis')), '', PARAM_TEXT));
    }
    $settings->add($page);

    // Programas (licenciaturas, maestrías...). Solo se muestran los que tienen nombre.
    $page = new admin_settingpage('theme_nemesis_programas', get_string('tabprogramas', 'theme_nemesis'));
    $page->add(new admin_setting_heading('theme_nemesis/programasinfo', '',
        get_string('programasinfo', 'theme_nemesis')));
    $tipos = [
        'licenciatura' => get_string('tipolicenciatura', 'theme_nemesis'),
        'maestria' => get_string('tipomaestria', 'theme_nemesis'),
        'especializacion' => get_string('tipoespecializacion', 'theme_nemesis'),
        'curso' => get_string('tipocurso', 'theme_nemesis'),
    ];
    for ($n = 1; $n <= THEME_NEMESIS_PROGRAMAS; $n++) {
        $page->add(new admin_setting_heading('theme_nemesis/programa' . $n . 'encabezado',
            get_string('programaencabezado', 'theme_nemesis', $n), ''));
        $page->add(new admin_setting_configtext('theme_nemesis/programa' . $n . 'titulo',
            get_string('programatitulo', 'theme_nemesis'), '', '', PARAM_TEXT));
        $page->add(new admin_setting_configselect('theme_nemesis/programa' . $n . 'tipo',
            get_string('programatipo', 'theme_nemesis'), '', 'licenciatura', $tipos));
        $page->add(new admin_setting_configtext('theme_nemesis/programa' . $n . 'modalidad',
            get_string('programamodalidad', 'theme_nemesis'), get_string('programamodalidad_desc', 'theme_nemesis'), '', PARAM_TEXT));
        $page->add(new admin_setting_configtext('theme_nemesis/programa' . $n . 'duracion',
            get_string('programaduracion', 'theme_nemesis'), get_string('programaduracion_desc', 'theme_nemesis'), '', PARAM_TEXT));
        $page->add(new admin_setting_configtextarea('theme_nemesis/programa' . $n . 'descripcion',
            get_string('programadescripcion', 'theme_nemesis'), '', '', PARAM_TEXT));
        $page->add(new admin_setting_configtext('theme_nemesis/programa' . $n . 'enlace',
            get_string('programaenlace', 'theme_nemesis'), get_string('programaenlace_desc', 'theme_nemesis'), '', PARAM_URL));
        $setting = new admin_setting_configstoredfile('theme_nemesis/programa' . $n . 'imagen',
            get_string('programaimagen', 'theme_nemesis'), get_string('programaimagen_desc', 'theme_nemesis'),
            'programa' . $n . 'imagen', 0, $imagenes);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $page->add($setting);
    }
    $settings->add($page);

    // Contacto (franja al final de la portada).
    $page = new admin_settingpage('theme_nemesis_contacto', get_string('tabcontacto', 'theme_nemesis'));
    $page->add(new admin_setting_configtext('theme_nemesis/contactotitulo', get_string('contactotitulo', 'theme_nemesis'),
        get_string('textopordefecto', 'theme_nemesis', get_string('def_contactotitulo', 'theme_nemesis')), '', PARAM_TEXT));
    $page->add(new admin_setting_configtextarea('theme_nemesis/contactotexto', get_string('contactotexto', 'theme_nemesis'),
        get_string('textopordefecto', 'theme_nemesis', get_string('def_contactotexto', 'theme_nemesis')), '', PARAM_TEXT));
    $page->add(new admin_setting_configtext('theme_nemesis/contactocorreo', get_string('correo', 'theme_nemesis'),
        get_string('contactovacio', 'theme_nemesis'), '', PARAM_RAW_TRIMMED));
    $page->add(new admin_setting_configtext('theme_nemesis/contactotelefono', get_string('telefono', 'theme_nemesis'),
        get_string('contactovacio', 'theme_nemesis'), '', PARAM_TEXT));
    $page->add(new admin_setting_configtext('theme_nemesis/contactowhatsapp', get_string('whatsapp', 'theme_nemesis'),
        get_string('contactowhatsapp_desc', 'theme_nemesis'), '', PARAM_TEXT));
    $page->add(new admin_setting_configtext('theme_nemesis/contactodireccion', get_string('direccion', 'theme_nemesis'),
        get_string('contactovacio', 'theme_nemesis'), '', PARAM_TEXT));
    $page->add(new admin_setting_configtext('theme_nemesis/contactohorario', get_string('horario', 'theme_nemesis'),
        get_string('contactohorario_desc', 'theme_nemesis'), '', PARAM_TEXT));
    $settings->add($page);

    // Avanzado: SCSS propio.
    $page = new admin_settingpage('theme_nemesis_avanzado', get_string('tabavanzado', 'theme_nemesis'));
    $setting = new admin_setting_scsscode('theme_nemesis/scsspre',
        get_string('rawscsspre', 'theme_nemesis'), get_string('rawscsspre_desc', 'theme_nemesis'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);
    $setting = new admin_setting_scsscode('theme_nemesis/scss',
        get_string('rawscss', 'theme_nemesis'), get_string('rawscss_desc', 'theme_nemesis'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);
    $settings->add($page);
}
