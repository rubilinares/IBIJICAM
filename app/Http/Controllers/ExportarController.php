<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Exports\InvernaderoExportar;
use Maatwebsite\Excel\Facades\Excel;

class ExportarController extends Controller
{
    public function excel()
    {
        return Excel::download(new InvernaderoExportar, 'invernaderos.xlsx');
    }
}
