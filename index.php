<?php
session_start();

if (isset($_SESSION['nome'])) {
    header('Location: quiz.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nome !== '' && $email !== '') {
        $_SESSION['nome'] = $nome;
        setcookie('email_usuario', $email, time() + 3600, '/');
        header('Location: quiz.php');
        exit;
    } else {
        $erro = 'Preencha todos os campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz PHP — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f0eb;
            font-family: 'Source Sans 3', sans-serif;
            color: #2c2c2c;
        }

        .card {
            background: #fff;
            border: 1px solid #ddd6cc;
            border-radius: 4px;
            padding: 48px 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        h1 {
            font-family: 'Lora', serif;
            font-size: 1.7rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
        }

        .subtitulo {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 32px;
        }

        label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 0.95rem;
            font-family: inherit;
            color: #2c2c2c;
            background: #fafafa;
            transition: border-color 0.2s;
            margin-bottom: 20px;
        }

        input:focus {
            outline: none;
            border-color: #b07d62;
            background: #fff;
        }

        .erro {
            background: #fdecea;
            color: #b94040;
            border: 1px solid #f5c2c2;
            border-radius: 3px;
            padding: 10px 14px;
            font-size: 0.88rem;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #b07d62;
            color: #fff;
            border: none;
            border-radius: 3px;
            font-size: 0.95rem;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.04em;
            transition: background 0.2s;
        }

        button:hover { background: #9a6a50; }
    </style>
</head>
<body>
<div class="card">
    <h1>Quiz de PHP</h1>
    <p class="subtitulo">Identifique-se para começar</p>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" placeholder="Seu nome completo" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="seu@email.com" required>

        <button type="submit">Entrar no Quiz</button>
    </form>
</div>
</body>
</html>
