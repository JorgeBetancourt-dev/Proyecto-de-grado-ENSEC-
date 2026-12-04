
<?php

class Conexion {

    static public function conectar() {

        try {

            $link = new PDO(
                "mysql:host=sql202.infinityfree.com;dbname=if0_43417845_clinica;charset=utf8mb4",
                "if0_43417845",
                "8071605Xd",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            return $link;

        } catch (PDOException $e) {

            error_log("Error de conexión: " . $e->getMessage());

            throw new Exception("No se pudo conectar con la base de datos.");
        }
    }
}
