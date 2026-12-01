<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Details de la categorie</title>
</head>
<body>
    <main class="container py-4">
        <h1>{{ $category->name }}</h1>
        <p>{{ $category->description ?: 'Aucune description.' }}</p>
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">Modifier</a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Retour</a>
    </main>
</body>
</html>
