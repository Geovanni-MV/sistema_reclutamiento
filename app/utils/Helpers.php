<?php
namespace App\Utils;

class Helpers {
    public function deleteSpace($str) : String {
        return str_replace(' ', '', $str);
    }

    function parsePgArray($text) {
        $text = trim($text, "{}");
        return $text === '' ? [] : str_getcsv($text);
    }

}
?>