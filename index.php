<?php

require "Sistema/Conexao/Conexao.php";

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // Validação de campos
    if (empty($email)) {
        echo "<script>alert('Campo Email em branco'); window.location.href='index.php';</script>";
        exit;
    }

    if (empty($senha)) {
        echo "<script>alert('Campo Senha em branco'); window.location.href='index.php';</script>";
        exit;
    }

    $nova_conexao = new Conexao;

    $stmt = $nova_conexao->conectar_banco()->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    $comparar = $stmt->fetch(PDO::FETCH_ASSOC);

    // $comparar é false quando o email não está cadastrado
    if ($comparar && $senha === $comparar['senha']) {

        $_SESSION['logado'] = true;
        $_SESSION['usuario_id'] = $comparar['id'];
        $_SESSION['usuario_nome'] = $comparar['nome'];

        header("Location: Sistema/View/home.php");
        exit;

    } else {

        echo "<script>alert('Usuário ou senha incorretos'); window.location.href='index.php';</script>";
        exit;
    }
}

?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tela de Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
            min-height:100vh;
            margin:0;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
        }

        .card-login{
            background:#fff;
            width:100%;
            max-width:420px;
            border-radius:20px;
            padding:40px 36px;
            box-shadow:0 15px 35px rgba(0,0,0,.30);
        }

        .icone{
            width:72px;
            height:72px;
            margin:0 auto 14px;
            border-radius:50%;
            background:rgba(220,53,69,.10);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:34px;
        }

        .titulo{
            text-align:center;
            font-weight:bold;
            color:#1e293b;
            margin-bottom:4px;
        }

        .subtitulo{
            text-align:center;
            color:#6b7280;
            margin-bottom:30px;
        }

        .form-label{
            font-weight:600;
            color:#444;
        }

        .form-control{
            border-radius:12px;
            height:48px;
            transition:.3s;
        }

        .form-control:focus{
            border-color:#dc3545;
            box-shadow:0 0 12px rgba(220,53,69,.20);
        }

        .campo-senha{
            position:relative;
        }

        .campo-senha .form-control{
            padding-right:80px;
        }

        .btn-mostrar{
            position:absolute;
            top:50%;
            right:10px;
            transform:translateY(-50%);
            border:none;
            background:none;
            color:#6b7280;
            font-size:14px;
            font-weight:600;
            padding:4px 8px;
        }

        .btn-mostrar:hover{
            color:#dc3545;
        }

        .btn-logar{
            width:100%;
            margin-top:26px;
            padding:12px;
            border:none;
            border-radius:12px;
            background:#dc3545;
            color:#fff;
            font-size:18px;
            font-weight:bold;
            transition:.3s;
        }

        .btn-logar:hover{
            background:#bb2d3b;
            transform:translateY(-3px);
            box-shadow:0 10px 20px rgba(220,53,69,.35);
        }

        .cadastro-link{
            text-align:center;
            margin-top:22px;
            color:#6b7280;
        }

        .cadastro-link a{
            text-decoration:none;
            color:#0d6efd;
            font-weight:600;
        }

        .cadastro-link a:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<div class="card-login">

    <h1 class="titulo h3">Tela de Login</h1>
    <p class="subtitulo">Entre para gerenciar os filmes</p>

    <form action="" method="post">

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input
                type="email"
                class="form-control"
                placeholder="seu@email.com"
                name="email"
                id="email"
                autocomplete="email"
                required
                autofocus
            >
        </div>

        <div>
            <label class="form-label" for="senha">Senha</label>
            <div class="campo-senha">
                <input
                    type="password"
                    class="form-control"
                    placeholder="Sua senha"
                    name="senha"
                    id="senha"
                    autocomplete="current-password"
                    required
                >
                <button type="button" class="btn-mostrar" id="mostrarSenha">Mostrar</button>
            </div>
        </div>

        <button class="btn-logar" type="submit" name="enviar">
            Logar
        </button>

        <div class="cadastro-link">
            Ainda não tem conta? <a href="Sistema/View/cadastrar_usuario.php">Cadastre-se</a>
        </div>

    </form>

</div>

<script>
    // Mostrar / esconder a senha
    document.getElementById('mostrarSenha').addEventListener('click', function () {
        var campo = document.getElementById('senha');
        var mostrando = campo.type === 'text';
        campo.type = mostrando ? 'password' : 'text';
        this.textContent = mostrando ? 'Mostrar' : 'Esconder';
    });
</script>

</body>
</html>
