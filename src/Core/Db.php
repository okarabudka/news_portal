<?php

/**
 * Created by PhpStorm.
 * User: User
 * Date: 11.02.2017
 * Time: 23:35
 */

namespace Okarabudka\NewsPortal\Core;

use PDO;

class Db
{

    public static function getConnection()
    {
        $paramsPath = ROOT.'/config/db_params.php';
        $params = include($paramsPath);

        $dsn = "mysql:host={$params['host']};port={$params['port']};dbname={$params['dbname']};charset=utf8mb4";
        $db = new PDO($dsn, $params['user'], $params['password'], array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ));

        return $db;
    }

}