<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    @if (isset($nom) && isset($agep))
    <h1>Hello {{$nom}} you are {{$agep}} years old</h1>
    @endif
</body>

</html>