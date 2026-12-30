<?php

class Prestamo {

    // Atributos privados
    private $monto;
    private $tasaInteres;
    private $plazo;

    // Constructor
    public function __construct($monto, $tasaInteres, $plazo) {
        $this->monto = $monto;
        $this->tasaInteres = $tasaInteres;
        $this->plazo = $plazo;
    }

    // Calcular el interés generado
    public function calcularInteres() {
        return $this->monto * ($this->tasaInteres / 100) * ($this->plazo / 12);
    }

    // Calcular el total a pagar
    public function calcularTotalPagar() {
        return $this->monto + $this->calcularInteres();
    }

    // Calcular la cuota mensual
    public function calcularCuotaMensual() {
        return $this->calcularTotalPagar() / $this->plazo;
    }

    // Obtener resumen del préstamo
    public function obtenerResumen() {
        return [
            "monto" => $this->monto,
            "interes" => $this->calcularInteres(),
            "total" => $this->calcularTotalPagar(),
            "cuota" => $this->calcularCuotaMensual()
        ];
    }
}
