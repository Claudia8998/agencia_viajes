<?php
class Destino {

    public $nombreHotel;
    public $ciudad;
    public $pais;
    public $fechaViaje;
    public $duracionViaje;

    public function __construct($nombreHotel, $ciudad, $pais, $fechaViaje, $duracionViaje)
    {
        $this->nombreHotel = $nombreHotel;
        $this->ciudad = $ciudad;
        $this->pais = $pais;
        $this->fechaViaje = $fechaViaje;
        $this->duracionViaje = $duracionViaje;
    }

    public function mostrarDestino()
    {
        return "
            <h2>Detalle del viaje</h2>

            <p><strong>Hotel:</strong> $this->nombreHotel</p>

            <p><strong>Ciudad:</strong> $this->ciudad</p>

            <p><strong>País:</strong> $this->pais</p>

            <p><strong>Fecha:</strong> $this->fechaViaje</p>

            <p><strong>Duración:</strong> $this->duracionViaje días</p>
        ";
    }

}

?>