<?php

    class Conexao{

        public function conectar_banco(){

            //Os dados ficam em config.local.php (veja config.exemplo.php)
            $config = require __DIR__ . "/config.local.php";

            //Variaveis para conexão do servidor
            $usuario = $config["db_usuario"];
            $senha = $config["db_senha"];
            $banco = $config["db_banco"];
            $servidor = $config["db_servidor"];
            static $pdo;

            try{

                //Realiza conexão com banco de dados e entrega para a variavel pdo
                $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
                //Exibe mensagens caso haja problemas
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            }catch(PDOException $e){

                //Mostra uma mensagem de erro e para aqui (sem conexão não dá pra continuar)
                exit("Erro ao conectar ao banco de dados: " . $e->getMessage() .
                     " — O MySQL do XAMPP está ligado? Você importou o arquivo banco.sql?");

            }

            return $pdo;

        }

    }

?>