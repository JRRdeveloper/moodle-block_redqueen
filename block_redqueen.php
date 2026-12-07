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
             'all' => true,
         ];
     }
 
     /**
      * Retrieves the courses where the given user holds the 'student' role.
      *
      * @param int $userid The ID of the user to check.
      * @return array List of course objects where the user is a student.
      */
     protected function get_student_courses(int $userid): array {
         // Obtenemos todos los cursos en los que el usuario tiene matrícula activa ($onlyactive = true).
         $enrolledcourses = enrol_get_users_courses($userid, true, 'id, fullname, shortname, visible');
         $studentcourses = [];
 
         foreach ($enrolledcourses as $course) {
             // Obtenemos el contexto específico de este curso.
             $coursecontext = context_course::instance($course->id);
 
             // Consultamos los roles asignados al usuario en este contexto (sin herencia de categoría).
             $roles = get_user_roles($coursecontext, $userid, false);
 
             foreach ($roles as $role) {
                 if ($role->shortname === 'student') {
                     $studentcourses[$course->id] = $course;
                     break; // Ya confirmamos que es estudiante en este curso, pasamos al siguiente.
                 }
             }
         }
 
         return $studentcourses;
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
 
         // 1. Nombre y apellido del usuario (fullname() devuelve ambos según formato del sitio).
         $username = fullname($USER);
         $status = get_string('systemstatus', 'block_redqueen');
         $message = get_string('welcomemessage', 'block_redqueen', s($username));
 
         $html = html_writer::start_div('redqueen-hologram-container');
         $html .= html_writer::div('', 'redqueen-core-eye');
         $html .= html_writer::div($status, 'redqueen-status-bar');
         $html .= html_writer::tag('p', $message, ['class' => 'redqueen-message']);
 
         // 2. Comprobamos si el usuario es estudiante en algún curso y construimos el listado.
         if (isloggedin() && !isguestuser()) {
             $studentcourses = $this->get_student_courses((int)$USER->id);
 
             if (!empty($studentcourses)) {
                 $html .= html_writer::start_div('redqueen-courses-section');
                 $html .= html_writer::div(
                     get_string('studentcoursesheader', 'block_redqueen'),
                     'redqueen-courses-title'
                 );
 
                 $items = [];
                 foreach ($studentcourses as $course) {
                     // format_string() aplica filtros de idioma y seguridad al nombre del curso.
                     $coursename = format_string($course->fullname);
                     $courseurl = new moodle_url('/course/view.php', ['id' => $course->id]);
                     $items[] = html_writer::link($courseurl, $coursename, ['class' => 'redqueen-course-link']);
                 }
 
                 // html_writer::alist() genera una etiqueta <ul> limpia con sus <li>.
                 $html .= html_writer::alist($items, ['class' => 'redqueen-courses-list']);
                 $html .= html_writer::end_div();
             }
         }
 
         $html .= html_writer::end_div();
 
         $this->content->text = $html;
 
         // Despliegue automático del cajón derecho de Boost / Boost Union.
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