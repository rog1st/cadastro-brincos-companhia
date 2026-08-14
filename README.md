# 💍 Sistema de Cadastro - Lojas Brincos e Companhia

Este projeto consiste em um sistema de cadastro de novos colaboradores desenvolvido para as **Lojas Brincos e Companhia**. O sistema coleta dados profissionais e de perfil dos candidatos por meio de um formulário estruturado e processa as informações em uma página de confirmação dinâmica.

## 🛠️ Tecnologias Utilizadas

*   **HTML5**: Estruturação dos dados e inputs do formulário.
*   **PHP**: Lógica de programação, recebimento, tratamento de dados (POST) e exibição dinâmica.
*   **W3.CSS**: Framework CSS leve utilizado para a estilização visual responsiva e moderna.

## 📋 Requisitos do Projeto Atendidos

*   [x] Desenvolvimento do formulário em `cadastro.html` utilizando o método **POST**.
*   [x] Atributos `name` dos campos customizados incluindo números (ex: `txt_nome1`, `num_idade2`).
*   [x] Processamento em `processaCadastro.php` armazenando dados em variáveis individuais.
*   [x] Exibição das informações coletadas linha por linha.
*   [x] Geração de mensagem final personalizada integrando obrigatoriamente Nome, Profissão e Experiência.
*   [x] Inclusão de botão de retorno para o formulário inicial.

## 🚀 Como Executar o Projeto Localmente

Como o projeto utiliza **PHP**, ele não pode ser executado abrindo o arquivo diretamente no navegador. É necessário um ambiente de servidor local.

1. Baixe e instale o [XAMPP](https://apachefriends.org).
2. Copie a pasta deste projeto (ou baixe o ZIP do repositório) e cole dentro do diretório de servidores do XAMPP:
   * No Windows: `C:\xampp\htdocs\`
3. Abra o **XAMPP Control Panel** e clique em **Start** no módulo **Apache**.
4. Abra o seu navegador e acesse o endereço:
   ```text
   http://localhost/NOME_DA_SUA_PASTA/cadastro.html
   ```

## 🧠 Relatório de Desenvolvimento e Uso de IA

Conforme as diretrizes de transparência do projeto, o desenvolvimento contou com o auxílio de Inteligência Artificial com as seguintes adaptações humanas:

*   **Prompt Original:** Solicitação de estrutura básica de formulário e recepção em PHP utilizando classes W3.CSS.
*   **Aproveitamento:** Utilização da folha de estilos W3.CSS para design limpo e estruturação estrutural das tags HTML.
*   **Alterações Próprias (Lógica de Programação):**
    1.  **Segurança (Sanitização):** Implementação manual de `htmlspecialchars()`, `intval()` e `floatval()` para evitar vulnerabilidades de injeção de código (XSS), algo que não constava na sugestão inicial da IA.
    2.  **Regra de Nomenclatura:** Modificação completa dos atributos `name` para incluir os números exigidos no escopo do projeto da chefia.
    3.  **Formatação de Interface:** Ajuste na exibição do salário para o padrão de moeda brasileiro (`R$`) com a função `number_format()` e tratamento de quebras de linha com `nl2br()` na caixa de texto longo.
