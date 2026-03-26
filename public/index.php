<?php

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Ensure the current directory is pointing to the front controller's directory
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

/*
 *---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 *---------------------------------------------------------------
 */

require FCPATH . '../vendor/autoload.php';

use CodeIgniter\Boot;

define('APPPATH', realpath(__DIR__ . '/../app/') . DIRECTORY_SEPARATOR);
define('SYSTEMPATH', realpath(__DIR__ . '/../vendor/codeigniter4/framework/system') . DIRECTORY_SEPARATOR);
define('WRITEPATH', realpath(__DIR__ . '/../writable/') . DIRECTORY_SEPARATOR);
define('TESTPATH', realpath(__DIR__ . '/../tests/') . DIRECTORY_SEPARATOR);

Boot::bootWeb(config('Paths'));
