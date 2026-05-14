<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reajustador de Preços</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #2b1d82; /* Fundo roxo escuro */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        main {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.3);
        }

        h1 {
            color: #1a1a1a;
            margin-top: 0;
            font-size: 24pt;
            text-align: center;
        }

        .form-container {
            background-color: #d8d6eb; /* Fundo lilás claro do formulário */
            padding: 20px;
            border-radius: 8px;
        }

        label {
            display: block;
            background-color: #b8b3d9;
            padding: 5px 10px;
            border-radius: 4px;
            width: fit-content;
            font-size: 10pt;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 14pt;
            margin-bottom: 20px;
        }

        input[type="range"] {
            width: 100%;
            margin-bottom: 25px;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 4px;
            font-size: 13pt;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background-color: #45a049;
        }

        .result-section {
            width: 100%;
            max-width: 450px;
            margin-top: 30px;
            color: white;
            text-align: left;
        }

        .result-section h2 {
            color: #ffffff;
            font-size: 18pt;
            margin-bottom: 15px;
        }

        .result-text {
            font-size: 12pt;
            line-height: 1.6;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <main>
        <h1>Reajustador de Preços</h1>
        
        <div class="form-container">
            <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
                <label for="preco">Preço do Produto:</label>
                <input type="number" name="preco" id="preco" min="0" step="0.01" value="<?=$_GET['preco'] ?? '0'?>" required>

                <label for="reaj">Percentual de Reajuste (<span id="p">50</span>%)</label>
                <input type="range" name="reaj" id="reaj" min="0" max="100" step="1" 
                       oninput="p.innerText = this.value" value="<?=$_GET['reaj'] ?? '50'?>">

                <button type="submit" class="btn-submit">Calcular Reajuste</button>
            </form>
        </div>
    </main>

    <?php
        // Captura os dados enviados pelo formulário
        $preco = $_GET['preco'] ?? 0;
        $reaj = $_GET['reaj'] ?? 0;

        // Só exibe o resultado se o preço for enviado
        if ($preco > 0) {
            $aumento = ($preco * $reaj) / 100;
            $novoPreco = $preco + $aumento;
    ?>
    <section class="result-section">
        <h2>Resultado do Reajuste</h2>
        <p class="result-text">
            O produto que custava <span class="bold">R$ <?=number_format($preco, 2, ",", ".")?></span> 
            com um reajuste de <span class="bold"><?=number_format($reaj, 2, ",", ".")?>%</span> 
            passará a custar <span class="bold">R$ <?=number_format($novoPreco, 2, ",", ".")?></span>.
        </p>
    </section>
    <?php } ?>

    <script>
        // Garante que o número da porcentagem no label inicie correto ao carregar a página
        window.onload = function() {
            document.getElementById('p').innerText = document.getElementById('reaj').value;
        };
    </script>

</body>
</html>