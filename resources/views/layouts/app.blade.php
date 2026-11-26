
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Usuários</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @livewireStyles

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f5fa;
            font-family: Arial, sans-serif;
        }

        .topo {
            background: #ffffff;
            padding: 22px 0;
            border-bottom: 1px solid #e8e8ef;
        }

        .topo h1 {
            color: #34305c;
            font-size: 25px;
            font-weight: 700;
            margin: 0;
        }

        .topo p {
            color: #85859a;
            margin: 5px 0 0;
            font-size: 14px;
        }

        .conteudo {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .titulo-secao {
            margin-bottom: 25px;
        }

        .titulo-secao h2 {
            color: #34305c;
            font-size: 22px;
            font-weight: 700;
        }

        .titulo-secao p {
            color: #85859a;
            font-size: 14px;
        }

        .formulario-card {
            background: white;
            border: 1px solid #e8e8ef;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(40, 35, 90, 0.05);
        }

        .form-label {
            color: #45445a;
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #dedee8;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #7566d9;
            box-shadow: 0 0 0 3px rgba(117, 102, 217, 0.12);
        }

        .btn-cadastrar {
            background: #6554c0;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-cadastrar:hover {
            background: #5142a5;
            color: white;
        }

        .banner-sucesso {
            background: #e6f7ed;
            border: 1px solid #b7e5c7;
            color: #176b39;
            padding: 17px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .banner-sucesso i {
            font-size: 23px;
        }

        @media(max-width: 576px) {
            .formulario-card {
                padding: 22px;
            }

            .conteudo {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body>

    <header class="topo">
        <div class="container">
            <h1>
                <i class="bi bi-people-fill me-2"></i>
                Sistema de Usuários
            </h1>
            <p>Gerenciamento e cadastro de usuários</p>
        </div>
    </header>

    {{ $slot }}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @livewireScripts

</body>
</html>
