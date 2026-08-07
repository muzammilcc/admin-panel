<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Sushi\Sushi;

class Contract extends Model
{
    use HasFactory, Sushi;

    public function getRows()
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiYzcxN2E5NDkwMTFkZjRkOWY0NTBkZTFjMDI3MjRjZmVkY2Q1NTFhYzZiNTdjY2Y4NjFhZWYzNjFjZjZjNzAzY2YwMjQyYjEyMDQxMDcxODMiLCJpYXQiOjE3MDY4Njg4ODcuNjgwNTksIm5iZiI6MTcwNjg2ODg4Ny42ODA1OTIsImV4cCI6MTczODQ5MTI4Ny42NzE2NDQsInN1YiI6IjIiLCJzY29wZXMiOltdfQ.AZWg5KDlc3CEWcYmSHpmqPFIte2icv3e9DI6ynbA4-wG2LoKfP-FY9wXWfpEs8b_Ku7R_rwOf3sbL_yZhoOFZDjLWwnVzlko764Xx7yz_QMscEJy6D00wJ6hbeVtsImO_UeRlMiJOBhr-EHZb5BnbDz7GnZKeKxw0mw-77xcRwT9y2VokRn_6g9-GjOlulixucwrnOiN1RyTXfHAVO80KcXEYnpHIHPOaxvwBqcO0lfx4YEB1UkIVDtauZmQek-62R57gKRWSh26Y5VEmHqp2H1BqyxJp1qCyWuMSc2qMIXmduPPEdhH1l1fHbBCUe7I6rTnVLGuQ0JCyJ3B4dXBkJc',
                'Content-Type' => 'application/json',
            ])->post('https://developer.sangamcrm.com/api/v1/getentry-list-new', [
                    "rest_data" => [
                        "module_name" => "Contract",
                        "max_result" => 25,
                        "sort" => "updated_at",
                        "order_by" => "DESC",
                        "query" => "(current_amc = '1') AND (account_id = '626ff968-90f4-4b3f-8c5b-d6cae396d93a')",
                        "favorite" => false,
                        "save_search" => false,
                        "save_search_id" => null,
                        "assigned_user_id" => null,
                        "advance_search" => false,
                        "advance_search_json" => null,
                        "multi_initial_filter" => null,
                        "name_value_list" => [
                            "select_fields" => [
                                "start_date",
                                "end_date",
                                "account_id"
                            ]
                        ]
                    ],
                    "page"=> "0"
            ]);

            if ($response->successful()) {
                $response = $response->json();

                if (isset($response['error_message'])) {
                    return [];
                }
                return $response['data'];

            }
        } catch (\Throwable $th) {
            return [];
        }
    }
}
