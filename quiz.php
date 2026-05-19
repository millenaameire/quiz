<?php
session_start();

if (!isset($_SESSION['nome'])) {
    header('Location: index.php');
    exit;
}

$nome = $_SESSION['nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz PHP</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f5f0eb;
            font-family: 'Source Sans 3', sans-serif;
            color: #2c2c2c;
            padding: 40px 16px 60px;
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
        }

        header {
            margin-bottom: 36px;
        }

        header h1 {
            font-family: 'Lora', serif;
            font-size: 1.7rem;
            color: #1a1a1a;
        }

        header p {
            font-size: 0.9rem;
            color: #888;
            margin-top: 4px;
        }

        .logout {
            float: right;
            font-size: 0.82rem;
            color: #b07d62;
            text-decoration: none;
            font-weight: 600;
            margin-top: 6px;
        }

        .logout:hover { text-decoration: underline; }

        .questao {
            background: #fff;
            border: 1px solid #ddd6cc;
            border-radius: 4px;
            padding: 24px 28px;
            margin-bottom: 16px;
        }

        .questao p {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 14px;
            line-height: 1.5;
        }

        .numero {
            display: inline-block;
            background: #b07d62;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 2px;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .opcao {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.92rem;
            color: #444;
            transition: background 0.15s;
            margin-bottom: 2px;
        }

        .opcao:hover { background: #f5f0eb; }

        .opcao input { accent-color: #b07d62; cursor: pointer; }

        select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 0.92rem;
            font-family: inherit;
            color: #2c2c2c;
            background: #fafafa;
            cursor: pointer;
        }

        select:focus { outline: none; border-color: #b07d62; }

        .titulo {
            font-size: 0.74rem;
            color: #999;
            margin-bottom: 10px;
            font-style: italic;
        }

        .btn-enviar {
            width: 100%;
            padding: 14px;
            background: #b07d62;
            color: #fff;
            border: none;
            border-radius: 3px;
            font-size: 1rem;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.04em;
            transition: background 0.2s;
            margin-top: 8px;
        }

        .btn-enviar:hover { background: #9a6a50; }
    </style>
</head>
<body>
<div class="container">

    <header>
        <a href="logout.php" class="logout">Sair</a>
        <h1>Quiz de PHP</h1>
        <p>Olá, <?php echo htmlspecialchars($nome); ?>. Responda todas as questões.</p>
    </header>

    <form method="POST" action="resultado.php">

       
        <div class="questao">
            <span class="numero">01</span>
            <p>O comando <code>echo</code> é utilizado para:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q1" value="b" required> Exibir dados</label>
            <label class="opcao"><input type="radio" name="q1" value="a"> Receber dados</label>
            <label class="opcao"><input type="radio" name="q1" value="c"> Criar funções</label>
            <label class="opcao"><input type="radio" name="q1" value="d"> Encerrar o código</label>
        </div>

      
        <div class="questao">
            <span class="numero">02</span>
            <p>Em PHP, uma variável começa com:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q2" value="b" required> $</label>
            <label class="opcao"><input type="radio" name="q2" value="a"> #</label>
            <label class="opcao"><input type="radio" name="q2" value="c"> @</label>
            <label class="opcao"><input type="radio" name="q2" value="d"> &</label>
        </div>

       
        <div class="questao">
            <span class="numero">03</span>
            <p>Qual é uma variável válida?</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q3" value="b" required> $nome_usuario</label>
            <label class="opcao"><input type="radio" name="q3" value="a"> $1nome</label>
            <label class="opcao"><input type="radio" name="q3" value="c"> nome$</label>
            <label class="opcao"><input type="radio" name="q3" value="d"> $nome-usuario</label>
        </div>

        
        <div class="questao">
            <span class="numero">04</span>
            <p>Qual método envia dados pela URL?</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q4" value="b" required> GET</label>
            <label class="opcao"><input type="radio" name="q4" value="a"> POST</label>
        </div>

       
        <div class="questao">
            <span class="numero">05</span>
            <p>Sobre o método POST — marque as corretas:</p>
            <div class="titulo">Pode marcar mais de uma</div>
            <label class="opcao"><input type="checkbox" name="q5[]" value="b"> Mais seguro para envio de dados</label>
            <label class="opcao"><input type="checkbox" name="q5[]" value="c"> Permite envio de grande volume de dados</label>
            <label class="opcao"><input type="checkbox" name="q5[]" value="a"> Dados ficam visíveis na URL</label>
            <label class="opcao"><input type="checkbox" name="q5[]" value="d"> Só funciona com textos</label>
        </div>

        
        <div class="questao">
            <span class="numero">06</span>
            <p>Qual input é mais adequado para senha?</p>
            <div class="titulo">Lista suspensa</div>
            <select name="q6" required>
                <option value="">-- Selecione --</option>
                <option value="c">password</option>
                <option value="a">text</option>
                <option value="b">email</option>
            </select>
        </div>

        
        <div class="questao">
            <span class="numero">07</span>
            <p>Qual permite escolher apenas UMA opção?</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q7" value="b" required> radio</label>
            <label class="opcao"><input type="radio" name="q7" value="a"> checkbox</label>
            <label class="opcao"><input type="radio" name="q7" value="c"> text</label>
            <label class="opcao"><input type="radio" name="q7" value="d"> textarea</label>
        </div>

       
        <div class="questao">
            <span class="numero">08</span>
            <p>Checkbox é usado quando:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q8" value="b" required> Múltiplas opções</label>
            <label class="opcao"><input type="radio" name="q8" value="a"> Apenas uma opção</label>
        </div>

       
        <div class="questao">
            <span class="numero">09</span>
            <p>A tag &lt;select&gt; serve para:</p>
            <div class="titulo">Lista suspensa</div>
            <select name="q9" required>
                <option value="">-- Selecione --</option>
                <option value="b">Lista suspensa</option>
                <option value="a">Campo de texto</option>
                <option value="c">Botão</option>
                <option value="d">Sessão</option>
            </select>
        </div>

        
        <div class="questao">
            <span class="numero">10</span>
            <p>Qual estrutura usamos para decisão?</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q10" value="c" required> if</label>
            <label class="opcao"><input type="radio" name="q10" value="a"> for</label>
            <label class="opcao"><input type="radio" name="q10" value="b"> echo</label>
            <label class="opcao"><input type="radio" name="q10" value="d"> array</label>
        </div>

        
        <div class="questao">
            <span class="numero">11</span>
            <p>Qual estrutura usamos para repetição?</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q11" value="c" required> for</label>
            <label class="opcao"><input type="radio" name="q11" value="a"> if</label>
            <label class="opcao"><input type="radio" name="q11" value="b"> echo</label>
            <label class="opcao"><input type="radio" name="q11" value="d"> isset</label>
        </div>

        
        <div class="questao">
            <span class="numero">12</span>
            <p>Um array é:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q12" value="b" required> Uma variável com múltiplos valores</label>
            <label class="opcao"><input type="radio" name="q12" value="a"> Uma função</label>
            <label class="opcao"><input type="radio" name="q12" value="c"> Um formulário</label>
            <label class="opcao"><input type="radio" name="q12" value="d"> Um loop</label>
        </div>

       
        <div class="questao">
            <span class="numero">13</span>
            <p>Para criar uma função usamos:</p>
            <div class="titulo">Lista suspensa</div>
            <select name="q13" required>
                <option value="">-- Selecione --</option>
                <option value="b">function</option>
                <option value="a">create</option>
                <option value="c">def</option>
                <option value="d">func</option>
            </select>
        </div>

       
        <div class="questao">
            <span class="numero">14</span>
            <p>Sessões servem para:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q14" value="b" required> Armazenar no servidor</label>
            <label class="opcao"><input type="radio" name="q14" value="a"> Armazenar no navegador</label>
            <label class="opcao"><input type="radio" name="q14" value="c"> Criar HTML</label>
            <label class="opcao"><input type="radio" name="q14" value="d"> Fazer requisições</label>
        </div>

       
        <div class="questao">
            <span class="numero">15</span>
            <p>Cookies são armazenados:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q15" value="b" required> No navegador</label>
            <label class="opcao"><input type="radio" name="q15" value="a"> No servidor</label>
        </div>

       
        <div class="questao">
            <span class="numero">16</span>
            <p>Qual função pode consumir API?</p>
            <div class="titulo">Lista suspensa</div>
            <select name="q16" required>
                <option value="">-- Selecione --</option>
                <option value="b">file_get_contents</option>
                <option value="a">echo</option>
                <option value="c">isset</option>
                <option value="d">print_r</option>
            </select>
        </div>

       
        <div class="questao">
            <span class="numero">17</span>
            <p>Sobre cURL — marque as corretas:</p>
            <div class="titulo">Pode marcar mais de uma</div>
            <label class="opcao"><input type="checkbox" name="q17[]" value="a"> Faz requisições HTTP</label>
            <label class="opcao"><input type="checkbox" name="q17[]" value="b"> Consome APIs</label>
            <label class="opcao"><input type="checkbox" name="q17[]" value="c"> Apenas imprime dados</label>
            <label class="opcao"><input type="checkbox" name="q17[]" value="d"> Substitui sessão</label>
        </div>

       
        <div class="questao">
            <span class="numero">18</span>
            <p>Para acessar dados via POST usamos:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q18" value="b" required> $_POST</label>
            <label class="opcao"><input type="radio" name="q18" value="a"> $_GET</label>
            <label class="opcao"><input type="radio" name="q18" value="c"> $_SESSION</label>
            <label class="opcao"><input type="radio" name="q18" value="d"> $_COOKIE</label>
        </div>

       
        <div class="questao">
            <span class="numero">19</span>
            <p>Para verificar se uma variável existe:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q19" value="b" required> isset()</label>
            <label class="opcao"><input type="radio" name="q19" value="a"> check()</label>
            <label class="opcao"><input type="radio" name="q19" value="c"> exist()</label>
            <label class="opcao"><input type="radio" name="q19" value="d"> verify()</label>
        </div>

        
        <div class="questao">
            <span class="numero">20</span>
            <p>Para iniciar uma sessão usamos:</p>
            <div class="titulo">Escolha uma opção</div>
            <label class="opcao"><input type="radio" name="q20" value="b" required> session_start()</label>
            <label class="opcao"><input type="radio" name="q20" value="a"> start_session()</label>
            <label class="opcao"><input type="radio" name="q20" value="c"> init_session()</label>
            <label class="opcao"><input type="radio" name="q20" value="d"> begin_session()</label>
        </div>

        <button type="submit" class="btn-enviar">Ver Resultado</button>
    </form>

</div>
</body>
</html>
