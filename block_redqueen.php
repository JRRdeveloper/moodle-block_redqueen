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
 * Main block class for block_redqueen.
 *
 * @package    block_redqueen
 * @copyright  2026 José Ramón Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Red Queen block definition.
 */
class block_redqueen extends block_base {

    /**
     * Initializes the block title.
     *
     * @return void
     */
    public function init(): void {
        $this->title = get_string('pluginname', 'block_redqueen');
    }

    /**
     * Defines where this block can be added.
     *
     * @return array
     */
    public function applicable_formats(): array {
        return [
            'all' => true, // Disponible en Área Personal, cursos, portada, etc.
        ];
    }

    /**
     * Generates the block content.
     *
     * @return stdClass
     */
    public function get_content(): stdClass {
        global $USER;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->footer = '';

        // Obtenemos el nombre completo del usuario actual de forma segura.
        $username = fullname($USER);

        // Construimos la estructura HTML tematizada.
        $status = get_string('systemstatus', 'block_redqueen');
        $message = get_string('welcomemessage', 'block_redqueen', s($username));

        $html = html_writer::start_div('redqueen-hologram-container');
        $html .= html_writer::div('', 'redqueen-core-eye');
        $html .= html_writer::div($status, 'redqueen-status-bar');
        $html .= html_writer::tag('p', $message, ['class' => 'redqueen-message']);
        $html .= html_writer::end_div();

        $this->content->text = $html;

        // Instrucción AMD nativa de Moodle para desplegar el cajón derecho automáticamente
        // cuando este bloque esté presente en la página.
        $js = "
            require(['theme_boost/drawers'], function(Drawers) {
                var blockDrawer = document.getElementById('theme_boost-drawers-blocks');
                if (blockDrawer && !blockDrawer.classList.contains('show')) {
                    var drawerInstance = Drawers.getDrawerInstanceForNode(blockDrawer);
                    if (drawerInstance) {
                        drawerInstance.openDrawer();
                    }
                }
            });
        ";
        $this->page->requires->js_amd_inline($js);

        return $this->content;
    }
}
