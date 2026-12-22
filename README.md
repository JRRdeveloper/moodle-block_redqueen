# Moodle Block: Red Queen (Umbrella AI)

Personalized Block for **Moodle 5.x** inspired by the Red Queen from *Resident Evil*. It is important to note that this block is **not** a real AI; it provides a custom Umbrella Corporation-themed holographic decoration and real-time course telemetry panel for your Moodle site.

---

## Features

### 1. Holographic Visual Interface
* Displays a pulsing surveillance eye and a semitransparent holographic portrait of the Red Queen stored natively in `pix/` (loaded via Moodle's `$OUTPUT->image_url()`).
* Absolute positioning and `z-index` layering keep the portrait strictly inside the red container border without blocking text readability or clicks.
* Greets the logged-in user by their full name (`fullname($USER)`).


### 2. Role-Aware Real-Time Telemetry
Inside a course, the block adapts dynamically according to the user's role:
* **Student View:**
  * **Two holographic progress bars:** personal course completion percentage (red) and the arithmetic average completion of all enrolled students (amber).
  * **Assigned Sectors list:** displays links **only** to **visible** courses where the user is enrolled with the `student` role. Hidden courses and non-student enrollments are automatically filtered out.
* **Teacher / Manager / Admin View:**
  * **Online students counter:** displays how many enrolled students have accessed the course in the last **5 minutes** (`mdl_user_lastaccess`).
  * **General course progress bar:** displays the arithmetic average completion percentage across all enrolled students.
  * The *Assigned Sectors* course list is hidden for non-student roles.


### 3. Global Administration Settings (`settings.php`)
Administrators can control where the block is displayed automatically without editing every course manually:
* Go to **Site Administration > Plugins > Blocks > Red Queen**.
* Use the **Allowed course categories** multi-checkbox list to select which categories will display the block.
* If no categories are selected, the block remains visible across all categories by default.

## Requirements

* **Moodle:** 5.x (tested on Moodle 5.3 LTS)
* **Database:** PostgreSQL / MySQL / MariaDB (uses Moodle's native `$DB` API)
* **PHP:** Version required by Moodle 5.x


## Installation

1. Clone this repository or copy the plugin files into your Moodle blocks directory:
   ```bash
   cd /path/to/moodle/public/blocks
   git clone [https://github.com/JRRdeveloper/moodle-block_redqueen.git](https://github.com/JRRdeveloper/moodle-block_redqueen.git) redqueen
2. Set standard Moodle permissions (755 for directories, 644 for files):
  ```bash
  find redqueen -type d -exec chmod 755 {} \;
  find redqueen -type f -exec chmod 644 {} \;

3. Run the Moodle CLI upgrade script from your Moodle root directory:
  ```bash
  cd /path/to/moodle
  php admin/cli/upgrade.php --non-interactive
