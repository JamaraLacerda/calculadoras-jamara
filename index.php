<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadoras da JAMARA</title>

    <style>
        body {
            font-family: 'Cascadia Code', monospace;
            background-color: #ffe6f0;
            padding: 20px;
        }

        h1, h2 {
            color: #cc3366;
        }

        .pagina-dividida {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .lado-esquerdo,
        .lado-direito {
            flex: 1;
            padding: 20px;
            background: #fff0f5;
            border-radius: 10px;
            box-shadow: 2px 2px 8px #e0b2d1;
        }

        form {
            margin-bottom: 20px;
        }

        input, select {
            display: block;
            margin: 8px 0 16px;
            padding: 8px;
            border: 1px solid #cc3366;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #cc3366;
            color: white;
            cursor: pointer;
        }

        .caixinha {
            background: #ffaae887;
            padding: 15px;    
            margin-top: 20px;
            border-radius: 10px;          
            box-shadow: 2px 2px 8px #dca7c3; 
            font-family: 'Cascadia Code'; 
            color: #cc3366;               
            font-size: 16px;
        }
    </style>
</head>
<body>

<?php
$mensagem_idade = "";
$mensagem_calc = "";
$mensagem_nome = "";
$mensagem_parimpar = "";

class Calculadora {
    public function soma($a, $b) {
        return $a + $b;
    }
    public function sub($a, $b) {
        return $a - $b;
    }
    public function div($a, $b) {
        return $b != 0 ? $a / $b : "Erro: divisão por zero!";
    }
    public function mult($a, $b) {
        return $a * $b;
    }
}
class CalculadoraIdade {
    public function calcular($dia, $mes, $ano) {
        $hoje = new DateTime();
        $nascimento = DateTime::createFromFormat('Y-m-d', "$ano-$mes-$dia");

        if (!$nascimento || $nascimento > $hoje) {
            return "<h2>Data inválida!</h2>";
        }

        $idade = $hoje->diff($nascimento)->y;
        $aniversarioEsteAno = DateTime::createFromFormat('Y-m-d', $hoje->format('Y') . "-$mes-$dia");

        if ($aniversarioEsteAno > $hoje) {
            $mensagem = "A idade chega pra todos né! Você vai completar <strong>" . ($idade + 1) . "</strong> anos em 2025! 🎂";
        } else {
            $mensagem = "Tá ficando velho(a)👵🏼🧓🏼 né😅 já está com <strong>$idade</strong> anos!";
        }

        return $mensagem;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["tipo"])) {
    $tipo = $_POST["tipo"];

    if ($tipo == "idade") {
        $dia = $_POST["dia"];
        $mes = $_POST["mes"];
        $ano = $_POST["ano"];
        $calcIdade = new CalculadoraIdade();
        $mensagem_idade = $calcIdade->calcular($dia, $mes, $ano);
    }

    if ($tipo == "aritmetica") {
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];
        $operacao = $_POST["operacao"];
        $calc = new Calculadora();

        switch ($operacao) {
            case "soma":
                $resultado = $calc->soma($num1, $num2);
                break;
            case "sub":
                $resultado = $calc->sub($num1, $num2);
                break;
            case "div":
                $resultado = $calc->div($num1, $num2);
                break;
            case "mult":
                $resultado = $calc->mult($num1, $num2);
                break;
            default:
                $resultado = "Operação inválida!";
        }

        $mensagem_calc = "Resultado: <strong>$resultado</strong>";
    }

    if ($tipo == "nome") {
        $nome = htmlspecialchars($_POST["nome"]);
        $mensagem_nome = "Olá, <strong>$nome</strong>, seja bem-vindo(a) à minha página 👋☺️!!";
    }

    if ($tipo == "parimpar") {
        $num = $_POST["numero"];
        if ($num % 2 == 0) {
            $mensagem_parimpar = "O número <strong>$num</strong> é <strong>par</strong>! ";
        } else {
            $mensagem_parimpar = "O número <strong>$num</strong> é <strong>ímpar</strong>! ";
        }
    }
}
?>

<div class="pagina-dividida">
    <div class="lado-esquerdo">
        <h1>Calcular Idade 📆</h1>
        <form method="POST">
            <input type="hidden" name="tipo" value="idade">
            <label>Dia do nascimento:</label>
            <input type="number" name="dia" min="1" max="31" required>

            <label>Mês do nascimento:</label>
            <input type="number" name="mes" min="1" max="12" required>

            <label>Ano do nascimento:</label>
            <input type="number" name="ano" min="1900" max="2100" required>

            <input type="submit" value="Calcular Idade">
        </form>
        <?php if (!empty($mensagem_idade)) echo "<div class='caixinha'>$mensagem_idade</div>"; ?>

        <h1>Calculadora 🧮</h1>
        <form method="POST">
            <input type="hidden" name="tipo" value="aritmetica">
            <label>Coloque seu número:</label>
            <input type='number' name='num1' required>

            <label>Coloque outro número:</label>
            <input type='number' name='num2' required>

            <label>Escolha a operação:</label>
            <select name="operacao" required>
                <option value="soma">Soma</option>
                <option value="sub">Subtração</option>
                <option value="mult">Multiplicação</option>
                <option value="div">Divisão</option>
            </select>

            <input type="submit" value="Calcular">
        </form>
        <?php if (!empty($mensagem_calc)) echo "<div class='caixinha'>$mensagem_calc</div>"; ?>
    </div>

    <div class="lado-direito">
        <h1>Digite seu nome🤖</h1>
        <form method="POST">
            <input type="hidden" name="tipo" value="nome">
            <input type="text" name="nome" placeholder="Seu nome aqui" required>
            <input type="submit" value="Enviar">
        </form>
        <?php if (!empty($mensagem_nome)) echo "<div class='caixinha'>$mensagem_nome</div>"; ?>

        <h1>Par ou Ímpar? 🔢</h1>
        <form method="POST">
            <input type="hidden" name="tipo" value="parimpar">
            <input type="number" name="numero" placeholder="Digite um número" required>
            <input type="submit" value="Verificar">
        </form>
        <?php if (!empty($mensagem_parimpar)) echo "<div class='caixinha'>$mensagem_parimpar</div>"; ?>
    </div>
</div>
</body>
</html>
