<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Página Personal</title>

    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <div class="contenedor">

        <h1>Mi Página Personal</h1>

        <img src="https://via.placeholder.com/150" alt="Mi foto">

        <h2>Información Personal</h2>

        <p><strong>Nombre:</strong> Tu Nombre</p>
        <p><strong>Carrera:</strong> Ingeniería de Software</p>
        <p><strong>Edad:</strong> 20 años</p>
        <p><strong>Hobbies:</strong> Videojuegos, programación y música</p>

        <hr>

        <h2>Calculadora PHP</h2>

        <form method="POST">

            <input type="number" name="num1" placeholder="Número 1" required>

            <input type="number" name="num2" placeholder="Número 2" required>

            <select name="operacion">
                <option value="sumar">Sumar</option>
                <option value="restar">Restar</option>
                <option value="multiplicar">Multiplicar</option>
                <option value="dividir">Dividir</option>
            </select>

            <button type="submit">Calcular</button>

        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $num1 = $_POST["num1"];
            $num2 = $_POST["num2"];
            $operacion = $_POST["operacion"];

            switch($operacion) {

                case "sumar":
                    $resultado = $num1 + $num2;
                    break;

                case "restar":
                    $resultado = $num1 - $num2;
                    break;

                case "multiplicar":
                    $resultado = $num1 * $num2;
                    break;

                case "dividir":
                    if($num2 != 0) {
                        $resultado = $num1 / $num2;
                    } else {
                        $resultado = "No se puede dividir entre cero";
                    }
                    break;
            }

            echo "<h3>Resultado: $resultado</h3>";
        }

        ?>

    </div>

</body>
</html>