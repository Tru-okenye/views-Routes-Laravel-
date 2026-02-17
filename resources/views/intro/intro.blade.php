<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Available guests</h2>
    <h3>{{$greetings}}</h3>
    <ul>
        <li>
            <a href="/intro/{{$guests[0]["id"]}}">
                {{$guests[0]["name"]}}
            </a>
            
            </li>
            <li>
                 <a href="/intro/{{$guests[1]["id"]}}">
                {{$guests[1]["name"]}}
            </a>
            </li>
    </ul>
</body>
</html>