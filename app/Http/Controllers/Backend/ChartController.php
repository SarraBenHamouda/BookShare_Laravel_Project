<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookStatsExport;
class ChartController extends Controller
{
    public function index(Request $request)
    {
        // Get filter inputs
        $month = $request->input('month');
        $year  = $request->input('year');

        // Base query for books
        $bookQuery = Book::query();

        if ($month && $year) {
            $bookQuery->whereMonth('created_at', $month)
                      ->whereYear('created_at', $year);
        } elseif ($year) {
            $bookQuery->whereYear('created_at', $year);
        }

        // Books per Category
        $booksPerCategory = Category::withCount(['books' => function($q) use ($bookQuery) {
            $q->where(function($q2) use ($bookQuery) {
                $q2->addNestedWhereQuery($bookQuery->getQuery());
            });
        }])->get();

        // Books per Author
        $booksPerAuthor = $bookQuery->select('author', DB::raw('count(*) as total'))
                                    ->groupBy('author')
                                    ->orderByDesc('total')
                                    ->get();

        return view('backend.chart.chart', compact(
            'booksPerCategory',
            'booksPerAuthor',
            'month',
            'year'
        ));
    }

    public function exportPDF(Request $request)
{
    $month = $request->input('month');
    $year  = $request->input('year');

    $bookQuery = Book::query();
    if ($month && $year) {
        $bookQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
    } elseif ($year) {
        $bookQuery->whereYear('created_at', $year);
    }

    $booksPerCategory = Category::withCount(['books' => function($q) use ($bookQuery) {
        $q->where(function($q2) use ($bookQuery) { $q2->addNestedWhereQuery($bookQuery->getQuery()); });
    }])->get();

    $booksPerAuthor = $bookQuery->select('author', DB::raw('count(*) as total'))
                                ->groupBy('author')
                                ->orderByDesc('total')
                                ->get();

    $pdf = Pdf::loadView('backend.chart.chart_pdf', compact('booksPerCategory','booksPerAuthor','month','year'));

    return $pdf->download('bookshare_statistics.pdf');
}

public function exportExcel(Request $request)
{
    $month = $request->input('month');
    $year  = $request->input('year');

    return Excel::download(new BookStatsExport($month, $year), 'bookshare_statistics.xlsx');
}
}
