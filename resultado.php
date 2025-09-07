<?php
// Recebendo os dados do formulário via POST
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$matricula = isset($_POST['matricula']) ? trim($_POST['matricula']) : '';
$nota1 = isset($_POST['nota1']) ? floatval($_POST['nota1']) : null;
$nota2 = isset($_POST['nota2']) ? floatval($_POST['nota2']) : null;

// Função para validar notas
function validarNota($nota) {
    return is_numeric($nota) && $nota >= 0 && $nota <= 10;
}

// Verificando se os campos foram preenchidos corretamente
if ($nome === '' || $matricula === '' || !validarNota($nota1) || !validarNota($nota2)) {
    echo "<h2 style='color:red; text-align:center;'>Erro: Dados inválidos ou incompletos!</h2>";
    echo '<p style="text-align:center;"><a href="formulario.html">Voltar ao formulário</a></p>';
    exit;
}

// Calculando a média
$media = ($nota1 + $nota2) / 2;

// Determinando o status do aluno
if ($media >= 7) {
    $status = "Aprovado";
    $statusClass = "aprovado";
} elseif ($media >= 4 && $media < 7) {
    $status = "Prova Final";
    $statusClass = "final";
} else {
    $status = "Reprovado";
    $statusClass = "reprovado";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Aluno</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        p {
            font-size: 16px;
            margin: 8px 0;
        }

        .status {
            font-size: 18px;
            font-weight: bold;
            padding: 10px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 15px;
        }

        .aprovado {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .final {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .reprovado {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 10px 16px;
            border-radius: 6px;
        }

        a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Resultado do Aluno</h2>
        <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome); ?></p>
        <p><strong>Matrícula:</strong> <?php echo htmlspecialchars($matricula); ?></p>
        <p><strong>Média:</strong> <?php echo number_format($media, 2); ?></p>
        <p class="status <?php echo $statusClass; ?>">
            <?php echo $status; ?>
        </p>
        <br>
        <a href="formulario.html">Voltar ao formulário</a>
    </div>
</body>
</html>
