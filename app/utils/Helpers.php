<?php
namespace App\Utils;

class Helpers {
    public function deleteSpace($str) : String {
        return str_replace(' ', '', $str);
    }

    public function parsePgArray($text) {
        $text = trim($text, "{}");
        return $text === '' ? [] : str_getcsv($text);
    }

    function generarValorOpcion(string $texto): string
    {
        $valor = trim($texto);
        $valor = mb_strtolower($valor, 'UTF-8');

        // Quitar acentos
        $valor = iconv('UTF-8', 'ASCII//TRANSLIT', $valor);

        // Reemplazar caracteres no alfanuméricos por guion bajo
        $valor = preg_replace('/[^a-z0-9]+/', '_', $valor);

        // Quitar guiones bajos al inicio y final
        $valor = trim($valor, '_');

        return $valor;
    }

}
?>