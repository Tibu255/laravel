<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculadoraController extends Controller
{
    public function index()
    {
        return view('calculadora');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'num1' => 'required|numeric',
            'num2' => 'nullable|numeric',
            'operacion' => 'required|string'
        ]);

        $num1 = $request->num1;
        $num2 = $request->num2;
        $operacion = $request->operacion;

        switch ($operacion) {

            case 'sumar':

                if ($num2 === null) {
                    return back()->with('error', 'Falta el segundo número');
                }

                $resultado = $num1 + $num2;
                break;

            case 'restar':

                if ($num2 === null) {
                    return back()->with('error', 'Falta el segundo número');
                }

                $resultado = $num1 - $num2;
                break;

            case 'multiplicar':

                if ($num2 === null) {
                    return back()->with('error', 'Falta el segundo número');
                }

                $resultado = $num1 * $num2;
                break;

            case 'dividir':

                if ($num2 === null) {
                    return back()->with('error', 'Falta el segundo número');
                }

                if ($num2 == 0) {
                    return back()->with('error', 'No se puede dividir entre 0');
                }

                $resultado = $num1 / $num2;
                break;

            case 'potencia':

                if ($num2 === null) {
                    return back()->with('error', 'Falta el segundo número');
                }

                $resultado = pow($num1, $num2);
                break;

            case 'raiz':

                if ($num1 < 0) {
                    return back()->with('error', 'No se puede hacer raíz de un número negativo');
                }

                $resultado = sqrt($num1);
                break;

            default:
                return back()->with('error', 'Operación no válida');
        }

        return view('calculadora', compact('resultado'));
    }
}