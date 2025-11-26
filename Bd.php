<?php
class Bd
{
    private static ?PDO $pdo = null;

    static function pdo(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                "sqlite:usuarios.db",
                null,
                null,
                [PDO::ATTR_PERSISTENT => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            self::$pdo->exec(
                "CREATE TABLE IF NOT EXISTS USUARIO (
                    USU_ID INTEGER PRIMARY KEY AUTOINCREMENT,
                    USU_usuario TEXT NOT NULL UNIQUE,
                    USU_codigo TEXT NOT NULL,
                    USU_NOMBRE TEXT NOT NULL,
                    USU_FECHA_REGISTRO DATETIME DEFAULT CURRENT_TIMESTAMP
                )"
            );
        }
        return self::$pdo;
    }
}
?>