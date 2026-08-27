<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
| This file specifies which systems should be loaded by default.
*/

/*
| -------------------------------------------------------------------
| Auto-load Packages
| -------------------------------------------------------------------
*/
$autoload['packages'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Libraries
| -------------------------------------------------------------------
| Load essential libraries for the farm management system
*/
$autoload['libraries'] = array(
    'database',         // Database connection
    'session',          // Session management for login
    'form_validation',  // Form validation
    'email',            // Email functionality
    'upload',           // File uploads for product images
    'pagination'        // Pagination for large datasets
);

/*
| -------------------------------------------------------------------
| Auto-load Drivers
| -------------------------------------------------------------------
*/
$autoload['drivers'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Helper Files
| -------------------------------------------------------------------
| Load helpers for common functions
*/
$autoload['helper'] = array(
    'url',           // URL helper for base_url, site_url
    'form',          // Form helper for form_open, form_input
    'html',          // HTML helper
    'file',          // File helper
    'date',          // Date helper
    'text',          // Text helper
    'string'         // String helper
);

/*
| -------------------------------------------------------------------
| Auto-load Config files
| -------------------------------------------------------------------
*/
$autoload['config'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Language files
| -------------------------------------------------------------------
*/
$autoload['language'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Models
| -------------------------------------------------------------------
| Load frequently used models globally
| FIXED: Added Settings_model to auto-load
*/
$autoload['model'] = array(
    'Settings_model'  // Load settings model globally for all controllers
);