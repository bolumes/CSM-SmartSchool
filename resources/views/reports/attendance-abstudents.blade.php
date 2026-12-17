<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Alunos com Mais Faltas</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>
        body{
            background:#f4f6fb;
        }

        fieldset{
            background:#fff;
            padding:20px;
            border-radius:15px;
            box-shadow:0 4px 20px rgba(0,0,0,.08);
            max-width:1200px;
            margin:20px auto;
        }

        .table-container{
            margin-top:20px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        table th{
            background:#1c359d;
            color:white;
            padding:12px;
            text-align:left;
        }

        table td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        table tr:hover{
            background:#f5f7ff;
        }

        .btn-report{
            display:inline-block;
            margin-top:20px;
            padding:12px 20px;
            border-radius:10px;
            background:#1c359d;
            color:white;
            text-decoration:none;
            font-weight:600;
        }

        .btn-report:hover{
            background:#142778;
            color:white;
        }

        .text-center{
            text-align:center;
        }

        .badge{
            background:#dc3545;
            color:white;
            padding:5px 10px;
            border-radius:20px;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
    </div>
</div>

@include('partials.sidebarsettings')

<div class="main-content">

    <fieldset style="
        border-top:1px solid blue;
        border-bottom:1px solid blue;
        border-left:none;
        border-right:none;
    ">

        <legend style="text-align:center;">
            <h4 style="color:blue;">
                <i class="fas fa-user-times"></i>
                ALUNOS COM MAIS FALTAS
            </h4>
        </legend>

        <div style="
                background:#fff3cd;
                color:#856404;
                border:1px solid #ffeeba;
                padding:12px;
                border-radius:8px;
                margin:15px 0;
                text-align:center;
                font-weight:600;
            ">
            <i class="fas fa-info-circle"></i>
            Esta lista apresenta apenas os alunos com mais de 2 faltas registadas.
        </div>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th style="text-align:center;">#</th>
                        <th style="text-align:center;">Aluno</th>
                        <th style="text-align:center;">Total de Faltas</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($alunos as $index => $aluno)

                    <tr>
                        <td style="text-align:center;">{{ $index + 1 }}</td>

                        <td style="text-align:center;">
                            {{ $aluno->nome }}
                            {{ $aluno->apelido }}
                        </td>

                        <td style="text-align:center;">
                            <span class="badge">
                                {{ $aluno->total_faltas }}
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center">
                            Nenhum registo encontrado.
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>

        </div>

        <div class="text-center">

            <a href="{{ route('reports.attendance.assidIndex') }}"
               class="btn-report">
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>

        </div>

    </fieldset>

</div>

<script>
function toggleMenu()
{
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    if(sidebar){
        sidebar.classList.toggle('open');
    }

    if(overlay){
        overlay.classList.toggle('active');
    }
}
</script>

</body>
</html>