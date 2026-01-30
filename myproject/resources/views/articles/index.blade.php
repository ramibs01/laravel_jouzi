<!DOCTYPE html>
<html>
<head>
    <title>Liste des articles</title>
</head>
<body>

<h1>Liste des articles</h1>

<ul>
    @foreach ($articles as $article)
        <li>
            <a href="{{ route('articles.show', $article['id']) }}">
                {{ $article['title'] }}
            </a>
        </li>
    @endforeach
</ul>

</body>
</html>
