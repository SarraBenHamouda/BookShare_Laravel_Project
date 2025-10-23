<!DOCTYPE html>
<html>
<head>
    <title>Book Stats PDF</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>BookShare Statistics</h2>

    <h3>Books per Category</h3>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Books Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booksPerCategory as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->books_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Books per Author</h3>
    <table>
        <thead>
            <tr>
                <th>Author</th>
                <th>Books Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booksPerAuthor as $author)
                <tr>
                    <td>{{ $author->author }}</td>
                    <td>{{ $author->total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
