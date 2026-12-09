
<?php
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP
 *
 * This content is released under the MIT License (MIT)
 *
 * Copyright (c) 2014 - 2019, British Columbia Institute of Technology
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
 *
 * @package CodeIgniter
 * @author EllisLab Dev Team
 * @license https://opensource.org/licenses/MIT MIT License
 */

// ---------------------------------------------------------------
// APPLICATION ENVIRONMENT
// ---------------------------------------------------------------

define(
    'ENVIRONMENT',
    isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development'
);

// ---------------------------------------------------------------
// ERROR REPORTING
// ---------------------------------------------------------------

switch (ENVIRONMENT) {
    case 'development':
        error_reporting(-1);
        ini_set('display_errors', 1);
        break;

    case 'testing':
    case 'production':
        ini_set('display_errors', 0);

        if (version_compare(PHP_VERSION, '5.3', '>=')) {
            error_reporting(
                E_ALL & ~E_NOTICE & ~E_DEPRECATED &
                ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED
            );
        } else {
            error_reporting(
                E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE
            );
        }
        break;

    default:
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'The application environment is not set correctly.';
        exit(1);
}

// ---------------------------------------------------------------
// SYSTEM DIRECTORY NAME
// ---------------------------------------------------------------

$system_path = 'system';

// ---------------------------------------------------------------
// APPLICATION DIRECTORY NAME
// ---------------------------------------------------------------

$application_folder = 'application';

// ---------------------------------------------------------------
// VIEW DIRECTORY NAME
// ---------------------------------------------------------------

$view_folder = '';

// ---------------------------------------------------------------
// DEFAULT CONTROLLER
// ---------------------------------------------------------------

// $routing['directory'] = '';
// $routing['controller'] = '';
// $routing['function'] = '';

// ---------------------------------------------------------------
// CUSTOM CONFIG VALUES
// ---------------------------------------------------------------

// $assign_to_config['name_of_config_item'] = 'value of config item';

// ---------------------------------------------------------------
// END OF USER CONFIGURABLE SETTINGS
// ---------------------------------------------------------------

// Resolve system path

if (defined('STDIN')) {
    chdir(dirname(__FILE__));
}

if (($_temp = realpath($system_path)) !== FALSE) {
    $system_path = $_temp . DIRECTORY_SEPARATOR;
} else {
    $system_path = strtr(
        rtrim($system_path, '/\\'),
        '/\\',
        DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR
    ) . DIRECTORY_SEPARATOR;
}

// Check system path

if (!is_dir($system_path)) {
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your system folder path does not appear to be set correctly.';
    exit(3);
}

// Define main path constants

define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('BASEPATH', $system_path);
define('FCPATH', dirname(__FILE__) . DIRECTORY_SEPARATOR);
define('SYSDIR', basename(BASEPATH));

// Resolve application path

if (is_dir($application_folder)) {
    if (($_temp = realpath($application_folder)) !== FALSE) {
        $application_folder = $_temp;
    } else {
        $application_folder = strtr(
            rtrim($application_folder, '/\\'),
            '/\\',
            DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR
        );
    }
} elseif (is_dir(BASEPATH . $application_folder . DIRECTORY_SEPARATOR)) {
    $application_folder = BASEPATH . strtr(
        trim($application_folder, '/\\'),
        '/\\',
        DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR
    );
} else {
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your application folder path does not appear to be set correctly.';
    exit(3);
}

define('APPPATH', $application_folder . DIRECTORY_SEPARATOR);

// Resolve view path

if (!isset($view_folder[0]) && is_dir(APPPATH . 'views' . DIRECTORY_SEPARATOR)) {
    $view_folder = APPPATH . 'views';
} elseif (is_dir($view_folder)) {
    if (($_temp = realpath($view_folder)) !== FALSE) {
        $view_folder = $_temp;
    } else {
        $view_folder = strtr(
            rtrim($view_folder, '/\\'),
            '/\\',
            DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR
        );
    }
} elseif (is_dir(APPPATH . $view_folder . DIRECTORY_SEPARATOR)) {
    $view_folder = APPPATH . strtr(
        trim($view_folder, '/\\'),
        '/\\',
        DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR
    );
} else {
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your view folder path does not appear to be set correctly.';
    exit(3);
}

define('VIEWPATH', $view_folder . DIRECTORY_SEPARATOR);

// ---------------------------------------------------------------
// LOAD THE BOOTSTRAP FILE
// ---------------------------------------------------------------

require_once BASEPATH . 'core/CodeIgniter.php';
