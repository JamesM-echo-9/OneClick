<?php

/**
 * GLPI Test Database Configuration
 * Used by OneClick plugin tests
 */

class DB extends DBmysql
{
    public $dbhost = 'localhost';
    public $dbuser = 'glpi';
    public $dbpassword = '';  // Using socket authentication
    public $dbdefault = 'glpi_test';
    public $dbcollation = 'utf8mb4_unicode_ci';
    public $use_utf8mb4 = true;
}
