<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
</head>
<body>

    <h1>Calculadora</h1>

    <form action="/calculadora" method="POST">
        @csrf

        <!-- INPUTS -->

        <input
            type="number"
            name="num1"
            placeholder="Número 1"
            required
        >

        <input
            type="number"
            name="num2"
            placeholder="Número 2"
        >

        <br><br>

        <!-- BOTONES NÚMEROS -->

        <button type="button">7</button>
        <button type="button">8</button>
        <button type="button">9</button>

        <br><br>

        <button type="button">4</button>
        <button type="button">5</button>
        <button type="button">6</button>

        <br><br>

        <button type="button">1</button>
        <button type="button">2</button>
        <button type="button">3</button>

        <br><br>

        <button type="button">0</button>

        <br><br>

        <!-- BOTONES OPERACIONES -->

        <button type="submit" name="operacion" value="sumar">+</button>

        <button type="submit" name="operacion" value="restar">-</button>

        <button type="submit" name="operacion" value="multiplicar">×</button>

        <button type="submit" name="operacion" value="dividir">÷</button>

        <button type="submit" name="operacion" value="potencia">x²</button>

        <button type="submit" name="operacion" value="raiz">√</button>

        <!-- LIMPIAR -->

        <button type="reset">C</button>

    </form>

    <!-- RESULTADO -->

    @if(isset($resultado))
        <h2>Resultado: {{ $resultado }}</h2>
    @endif

    <!-- ERROR -->

    @if(session('error'))
        <p style="color:red">
            {{ session('error') }}
        </p>
    @endif

</body>
</html>