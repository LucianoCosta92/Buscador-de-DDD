<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Buscador de DDD</title>
</head>
<body>
    <?php
        $ddd = $_POST['ddd'];
    ?>
    <main>
        <h1>Buscador de DDD</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <p>
                <label for="ddd">DDD:</label>
                <input type="number" maxlength="2" placeholder="Digite o DDD" name="ddd" id="ddd" required>
            </p>
            <p>
                <input type="submit" value="Pesquisar">
            </p>
        </form>
    </main>
    <section id="resultado">
        <h2>Resultado da busca [DDD=<?=$ddd?>]</h2>
        <?php
            // $ddd = $_POST['ddd'];
            $url = "https://brasilapi.com.br/api/ddd/v1/".$ddd;
            $dados = json_decode(@file_get_contents($url), true);

            if($dados == false){
                echo "Não foi possível consultar o DDD!";
            } else {
                if(isset($dados->error) || isset($dados->message)){
                    echo "DDD inválido ou inexistente!";
                } else {
                    echo "<strong>Estado:</strong> " . $dados['state']. "<br><br>";
                    $cidades = $dados['cities'];
                    $collator = new Collator("pt_BR");
                    $collator->sort($cidades); // ordenada considerando sinais
                    echo "<strong>Cidades:</strong> <br>";
                    foreach($cidades as $c){
                        echo $c . "<br>";
                    }
                }
            }
        ?>
    </section>
</body>
</html>