# Moodle Block: Red Queen (Umbrella AI)

Personalized Block for Moodle 5.x based on appearance of Red Queen from Resident Evil. It´s important to say that this block is not an AI, it´s just a decoration for our Moodle course.

This block takes name and surname of user who is logged in and it shows it inside de block as you can see on the image where the block is located to right side of our Moodle:

<img width="350" height="300" alt="imagen" src="https://github.com/user-attachments/assets/34c95f9c-d02c-4a63-b019-9ba7cf2c9078" />


## Installation
Clone or copy this folders within your correct-folder-route, for example `public/blocks/redqueen` and execute the following comand in your terminal:
`php admin/cli/upgrade.php`

## Verification
Once you have just installed the block you need to purge caches. Please go to your folder route where your moodle folder is located and execute the comand: php admin/cli/purge_caches.php.

And as a recommendation after doing the previous action, is useful to purge caches in site administration in our Moodle as well. You need to go Site Administration/Development/purge caches and press the button "purge all caches".

<img width="750" height="350" alt="imagen" src="https://github.com/user-attachments/assets/a5e9db73-943f-48a5-a566-d2fc3d9f0025" />
