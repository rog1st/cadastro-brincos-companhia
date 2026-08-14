<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Cadastro - Brincos e Cia</title>
    <link rel="stylesheet" href="https://w3schools.com">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-blue-grey w3-padding-16 w3-center">
        <h2>Lojas Brincos e Companhia</h2>
        <p>Página de Confirmação de Dados</p>
    </div>

    <div class="w3-container w3-content w3-white w3-card-4 w3-margin-top w3-padding-24" style="max-width:600px;">
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // 1. Recebendo e armazenando os dados em variáveis individuais
            $nomeCompleto = htmlspecialchars($_POST['txt_nome1']);
            $idade        = intval($_POST['num_idade2']);
            $profissao    = htmlspecialchars($_POST['txt_profissao3']);
            $salario      = floatval($_POST['num_salario4']);
            $experiencia  = htmlspecialchars($_POST['txt_experiencia5']);

            // 2. Apresentando as informações recebidas (uma por linha usando HTML)
            echo "<h3 class='w3-text-teal w3-border-bottom w3-padding-10'>Dados Cadastrados com Sucesso</h3>";
            echo "<ul class='w3-ul w3-border w3-round w3-white'>";
            echo "<li><strong>Nome Completo:</strong> $nomeCompleto </li>";
            echo "<li><strong>Idade:</strong> $idade anos</li>";
            echo "<li><strong>Profissão:</strong> $profissao </li>";
            echo "<li><strong>Salário Pretendido:</strong> R$ " . number_format($salario, 2, ',', '.') . "</li>";
            echo "<li><strong>Experiência Anterior:</strong> <br><span class='w3-text-gray'>" . nl2br($experiencia) . "</span></li>";
            echo "</ul>";

            // 3. Exibindo a mensagem personalizada obrigatória
            echo "<div class='w3-panel w3-pale-green w3-leftbar w3-border-green w3-margin-top w3-padding-16'>";
            echo "<h5><strong>Análise de Perfil</strong></h5>";
            echo "<p>Olá <strong>$nomeCompleto</strong>, agradecemos seu cadastro para a vaga de <strong>$profissao</strong>. ";
            echo "Avaliamos sua trajetória descrita em seu histórico: <em>\"$experiencia\"</em>. ";
            echo "Nosso setor de Recursos Humanos entrará em contato em breve!</p>";
            echo "</div>";

        } else {
            // Tratamento caso tentem acessar a página diretamente sem enviar o formulário
            echo "<div class='w3-panel w3-pale-red w3-leftbar w3-border-red w3-padding-16'>";
            echo "<p>Erro: Nenhum dado foi enviado. Por favor, utilize o formulário de cadastro.</p>";
            echo "</div>";
        }
        ?>

        <!-- 4. Link/Botão para retornar ao formulário -->
        <p class="w3-center w3-margin-top">
            <a href="cadastro.html" class="w3-button w3-teal w3-hover-dark-teal w3-round">
                &laquo; Voltar ao Formulário
            </a>
        </p>
    </div>

</body>
</html>
