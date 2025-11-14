# hito<?php
class pedido {

    public $id;
    public $id_cliente;
    public $fecha;
    public $estado;
    public $total;

    public function __construct($id_cliente){
        $this->cliente = $id_cliente;
        $this->fecha = date ('y-m-d H:i:s');
        $this->total = 0;
    }
}