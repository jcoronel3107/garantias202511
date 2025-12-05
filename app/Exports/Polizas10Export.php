<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;



class Polizas10Export implements FromCollection, WithHeadings,ShouldAutoSize
{
    
    /**
    * @return \Illuminate\Support\Collection
    */

    public function headings(): array
    {
        return [
            'cant_Polizas','Codigo_Contrato','Nombre_Contrato','administrador','Codigo_Poliza','Estado','Tipo_Poliza','Afianzado_id','afianzado',
        ];
    }

    public function collection()
    {
        
        return DB::table('contratos')
            ->join('polizas','contrato_id','=','contratos.id')
            ->join('afianzados','afianzado_id','=','afianzados.id')
            ->select(DB::raw('count(Codigo_Contrato) as cant_Polizas'),
                            'Codigo_Contrato',
                            'Nombre_Contrato', 
                            'administrador' ,
                            'polizas.Codigo_Poliza' ,
                            'polizas.Estado' ,
                            'polizas.Tipo_Poliza',
                            'Afianzado_id', 
                            'afianzados.afianzado',
            )
            ->groupBy('contratos.codigo_Contrato',
            'contratos.Nombre_Contrato','contratos.administrador','polizas.Codigo_Poliza',
            'polizas.Estado','polizas.Tipo_Poliza','contratos.afianzado_id','afianzados.afianzado')
            ->get();
    }
}
