<?php

namespace App\Exports;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;  // ✅ This must be present
use Illuminate\Support\Facades\DB;


class BookStatsExport implements FromView
{
    protected $month;
    protected $year;

    public function __construct($month = null, $year = null)
    {
        $this->month = $month;
        $this->year  = $year;
    }

    public function view(): View
    {
        $bookQuery = Book::query();
        if ($this->month && $this->year) {
            $bookQuery->whereMonth('created_at', $this->month)
                      ->whereYear('created_at', $this->year);
        } elseif ($this->year) {
            $bookQuery->whereYear('created_at', $this->year);
        }

        $booksPerCategory = Category::withCount(['books' => function($q) use ($bookQuery) {
            $q->where(function($q2) use ($bookQuery) {
                $q2->addNestedWhereQuery($bookQuery->getQuery());
            });
        }])->get();

        $booksPerAuthor = $bookQuery->select('author', DB::raw('count(*) as total'))
                                    ->groupBy('author')
                                    ->orderByDesc('total')
                                    ->get();

        return view('backend.chart.chart_excel', compact('booksPerCategory', 'booksPerAuthor'));
    }
}
