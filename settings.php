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
 * Admin settings for block_redqueen.
 *
 * @package    block_redqueen
 * @copyright  2026 José Ramón Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    // Obtenemos el listado jerárquico de todas las categorías del campus.
    $categories = \core_course_category::make_categories_list();

    // Selector múltiple de casillas para elegir categorías permitidas.
    $settings->add(new admin_setting_configmulticheckbox(
        'block_redqueen/allowed_categories',
        get_string('settings_categories', 'block_redqueen'),
        get_string('settings_categories_desc', 'block_redqueen'),
        [],
        $categories
    ));
}
