<?php 
    include('layouts/header.php'); 
?>

<main class="main-container">
    <?php
    $data_nascimento_str = $_POST['data_nascimento'];
    $signos_xml = simplexml_load_file('signos.xml');
    $signo_encontrado = null;

    try {
        $data_nascimento = DateTime::createFromFormat('Y-m-d', $data_nascimento_str);

        if ($data_nascimento === false) {
            throw new Exception("Formato de data recebido é inválido.");
        }

        $ano_nascimento = $data_nascimento->format('Y');

        foreach ($signos_xml->signo as $signo) {
            $data_inicio = DateTime::createFromFormat('d/m/Y', $signo->dataInicio . '/' . $ano_nascimento);
            $data_fim = DateTime::createFromFormat('d/m/Y', $signo->dataFim . '/' . $ano_nascimento);
            
            if ($data_inicio > $data_fim) {
                if ($data_nascimento >= $data_inicio || $data_nascimento <= $data_fim) {
                    $signo_encontrado = $signo;
                    break;
                }
            } else {
                if ($data_nascimento >= $data_inicio && $data_nascimento <= $data_fim) {
                    $signo_encontrado = $signo;
                    break;
                }
            }
        }

        if ($signo_encontrado) {
            echo '<div class="result-card">';
            echo '<h1>' . $signo_encontrado->signoNome . '</h1>';
            echo '<p>' . $signo_encontrado->descricao . '</p>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-warning">Não foi possível encontrar seu signo.</div>';
        }
    } catch (Exception $e) {
        echo '<div class="alert alert-danger">Ocorreu um erro ao processar a data. Tente novamente.</div>';
    }
    ?>
    <a href="index.php" class="back-link">Voltar</a>
</main>

<?php 
    echo '</div></body></html>'; 
?>