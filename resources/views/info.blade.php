<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST" action="{{ route('user.store') }}">
        @csrf
        <label for="name">Name:</label>
        <input type="text" id="name" name="user_name" required>
        <br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="user_email" required>
        <br>
        <button type="submit">Submit</button>
</body>

</html>