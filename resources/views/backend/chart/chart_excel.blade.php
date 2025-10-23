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
