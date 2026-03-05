<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LetterLog;

class ReportController extends Controller
{
    public function monthlyReport()
    {
        $total = LetterLog::count();

        $hindi = LetterLog::where('language', 'Hindi')->count();

        $bilingual = LetterLog::where('language', 'Bilingual')->count();

        $regional = LetterLog::where('language', 'Regional')->count();

        return response()->json([
            'total_letters' => $total,
            'hindi_letters' => $hindi,
            'bilingual_letters' => $bilingual,
            'regional_letters' => $regional
        ]);
    }
    public function monthlyBreakdown()
{
    $reports = LetterLog::selectRaw(
        "DATE_FORMAT(letter_date,'%Y-%m') as month,
        count(*) as total,
        sum(language='Hindi') as hindi,
        sum(language='Bilingual') as bilingual,
        sum(language='Regional') as regional"
    )
    ->groupBy('month')
    ->orderBy('month','desc')
    ->get();

    return response()->json($reports);
}
}