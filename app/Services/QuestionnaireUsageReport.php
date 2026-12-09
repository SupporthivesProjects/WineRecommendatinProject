<?php

namespace App\Services;

use App\Models\QuestionnaireTemplate;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Questionnaire usage for one or more stores: the "last 7 days" chart and the
 * list of responses. Used by the store manager and the store parent dashboards.
 * A response belongs to the store of the (kiosk) user who submitted it.
 */
class QuestionnaireUsageReport
{
    /**
     * Chart data for the last 7 days: one line per questionnaire template.
     *
     * @return array{dates: array<int, string>, graphData: array<int, array{name: string, data: array<int, int>}>}
     */
    public static function lastSevenDays(array $storeIds): array
    {
        $dates = [];
        $dateRange = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dates[] = $date->format('d M');
            $dateRange[] = $date->format('Y-m-d');
        }

        $templates = QuestionnaireTemplate::orderBy('level')->get();

        $rawData = empty($storeIds) ? collect() : DB::table('question_responses')
            ->join('users', 'question_responses.user_id', '=', 'users.id')
            ->select(
                DB::raw('DATE(question_responses.created_at) as date'),
                'question_responses.template_id',
                DB::raw('COUNT(DISTINCT question_responses.submission_id) as count')
            )
            ->where('question_responses.created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->whereIn('users.store_id', $storeIds)
            ->groupBy(
                'question_responses.template_id',
                DB::raw('DATE(question_responses.created_at)')
            )
            ->get();

        $graphData = [];

        foreach ($templates as $template) {
            $series = [];

            foreach ($dateRange as $date) {
                $match = $rawData->first(function ($item) use ($template, $date) {
                    return $item->template_id == $template->id && $item->date == $date;
                });

                $series[] = $match ? (int) $match->count : 0;
            }

            $graphData[] = [
                'name' => $template->name,
                'data' => $series,
            ];
        }

        return ['dates' => $dates, 'graphData' => $graphData];
    }

    /** All submissions of these stores, newest first. */
    public static function submissions(array $storeIds): Collection
    {
        if (empty($storeIds)) {
            return collect();
        }

        return DB::table('question_responses')
            ->join('questionnaire_usage', 'question_responses.customerID', '=', 'questionnaire_usage.id')
            ->join('users', 'question_responses.user_id', '=', 'users.id')
            ->join('stores', 'users.store_id', '=', 'stores.id')
            ->whereIn('users.store_id', $storeIds)
            ->select(
                'question_responses.submission_id',
                'question_responses.customerID',
                DB::raw('MIN(question_responses.created_at) as created_at'),
                'questionnaire_usage.cust_name',
                'questionnaire_usage.cust_email',
                'questionnaire_usage.cust_phone',
                'stores.store_name',
                'stores.contact_number',
                'stores.address1'
            )
            ->groupBy(
                'question_responses.submission_id',
                'question_responses.customerID',
                'questionnaire_usage.cust_name',
                'questionnaire_usage.cust_email',
                'questionnaire_usage.cust_phone',
                'stores.store_name',
                'stores.contact_number',
                'stores.address1'
            )
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Everything the single-response page shows, or null when the submission
     * does not exist or does not belong to one of these stores.
     */
    public static function submission($submissionId, array $storeIds): ?array
    {
        $customer = DB::table('questionnaire_usage')
            ->where('submission_id', $submissionId)
            ->first();

        if (!$customer) {
            return null;
        }

        $responses = DB::table('question_responses')
            ->where('submission_id', $submissionId)
            ->get();

        $userId = optional($responses->first())->user_id;
        $storeId = DB::table('users')->where('id', $userId)->value('store_id');

        if (!$storeId || !in_array((int) $storeId, array_map('intval', $storeIds), true)) {
            return null;
        }

        $templateId = optional($responses->first())->template_id;

        return [
            'customer' => $customer,
            'responses' => $responses,
            'questions' => DB::table('questions')
                ->where('template_id', $templateId)
                ->orderBy('question_order')
                ->pluck('question'),
            'templateName' => DB::table('questionnaire_templates')
                ->where('id', $templateId)
                ->value('name'),
            'store' => DB::table('stores')->where('id', $storeId)->first(),
        ];
    }
}
