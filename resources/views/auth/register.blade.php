<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('registersave') }}" method="POST">
        @csrf
        <input type="text" id="username" name="username"/>
        <input type="text" id="firstname" name="firstname"/>
        <input type="text" id="lastname" name="lastname"/>
        <input type="email" id="email" name="email"/>
        <input type="password" id="password" name="password"/>
        <input type="text" id="type" name="type"/>
        
        <button type="submit">บันทึก</button>

    </form>
</body>
</html>