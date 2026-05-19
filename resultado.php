<?php
session_start();

if (!isset($_SESSION['nome'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: quiz.php');
    exit;
}


$gabarito = [
    'q1'  => ['b'],
    'q2'  => ['b'],
    'q3'  => ['b'],
    'q4'  => ['b'],
    'q5'  => ['b', 'c'],       
    'q6'  => ['c'],
    'q7'  => ['b'],
    'q8'  => ['b'],
    'q9'  => ['b'],
    'q10' => ['c'],
    'q11' => ['c'],
    'q12' => ['b'],
    'q13' => ['b'],
    'q14' => ['b'],
    'q15' => ['b'],
    'q16' => ['b'],
    'q17' => ['a', 'b'],       
    'q18' => ['b'],
    'q19' => ['b'],
    'q20' => ['b'],
];

function corrigir(array $respostas, array $gabarito): int
{
    $acertos = 0;

    foreach ($gabarito as $questao => $corretas) {
        $resposta = isset($respostas[$questao])
            ? (array) $respostas[$questao]
            : [];

        sort($corretas);
        sort($resposta);

        if ($resposta === $corretas) {
            $acertos++;
        }
    }

    return $acertos;
}


$respostas = [];
foreach (array_keys($gabarito) as $q) {
    if (isset($_POST[$q])) {
        $respostas[$q] = $_POST[$q];
    }
}

$total   = corrigir($respostas, $gabarito);
$nome    = $_SESSION['nome'];
$email   = $_COOKIE['email_usuario'] ?? 'não disponível';


function mensagemDesempenho(int $total): string
{
    if ($total <= 10) {
        return 'Precisa revisar o conteúdo.';
    } elseif ($total <= 17) {
        return 'Quase lá! Mais um pouco de estudo.';
    } else {
        return 'Excelente! Você dominou o conteúdo.';
    }
}

$mensagem = mensagemDesempenho($total);

$frase = '';
$json = @file_get_contents('https://api.quotable.io/random?tags=motivational|wisdom&maxLength=120');

if ($json !== false) {
    $dados = json_decode($json, true);
    if (isset($dados['content'])) {
        $frase = $dados['content'];
        if (isset($dados['author'])) {
            $frase .= ' — ' . $dados['author'];
        }
    }
}

if ($frase === '') {
 
    $frases = [
        'O aprendizado é uma jornada, não um destino.',
        'Cada erro é uma lição disfarçada.',
        'Persistência transforma iniciantes em especialistas.',
        'Programar é resolver problemas, um de cada vez.',
    ];
    $frase = $frases[array_rand($frases)];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado — Quiz PHP</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f5f0eb;
            font-family: 'Source Sans 3', sans-serif;
            color: #2c2c2c;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .card {
            background: #fff;
            border: 1px solid #ddd6cc;
            border-radius: 4px;
            padding: 48px 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        h1 {
            font-family: 'Lora', serif;
            font-size: 1.6rem;
            color: #1a1a1a;
            margin-bottom: 28px;
        }

        .nome {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

           

        .email span:first-child {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #999;
        }

       

        .placar {
            text-align: center;
            margin: 32px 0;
            padding: 28px;
            background: #f5f0eb;
            border-radius: 4px;
        }

        .placar .numero {
            font-family: 'Lora', serif;
            font-size: 3.5rem;
            font-weight: 600;
            color: #b07d62;
            line-height: 1;
        }

        .placar .de { font-size: 0.9rem; color: #888; margin-top: 4px; }

        .desempenho {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-top: 12px;
        }

        .frase {
            background: #faf7f4;
            border-left: 3px solid #b07d62;
            padding: 14px 18px;
            font-size: 0.88rem;
            color: #555;
            line-height: 1.6;
            margin-top: 28px;
            border-radius: 0 3px 3px 0;
            font-style: italic;
        }

        .frase strong {
            display: block;
            font-size: 0.72rem;
            font-style: normal;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #b07d62;
            margin-bottom: 6px;
        }

        .acoes {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .acoes a {
            flex: 1;
            text-align: center;
            padding: 11px;
            border-radius: 3px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.03em;
            transition: background 0.2s, color 0.2s;
        }

        .btn-tentar {
            background: #b07d62;
            color: #fff;
        }

        .btn-tentar:hover { background: #9a6a50; }

        .btn-sair {
            background: transparent;
            color: #b07d62;
            border: 1px solid #b07d62;
        }

        .btn-sair:hover { background: #f5f0eb; }
    </style>
</head>
<body>
<div class="card">
    <h1>Resultado</h1>

    <div class="nome">
        <span>Nome</span>
        <span><?php echo htmlspecialchars($nome); ?></span>
    </div>
    <div class="email">
        <span>E-mail</span>
        <span><?php echo htmlspecialchars($email); ?></span>
    </div>

    <div class="placar">
        <div class="numero"><?php echo $total; ?></div>
        <div class="de">de 20 questões</div>
        <div class="desempenho"><?php echo htmlspecialchars($mensagem); ?></div>
    </div>

    <?php if ($frase !== ''): ?>
    <div class="frase">
        <strong>Frase do dia</strong>
        <?php echo htmlspecialchars($frase); ?>
    </div>
    <?php endif; ?>

    <div class="acoes">
        <a href="quiz.php" class="btn-tentar">Tentar novamente</a>
        <a href="logout.php" class="btn-sair">Sair</a>
    </div>
</div>
</body>
</html>
