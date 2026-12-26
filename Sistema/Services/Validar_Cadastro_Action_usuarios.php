<?php

    require_once '../PHPMailer-master/src/PHPMailer.php';
    require_once '../PHPMailer-master/src/SMTP.php';
    require_once '../PHPMailer-master/src/Exception.php';

    require "../Model/Usuarios.php";
    require "../Controller/Action_SQL.php";

    $novo_usuario = new Usuarios;
    $nova_insercao = new Action_SQL;

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $nome = trim($_POST['nome']);
        $senha = trim($_POST['senha']);
        $email = trim($_POST['email']);
        $telefone = trim($_POST['telefone']);

        if(empty($nome)){
            echo "<script> alert('Campo nome em branco');
            window.location.href='../View/cadastrar_usuario.php'; </script>";
            exit;
        }

        if(empty($email)){
            echo "<script> alert('Campo email em branco');
            window.location.href='../View/cadastrar_usuario.php'; </script>";
            exit;
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            echo "<script> alert('Email inválido');
            window.location.href='../View/cadastrar_usuario.php'; </script>";
            exit;
        }

        if(empty($senha)){
            echo "<script> alert('Campo senha em branco');
            window.location.href='../View/cadastrar_usuario.php'; </script>";
            exit;
        }

        if(empty($telefone)){
            echo "<script> alert('Campo telefone em branco');
            window.location.href='../View/cadastrar_usuario.php'; </script>";
            exit;
        }

        // Não deixa cadastrar o mesmo email duas vezes
        if($nova_insercao->selecionarUsuarioPorEmail($email)->fetch()){
            echo "<script> alert('Esse email já está cadastrado. Faça o login.');
            window.location.href='../../index.php'; </script>";
            exit;
        }

        $novo_usuario->setNome($nome);
        $novo_usuario->setsenha($senha);
        $novo_usuario->setemail($email);
        $novo_usuario->settelefone($telefone);

        $nova_insercao->inserirUsuario(
            $novo_usuario->getNome(),
            $novo_usuario->getsenha(),
            $novo_usuario->getemail(),
            $novo_usuario->gettelefone()
        );

        // Configurar e enviar o e-mail
        $config = require '../Conexao/config.local.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';  
            $mail->SMTPAuth = true;
            $mail->Username = $config['email_usuario'];
            $mail->Password = $config['email_senha'];
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->CharSet = 'UTF-8';

            $mail->setFrom($config['email_usuario'], 'Email para envio de informações');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Teste de email';

                $mail->Body = "
                    <h1> Cadastrado </h1>
                    ";


                // Enviar o e-mail antes de retornar a resposta
                $mail->send();
                echo "<script> alert('Cadastro realizado! Enviamos um email de confirmação. Agora é só fazer o login.');
                window.location.href='../../index.php'; </script>";
            } catch (Exception $e) {
                // O usuário já foi salvo no banco; só o email que falhou
                error_log('Erro ao enviar e-mail: ' . $mail->ErrorInfo);
                echo "<script> alert('Cadastro realizado! (Não foi possível enviar o email de confirmação.) Agora é só fazer o login.');
                window.location.href='../../index.php'; </script>";
            }
            exit;
    } else {
        // Abriram este arquivo direto, sem passar pelo formulário
        header("Location: ../View/cadastrar_usuario.php");
        exit;
    }
?>
Já tem projeto funcionando ai meu deus agoraJá tem projeto funcionando ai meu deus agora éJá tem projeto funcionando ai meu deus agora é