<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;



class Polizas9Export implements FromQuery, WithHeadings,ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function headings(): array
    {
        return [
            'Id_Poliza','Codigo_Poliza','Valor_Poliza','Tipo_Poliza','Vigencia_Desde','Plazo','observaciones','Aseguradora','Afianzado','Codigo_Contrato','Nombre_Contrato','Administrador','Estado','Renovacion','Vigecia_Hasta','Dias_Restantes',
        ];
    }

    public function __construct(string $query)
    {
        $this->query = $query;
    }

    public function query()
    {
        
        /* $polizas = DB::table('polizas')
        ->join('aseguradoras', 'aseguradora_id', '=', 'aseguradoras.id')
        ->join('contratos','contrato_id','=','contratos.id')
        ->join('afianzados','afianzado_id','=','afianzados.id')
        ->select('polizas.id','Codigo_Poliza','Valor_Poliza','Tipo_Poliza','Vigencia_Desde','Plazo','polizas.Observaciones',
                 'aseguradoras.Razon_Social as Razon_Social',
                 'afianzados.afianzado',
                 'contratos.Codigo_Contrato',
                 'contratos.Nombre_Contrato',
                 'contratos.administrador',
                 'polizas.Estado','Renovacion',
                 DB::raw('adddate(polizas.Vigencia_Desde, polizas.Plazo) as Vigecia_Hasta'),
                 DB::raw('DATEDIFF(adddate(polizas.Vigencia_Desde, polizas.Plazo), CURDATE()) as Dias_Restantes')
                )
        ->where('polizas.Estado', '=','1')
        ->where("Nombre_Contrato",'LIKE','%'.$this->query.'%')
        ->get();
        return $polizas; */

        return DB::table('polizas')
        ->join('aseguradoras', 'aseguradora_id', '=', 'aseguradoras.id')
        ->join('contratos','contrato_id','=','contratos.id')
        ->join('afianzados','afianzado_id','=','afianzados.id')
        ->select('polizas.id','Codigo_Poliza','Valor_Poliza','Tipo_Poliza','Vigencia_Desde','Plazo','polizas.Observaciones',
                 'aseguradoras.Razon_Social as Razon_Social',
                 'afianzados.afianzado',
                 'contratos.Codigo_Contrato',
                 'contratos.Nombre_Contrato',
                 'contratos.administrador',
                 'polizas.Estado','Renovacion',
                 DB::raw('adddate(polizas.Vigencia_Desde, polizas.Plazo) as Vigecia_Hasta'),
                 DB::raw('DATEDIFF(adddate(polizas.Vigencia_Desde, polizas.Plazo), CURDATE()) as Dias_Restantes')
                )
        ->where('polizas.Estado', '=','1')
        ->where("Nombre_Contrato",'LIKE','%'.$this->query.'%')
        ->orderBy("Nombre_Contrato");
    }
}
