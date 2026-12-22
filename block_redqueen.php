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
 * @copyright  2026 Umbrella Corporation IT
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

class block_redqueen extends block_base {

    /**
     * Inicializa el título del bloque.
     */
    public function init(): void {
        $this->title = get_string('pluginname', 'block_redqueen');
    }

    /**
     * Habilita la configuración global en Administración del sitio > Extensiones > Bloques.
     */
    public function has_config(): bool {
        return true;
    }

    /**
     * Genera el contenido HTML del bloque.
     */
    public function get_content(): stdClass {
        global $USER, $DB, $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        $course = $this->page->course;
        $incourse = (!empty($course->id) && (int)$course->id !== SITEID);

        // 1. Filtro de categorías configuradas en settings.php.
        if ($incourse) {
            $allowedraw = get_config('block_redqueen', 'allowed_categories');
            if (!empty($allowedraw)) {
                $allowedcategories = explode(',', $allowedraw);
                if (!in_array((string)$course->category, $allowedcategories, true)) {
                    return $this->content;
                }
            }
        }

        // Inicio del contenedor holográfico de la Reina Roja.
        $html = html_writer::start_div('redqueen-hologram-container');
        $html .= html_writer::div('', 'redqueen-eye');
        //Imagen holográfica de la Reina Roja obtenida desde /pix/reinaroja.png.
        $imgurl = $OUTPUT->image_url('reinaroja', 'block_redqueen');
        $html .= html_writer::div(
            html_writer::empty_tag('img', [
                'src'   => $imgurl,
                'alt'   => get_string('pluginname', 'block_redqueen'),
                'class' => 'redqueen-avatar-img',
            ]),
            'redqueen-avatar-wrapper'
        );
        $html .= html_writer::tag('div', get_string('status_label', 'block_redqueen'), ['class' => 'redqueen-status']);

        // Saludo personalizado.
        $fullname = fullname($USER);
        $html .= html_writer::tag(
            'p',
            get_string('welcome_msg', 'block_redqueen', $fullname),
            ['class' => 'redqueen-message']
        );

        // 2. Telemetría dentro de un curso real.
        if ($incourse) {
            $context = context_course::instance($course->id);
            $studentrole = $DB->get_record('role', ['shortname' => 'student']);
            $students = $studentrole ? get_role_users($studentrole->id, $context) : [];

            // Calculamos la media aritmética de progreso de todos los estudiantes del curso.
            $totalprogress = 0.0;
            $studentcount = count($students);
            $studentids = [];

            foreach ($students as $student) {
                $studentids[] = (int)$student->id;
                $raw = \core_completion\progress::get_course_progress_percentage($course, $student->id);
                $totalprogress += ($raw !== null) ? (float)$raw : 0.0;
            }

            $avgprogress = ($studentcount > 0) ? round($totalprogress / $studentcount, 1) : 0.0;

            // Determinamos si el usuario actual es estudiante en este curso.
            $userroles = get_user_roles($context, $USER->id, false);
            $isstudent = false;
            foreach ($userroles as $role) {
                if ($role->shortname === 'student') {
                    $isstudent = true;
                    break;
                }
            }

            // Bloque visual de telemetría.
            $html .= html_writer::start_div('redqueen-telemetry-box');
            $html .= html_writer::tag('div', get_string('progress_title', 'block_redqueen'), ['class' => 'redqueen-telemetry-title']);

            if ($isstudent) {
                // VISTA ALUMNO: Su progreso + media del resto de estudiantes.
                $myraw = \core_completion\progress::get_course_progress_percentage($course, $USER->id);
                $myprogress = ($myraw !== null) ? round((float)$myraw, 1) : 0.0;

                $html .= $this->render_progress_bar(get_string('my_progress', 'block_redqueen'), $myprogress, 'is-personal');
                $html .= $this->render_progress_bar(get_string('class_avg_progress', 'block_redqueen'), $avgprogress, 'is-average');
            } else {
                // VISTA DOCENTE / ADMIN / OTROS: Alumnos conectados ahora + media general.
                $onlinecount = 0;
                if (!empty($studentids)) {
                    $threshold = time() - 300; // Últimos 5 minutos (300 segundos).
                    list($insql, $inparams) = $DB->get_in_or_equal($studentids, SQL_PARAMS_NAMED, 'uid');
                    $sql = "SELECT COUNT(userid)
                              FROM {user_lastaccess}
                             WHERE courseid = :courseid
                               AND timeaccess >= :threshold
                               AND userid $insql";
                    $params = array_merge(['courseid' => $course->id, 'threshold' => $threshold], $inparams);
                    $onlinecount = (int)$DB->count_records_sql($sql, $params);
                }

                $html .= html_writer::div(
                    html_writer::tag('span', get_string('online_students', 'block_redqueen') . ': ', ['class' => 'redqueen-online-label']) .
                    html_writer::tag('span', (string)$onlinecount, ['class' => 'redqueen-online-count']),
                    'redqueen-online-stat'
                );

                $html .= $this->render_progress_bar(get_string('class_avg_progress', 'block_redqueen'), $avgprogress, 'is-average');
            }

            $html .= html_writer::end_div();
        }

        // 3. Listado de sectores asignados: EXCLUSIVO para estudiantes y solo cursos VISIBLES.
        $allcourses = enrol_get_users_courses($USER->id, true, 'id, fullname, shortname, visible');
        $studentcourses = [];

        foreach ($allcourses as $c) {
            // Si el curso está oculto, lo ignoramos por completo.
            if (empty($c->visible)) {
                continue;
            }

            // Comprobamos los roles del usuario en el contexto de ESTE curso.
            $ccontext = context_course::instance($c->id);
            $roles = get_user_roles($ccontext, $USER->id, false);

            foreach ($roles as $role) {
                if ($role->shortname === 'student') {
                    $studentcourses[] = $c;
                    break;
                }
            }
        }

        // Si el usuario tiene al menos un curso visible como estudiante, mostramos la sección.
        // Para docentes/admins/otros roles sin cursos de alumno, $studentcourses estará vacío y no se muestra nada.
        if (!empty($studentcourses)) {
            $html .= html_writer::start_div('redqueen-courses-section');
            $html .= html_writer::tag('div', get_string('assigned_sectors', 'block_redqueen'), ['class' => 'redqueen-courses-title']);
            $html .= html_writer::start_tag('ul', ['class' => 'redqueen-courses-list']);
            foreach ($studentcourses as $c) {
                $courseurl = new moodle_url('/course/view.php', ['id' => $c->id]);
                $html .= html_writer::tag(
                    'li',
                    html_writer::link($courseurl, format_string($c->fullname), ['class' => 'redqueen-course-link'])
                );
            }
            $html .= html_writer::end_tag('ul');
            $html .= html_writer::end_div();
        } 
        
        $html .= html_writer::end_div(); // Cierre de .redqueen-hologram-container.
        $this->content->text = $html;
        return $this->content;
    }

    /**
     * Construye el HTML de una barra de progreso holográfica.
     *
     * @param string $label Etiqueta superior de la barra.
     * @param float $percentage Porcentaje (0 a 100).
     * @param string $modifier Clase CSS modificadora ('is-personal' o 'is-average').
     * @return string HTML renderizado.
     */
    private function render_progress_bar(string $label, float $percentage, string $modifier): string {
        $safepercent = max(0, min(100, $percentage));
        $out = html_writer::start_div('redqueen-prog-item');
        $out .= html_writer::div(
            html_writer::tag('span', $label) .
            html_writer::tag('span', $safepercent . '%', ['class' => 'redqueen-prog-value']),
            'redqueen-prog-header'
        );
        $out .= html_writer::div(
            html_writer::div('', 'redqueen-prog-fill ' . $modifier, ['style' => "width: {$safepercent}%;"]),
            'redqueen-prog-track'
        );
        $out .= html_writer::end_div();
        return $out;
    }
}
