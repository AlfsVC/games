<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\CreditReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to'   => 'required|date',
        ]);

        return Excel::download(
            new CreditReportExport($request->from, $request->to),
            'reporte_crediticio.xlsx'
        );
    }
}
