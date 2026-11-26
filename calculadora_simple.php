<?php
// Funciones para cada operación
function sumar($a, $b) {
    return $a + $b;
}

function restar($a, $b) {
    return $a - $b;
}

function multiplicar($a, $b) {
    return $a * $b;
}

function dividir($a, $b) {
    if ($b == 0) {
        return "Error: No se puede dividir entre cero";
    }
    return $a / $b;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Simple</title>
    <style>
        body { font-family: Arial; max-width: 450px; margin: 30px auto; padding: 20px; }
        h2 { text-align: center; color: #333; }
        form { background: #f0f0f0; padding: 25px; border-radius: 8px; }
        label { font-weight: bold; }
        input, select, button { 
            padding: 8px; 
            margin: 8px 0; 
            width: 100%; 
            box-sizing: border-box;
            font-size: 16px;
        }
        button { 
            background: #0066cc; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-weight: bold;
        }
        .resultado { 
            margin-top: 20px; 
            padding: 15px; 
            background: #e8f4ea; 
            border-radius: 8px; 
            font-size: 18px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>🧮 Calculadora Simple</h2>

    <form method="post" action="">
        <label>Primer número:</label>
        <input type="number" name="num1" step="any" required>

        <label>Segundo número:</label>
        <input type="number" name="num2" step="any" required>

        <label>Operación:</label>
        <select name="operacion">
            <option value="suma">Suma (+)</option>
            <option value="resta">Resta (-)</option>
            <option value="multiplicacion">Multiplicación (×)</option>
            <option value="division">División (÷)</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    // Procesar el formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n1 = (float)$_POST["num1"];
        $n2 = (float)$_POST["num2"];
        $op = $_POST["operacion"];
        $resultado = "";
        $simbolo = "";

        // Seleccionar operación
        switch ($op) {
            case "suma":
                $resultado = sumar($n1, $n2);
                $simbolo = "+";
                break;
            case "resta":
                $resultado = restar($n1, $n2);
                $simbolo = "-";
                break;
            case "multiplicacion":
                $resultado = multiplicar($n1, $n2);
                $simbolo = "×";
                break;
            case "division":
                $resultado = dividir($n1, $n2);
                $simbolo = "÷";
                break;
        }

        // Mostrar resultado
        echo "<div class='resultado'>";
        if (is_string($resultado)) {
            echo $resultado;
        } else {
            echo "$n1 $simbolo $n2 = $resultado";
        }
        echo "</div>";
    }
    ?>

</body>
</html>
