<?php

namespace App\Exports;

use App\Poliza;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PolizasExport implements FromCollection, WithHeadings,ShouldAutoSize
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
            'Aseguradora',
            'Afianzado',
            'Codigo_Contrato',
            'Denominacion_Contrato',
            'Estado',
            'Renovacion',
            'Created_at',
            'Fecha_Cierre',
            'cant_Polizas'
        ];
    }

    public function collection()
    {
        $polizas = DB::table('polizas')
        ->join('aseguradoras', 'aseguradora_id', '=', 'aseguradoras.id')
        ->join('contratos','contrato_id','=','contratos.id')
        ->join('afianzados','afianzado_id','=','afianzados.id')
        ->select(
            'Codigo_Poliza',
            'Valor_Poliza',
            'Tipo_Poliza',
            'Vigencia_Desde',
            'Plazo',
            'contratos.Observaciones',
            'aseguradoras.Razon_Social',
            'afianzados.afianzado',
            'contratos.Codigo_Contrato',
            'contratos.Nombre_Contrato',
            'polizas.Estado',
            'polizas.Renovacion',
            'polizas.created_at',
            'polizas.Fecha_Cierre',
             DB::raw('count(polizas.id) as cant_Polizas'),)
            ->groupBy(
            'Codigo_Poliza',
            'Valor_Poliza',
            'Tipo_Poliza',
            'Vigencia_Desde',
            'Plazo',
            'polizas.Fecha_Cierre',
            'contratos.Observaciones',
            'aseguradoras.Razon_Social',
            'afianzados.afianzado',
            'contratos.Codigo_Contrato',
            'contratos.Nombre_Contrato',
            'polizas.Estado',
            'polizas.Renovacion',
            'polizas.created_at')
        ->get();
    
        return $polizas;
    }
}
