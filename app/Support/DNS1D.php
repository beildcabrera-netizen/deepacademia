<?php

namespace App\Support;

use Picqer\Barcode\BarcodeGenerator;
use Picqer\Barcode\BarcodeGeneratorSVG;

class DNS1D
{
    public function getBarcodeSVG(string $codigo, string $tipo = 'C128', int $ancho = 2, int $alto = 60, string $color = 'black'): string
    {
        $tipoBarcode = $this->mapTipo($tipo);

        $generador = new BarcodeGeneratorSVG();
        $svg = $generador->getBarcode($codigo, $tipoBarcode, $ancho, $alto);

        return trim(str_replace('<?xml version="1.0" encoding="UTF-8"?>', '', $svg));
    }

    private function mapTipo(string $tipo): string
    {
        $mapa = [
            'C128' => BarcodeGenerator::TYPE_CODE_128,
            'C128A' => BarcodeGenerator::TYPE_CODE_128_A,
            'C128B' => BarcodeGenerator::TYPE_CODE_128_B,
            'C39' => BarcodeGenerator::TYPE_CODE_39,
            'EAN13' => BarcodeGenerator::TYPE_EAN_13,
            'UPCA' => BarcodeGenerator::TYPE_UPC_A,
        ];

        return $mapa[$tipo] ?? BarcodeGenerator::TYPE_CODE_128;
    }
}
