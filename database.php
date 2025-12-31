<?php

class Database
{
    // LIVE DATABASE 
    private static $dbHost = "db5018942665.hosting-data.io";
    private static $dbName = "dbs14928922";
    private static $dbUser = "dbu194300";
    private static $dbPassword ="f28b91c8-f94f-48b3-9a9a-3ba7812e3b86";

    private static $connection = null;

    public static function connect()
    {
        if (self::$connection === null) {
            try {
                self::$connection = new PDO(
                    "mysql:host=" . self::$dbHost . ";dbname=" . self::$dbName . ";charset=utf8mb4",
                    self::$dbUser,
                    self::$dbPassword,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (PDOException $e) {
                die('Database connection error.');
            }
        }

        return self::$connection;
    }

    public static function disconnect()
    {
        self::$connection = null;
    }
}
