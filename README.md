# 🎬 Sistema de Filmes

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

> 🌱 **Este é o meu primeiro projeto!** Foi o projeto final do meu curso de PHP, e é onde juntei pela primeira vez login, banco de dados e envio de e-mail em um sistema só.

Um sistema web para controlar o aluguel de filmes: quem entra consegue cadastrar os filmes, ver quais estão alugados e saber com quem está cada um.

## 📸 Telas

| Login | Cadastro de usuário |
|---|---|
| ![Tela de login](docs/login.png) | ![Tela de cadastro de usuário](docs/cadastro.png) |

## ✨ O que ele faz

- Cadastro de usuário, com e-mail de confirmação
- Login e logout com sessão
- Cadastro, listagem, edição e exclusão de filmes
- Status de cada filme (alugado ou não) e nome de quem alugou

## 🛠️ Feito com

- **PHP** com PDO
- **MySQL**
- **Bootstrap 5**
- **[PHPMailer](https://github.com/PHPMailer/PHPMailer)** para o envio de e-mails

## 📁 Organização

```
index.php          Tela de login
Sistema/
  Conexao/         Conexão com o banco e configuração
  Controller/      Consultas ao banco
  Model/           Classes de filme e usuário
  Services/        Validação dos formulários e ações
  View/            Telas do sistema
  Includes/        Topo, rodapé e estilo
```

## 🚀 Como rodar

1. Coloque a pasta do projeto dentro do `htdocs` do [XAMPP](https://www.apachefriends.org/) e ligue o Apache e o MySQL.
2. Copie `Sistema/Conexao/config.exemplo.php` como `config.local.php`, na mesma pasta, e preencha com os seus dados.
3. Crie no MySQL um banco com as tabelas `usuarios` e `filmes`. O arquivo do banco não está neste repositório.
4. Abra a pasta do projeto pelo `localhost` no navegador.

## 📚 O que aprendi

- Organizar o código em camadas, separando telas, regras e banco
- Fazer um CRUD completo com consultas preparadas
- Controlar o acesso às páginas com sessão
- Guardar senhas e dados de acesso fora do código

## 🔜 Próximos passos

- [ ] Guardar as senhas dos usuários com `password_hash`

---

Feito por **[Taylor Gomes](https://github.com/Taylorgms)** 💙
