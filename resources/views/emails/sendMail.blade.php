<!DOCTYPE html>
<html>
<head>
    <title>Nouvel événement</title>
</head>
<body>
    <h1>{{ $evenement->titre }}</h1>
    <img src="{{ asset('/articlesImages/' . $evenement->image) }}" class="rounded-circle img-rounded" width="40" height="40" alt="">
    <h4>{{ $evenement->date }}</h2>
    <h3>{{ $evenement->description }}</h3>
</body>
</html>
