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
            'Codigo_Contrato',
            'Denominacion_Contrato',
            'Estado',
            'Renovacion',
            'Created_at',
            'Updated_at'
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
            'aseguradoras.Razon_Social as Razon_Social',
            'aseguradoras.afianzado as Afianzado',
            'contratos.Codigo_Contrato as Codigo_Contrato',
            'contratos.Nombre_Contrato as Denominacion_Contrato',
            'polizas.Estado',
            'polizas.Renovacion',
            'polizas.created_at',
             DB::raw('count(polizas.id) as cant_Polizas'),)
        ->where('polizas.Estado', '=','1')
        
            ->groupBy(
            'Codigo_Poliza',
            'Valor_Poliza',
            'Tipo_Poliza',
            'Vigencia_Desde',
            'Plazo',
            'contratos.Observaciones',
            'aseguradoras.Razon_Social as Razon_Social',
            'contratos.Codigo_Contrato as Codigo_Contrato',
            'contratos.Nombre_Contrato as Denominacion_Contrato',
            'polizas.Estado',
            'polizas.Renovacion',
            'polizas.created_at',)
        ->get();
        echo $polizas;
        return $polizas;
    }
}
