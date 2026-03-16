<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class Polizas3Export implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function headings(): array
    {
        return [
            'Codigo_Poliza',
            'Valor_Poliza',
            'Tipo_Poliza',
            'Vigencia_Desde',
            'Plazo',
            'Observaciones',
            'aseguradora_id',
            'Aseguradora',
            'afianzado_id',
            'Afianzado',
            'contrato_id',
            'Codigo_Contrato',
            'Nombre_Contrato',
            'Estado_Poliza',
            'Administrador_Contrato',
            'Renovacion',
            'Fecha_Cierre',
            'Fecha_Creacion'
        ];
    }

    public function collection()
    {
        $polizas = DB::table('polizas')
            ->join('aseguradoras', 'polizas.aseguradora_id', '=', 'aseguradoras.id')
            ->join('contratos', 'polizas.contrato_id', '=', 'contratos.id')
            ->join('afianzados', 'contratos.afianzado_id', '=', 'afianzados.id')
            ->select(
                'polizas.Codigo_Poliza',
                'polizas.Valor_Poliza',
                'polizas.Tipo_Poliza',
                'polizas.Vigencia_Desde',
                'polizas.Plazo',
                'polizas.Observaciones',
                'aseguradoras.id as aseguradora_id',
                'aseguradoras.Razon_Social as Aseguradora',
                'afianzados.id as afianzado_id',
                'afianzados.afianzado as Afianzado',
                'contratos.id as contrato_id',
                'contratos.Codigo_Contrato as Codigo_Contrato',
                'contratos.Nombre_Contrato',
                'polizas.Estado as Estado_Poliza',
                'contratos.administrador as Administrador_Contrato',
                'polizas.Renovacion',
                'polizas.Fecha_Cierre',
                'polizas.created_at as Fecha_Creacion'
            )
            ->get();
            
        return $polizas;
    }
}