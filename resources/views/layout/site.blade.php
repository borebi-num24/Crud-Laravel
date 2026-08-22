<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>

    <style>
        body{
            font-family: Arial;
            margin: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, td{
            border: 1px solid #000;
            padding: 10px;
        }

        .btn{
            padding: 8px 12px;
            text-decoration: none;
            color: white;
            background: blue;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    @yield('conteudo')
    <a href="{{ route('auth.google') }}"
class="btn btn-google">Entrar com o Google </
a>

</body>

</html>