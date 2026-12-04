<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class DashboardSummarySheet implements FromArray, WithTitle
{
    protected $analyticsSummary;
    protected $questionnaireStats;
    protected $budgetStats;

    public function __construct(
        $analyticsSummary,
        $questionnaireStats,
        $budgetStats
    ) {
        $this->analyticsSummary = $analyticsSummary;
        $this->questionnaireStats = $questionnaireStats;
        $this->budgetStats = $budgetStats;
    }

    public function title(): string
    {
        return 'Dashboard Summary';
    }

    public function array(): array
    {
        $rows = [];

        // A block is null when its analytics section is switched off
        if ($this->analyticsSummary !== null) {
            $this->addBlock($rows, 'STORE SUMMARY', [
                ['Total Revenue', $this->analyticsSummary['total_revenue'] ?? 0],
                ['Total Bottles Sold', $this->analyticsSummary['total_bottles'] ?? 0],
                ['Total Orders', $this->analyticsSummary['total_orders'] ?? 0],
                ['Average Order Value', $this->analyticsSummary['avg_order_value'] ?? 0],
            ]);
        }

        if ($this->questionnaireStats !== null) {
            $this->addBlock($rows, 'QUESTIONNAIRE SUMMARY', [
                ['Completed Questionnaires', $this->questionnaireStats['completed'] ?? 0],
                ['Most Popular Questionnaire', $this->questionnaireStats['popular_template'] ?? '-'],
                ['Responses', $this->questionnaireStats['popular_template_count'] ?? 0],
            ]);
        }

        if ($this->budgetStats !== null) {
            $this->addBlock($rows, 'BUDGET INSIGHTS', [
                ['Average Budget', $this->budgetStats['average_budget'] ?? 0],
                ['Premium Customers (%)', $this->budgetStats['premium_percent'] ?? 0],
            ]);
        }

        return $rows;
    }

    private function addBlock(array &$rows, string $title, array $metrics): void
    {
        if (count($rows)) {
            $rows[] = [];
            $rows[] = [];
        }

        $rows[] = [$title];
        $rows[] = ['Metric', 'Value'];
        array_push($rows, ...$metrics);
    }
}
