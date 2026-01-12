<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Contracts\Queue\ShouldQueue;


class CreditReportExport implements FromQuery, WithHeadings, WithChunkReading, ShouldQueue
{
    protected string $from;
    protected string $to;

    public function __construct(string $from, string $to)
    {
        $this->from = $from;
        $this->to   = $to;
    }

    public function query()
    {
        // PRÉSTAMOS
        $loans = DB::table('subscription_reports')
            ->join('subscriptions', 'subscriptions.id', '=', 'subscription_reports.subscription_id')
            ->join('report_loans', 'report_loans.subscription_report_id', '=', 'subscription_reports.id')
            ->whereBetween('subscription_reports.created_at', [$this->from, $this->to])
            ->orderBy('subscription_reports.id')
            ->select([
                'subscription_reports.id as id',
                'subscriptions.full_name',
                'subscriptions.document',
                'subscriptions.email',
                'subscriptions.phone',
                'report_loans.bank as company',
                DB::raw("'PRÉSTAMO' as debt_type"),
                'report_loans.status as situation',
                'report_loans.expiration_days as delay',
                'report_loans.bank as entity',
                'report_loans.amount as total_amount',
                DB::raw('NULL as credit_line_total'),
                DB::raw('NULL as credit_line_used'),
                'subscription_reports.created_at as report_created_at',
                DB::raw("'ACTIVO' as state")
            ]);

        // OTRAS DEUDAS
        $otherDebts = DB::table('subscription_reports')
            ->join('subscriptions', 'subscriptions.id', '=', 'subscription_reports.subscription_id')
            ->join('report_other_debts', 'report_other_debts.subscription_report_id', '=', 'subscription_reports.id')
            ->whereBetween('subscription_reports.created_at', [$this->from, $this->to])
            ->orderBy('subscription_reports.id')
            ->select([
                'subscription_reports.id',
                'subscriptions.full_name',
                'subscriptions.document',
                'subscriptions.email',
                'subscriptions.phone',
                'report_other_debts.entity as company',
                DB::raw("'OTRA DEUDA'"),
                DB::raw("'N/A'"),
                'report_other_debts.expiration_days',
                'report_other_debts.entity',
                'report_other_debts.amount',
                DB::raw('NULL'),
                DB::raw('NULL'),
                'subscription_reports.created_at',
                DB::raw("'ACTIVO'")
            ]);

        // TARJETAS DE CRÉDITO
        $creditCards = DB::table('subscription_reports')
            ->join('subscriptions', 'subscriptions.id', '=', 'subscription_reports.subscription_id')
            ->join('report_credit_cards', 'report_credit_cards.subscription_report_id', '=', 'subscription_reports.id')
            ->whereBetween('subscription_reports.created_at', [$this->from, $this->to])
            ->orderBy('subscription_reports.id')
            ->select([
                'subscription_reports.id',
                'subscriptions.full_name',
                'subscriptions.document',
                'subscriptions.email',
                'subscriptions.phone',
                'report_credit_cards.bank',
                DB::raw("'TARJETA DE CRÉDITO'"),
                DB::raw("'N/A'"),
                DB::raw('0'),
                'report_credit_cards.bank',
                DB::raw('0'),
                'report_credit_cards.line',
                'report_credit_cards.used',
                'subscription_reports.created_at',
                DB::raw("'ACTIVO'")
            ]);

        return $loans
            ->unionAll($otherDebts)
            ->unionAll($creditCards);
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre Completo',
            'DNI',
            'Email',
            'Teléfono',
            'Compañía',
            'Tipo de deuda',
            'Situación',
            'Atraso',
            'Entidad',
            'Monto total',
            'Línea total',
            'Línea usada',
            'Reporte subido el',
            'Estado'
        ];
    }
}
