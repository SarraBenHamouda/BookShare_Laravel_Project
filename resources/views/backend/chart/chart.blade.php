@extends('backend.layouts.app')

@section('title', 'Statistics & Charts')

@section('content')
<div class="container-fluid py-4">

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('backend.chart.index') }}" class="row mb-3 justify-content-center g-2">
        <div class="col-auto">
            <select name="month" class="form-select">
                <option value="">Month</option>
                @for($m=1; $m<=12; $m++)
                    <option value="{{ $m }}" {{ (isset($month) && $month == $m) ? 'selected' : '' }}>
                        {{ \DateTime::createFromFormat('!m', $m)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-auto">
            <select name="year" class="form-select">
                <option value="">Year</option>
                @foreach(range(date('Y'), 2020) as $y)
                    <option value="{{ $y }}" {{ (isset($year) && $year == $y) ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    {{-- Export Buttons --}}
    <div class="mb-4 text-center">
        <a href="{{ route('backend.chart.exportPDF', request()->query()) }}" class="btn btn-danger me-2">
            <i class="fa-solid fa-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('backend.chart.exportExcel', request()->query()) }}" class="btn btn-success">
            <i class="fa-solid fa-file-excel"></i> Export Excel
        </a>
    </div>

    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-center">
                <i class="fa-solid fa-chart-pie text-primary"></i>
                &nbsp; BookShare Statistics
            </h2>
            <p class="text-center text-muted">
                Insights by <strong>Category</strong> and <strong>Author</strong>
            </p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Books per Category -->
        <div class="col-lg-6 col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-semibold">
                    <i class="fa-solid fa-diagram-project"></i>
                    &nbsp; Books per Category
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Books per Author -->
        <div class="col-lg-6 col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white fw-semibold">
                    <i class="fa-solid fa-user-pen"></i>
                    &nbsp; Books per Author
                </div>
                <div class="card-body">
                    <canvas id="authorChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const categoryLabels = @json($booksPerCategory->pluck('name'));
    const categoryData   = @json($booksPerCategory->pluck('books_count'));
    const authorLabels   = @json($booksPerAuthor->pluck('author'));
    const authorData     = @json($booksPerAuthor->pluck('total'));

    const createGradient = (ctx, colorStart, colorEnd) => {
        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, colorStart);
        gradient.addColorStop(1, colorEnd);
        return gradient;
    };

    // Books per Category (Pink)
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'bar',
        data: {
            labels: categoryLabels,
            datasets: [{
                label: 'Books Count',
                data: categoryData,
                backgroundColor: createGradient(catCtx, 'rgba(255,105,180,0.7)', 'rgba(255,182,193,0.3)'),
                borderColor: 'rgba(255,105,180,1)',
                borderWidth: 2
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    ticks: {
                        maxRotation: 35,
                        minRotation: 30,
                        autoSkip: false,
                        font: { size: 12 },
                        padding: 10
                    },
                    title: {
                        display: true,
                        text: 'Categories',
                        color: '#333',
                        font: { size: 14, weight: 'bold' },
                        padding: { top: 10 }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    title: {
                        display: true,
                        text: 'Number of Books',
                        color: '#333',
                        font: { size: 14, weight: 'bold' },
                        padding: { bottom: 10 }
                    }
                }
            }
        }
    });

    // Books per Author (Purple)
    const authCtx = document.getElementById('authorChart').getContext('2d');
    new Chart(authCtx, {
        type: 'bar',
        data: {
            labels: authorLabels,
            datasets: [{
                label: 'Books Count',
                data: authorData,
                backgroundColor: createGradient(authCtx, 'rgba(128,0,128,0.7)', 'rgba(186,85,211,0.3)'),
                borderColor: 'rgba(128,0,128,1)',
                borderWidth: 2
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    ticks: {
                        maxRotation: 35,
                        minRotation: 30,
                        autoSkip: false,
                        font: { size: 12 },
                        padding: 10
                    },
                    title: {
                        display: true,
                        text: 'Authors',
                        color: '#333',
                        font: { size: 14, weight: 'bold' },
                        padding: { top: 10 }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    title: {
                        display: true,
                        text: 'Number of Books',
                        color: '#333',
                        font: { size: 14, weight: 'bold' },
                        padding: { bottom: 10 }
                    }
                }
            }
        }
    });
</script>
@endsection
