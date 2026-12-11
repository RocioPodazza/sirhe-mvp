<?php
 
namespace App\Enum;

enum EstadoCaso: string
{
    case ABIERTO = 'Abierto';
    case EN_PROCESO = 'En proceso';
    case PENDIENTE = 'Pendiente';
    case CERRADO = 'Cerrado';

    public function getLabel(): string
    {
        return $this->value;
    }
}