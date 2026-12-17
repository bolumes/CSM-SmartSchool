<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Rapport d'Assiduité</title>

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

        legend{
            padding:0 15px;
        }

        .form-container{
            background:#fff;
            border-radius:15px;
            padding:25px;
            max-width:900px;
            margin:0 auto;
        }

        .form-row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-bottom:20px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            font-weight:600;
            color:#1c359d;
            margin-bottom:8px;
            font-size:14px;
        }

        .form-control{
            width:100%;
            padding:12px 15px;
            border:1px solid #d7dce5;
            border-radius:10px;
            background:#fafbff;
            font-size:14px;
        }

        .form-control:focus{
            outline:none;
            border-color:#1c359d;
            background:#fff;
            box-shadow:0 0 10px rgba(28,53,157,.15);
        }

        .form-actions{
            display:flex;
            justify-content:center;
            gap:15px;
            margin-top:20px;
        }

        .btn-save{
            background:#1c359d;
            color:white;
            border:none;
            padding:12px 30px;
            border-radius:10px;
            cursor:pointer;
            font-weight:600;
        }

        .btn-cancel{
            background:#dc3545;
            color:white;
            border:none;
            padding:12px 30px;
            border-radius:10px;
            cursor:pointer;
            font-weight:600;
        }

        .dashboard-cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:25px;
            margin-top:35px;
        }

        .card-report{
            background:white;
            border-radius:15px;
            padding:30px 20px;
            text-align:center;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
            border-top:5px solid #1c359d;
            transition:.3s;
        }

        .card-report:hover{
            transform:translateY(-5px);
        }

        .card-report i{
            font-size:45px;
            color:#1c359d;
            margin-bottom:15px;
        }

        .card-report h3{
            color:#1c359d;
            margin-bottom:10px;
        }

        .card-report p{
            color:#666;
            min-height:60px;
        }

        .btn-report{
            display:inline-block;
            margin-top:15px;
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

        @media(max-width:768px){

            .form-row{
                grid-template-columns:1fr;
            }

            .dashboard-cards{
                grid-template-columns:1fr;
            }

            .form-actions{
                flex-direction:column;
            }

            .btn-save,
            .btn-cancel{
                width:100%;
            }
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
                <i class="fas fa-user-check"></i>
                RELATÓRIO DE ASSIDUIDADE
            </h4>

        </legend>

        <div class="form-container">

            <form action="{{ route('reports.attendance.assidIndex') }}" method="GET">

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            <i class="fas fa-layer-group"></i>
                            Nível
                        </label>

                        <select
                            name="niveau"
                            id="niveau"
                            class="form-control">

                            <option value="">
                                Selecionar nível...
                            </option>

                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau }}">
                                    {{ $niveau }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>
                            <i class="fas fa-school"></i>
                            Turma
                        </label>

                        <select
                            name="classe_id"
                            id="classe_id"
                            class="form-control"
                            disabled>

                            <option value="">
                                Escolha primeiro o nível
                            </option>

                        </select>

                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            <i class="fas fa-calendar-alt"></i>
                            Mês
                        </label>

                        <select
                            name="month"
                            class="form-control">

                            <option value="">Todos os meses</option>

                            <option value="1">Janeiro</option>
                            <option value="2">Fevereiro</option>
                            <option value="3">Março</option>
                            <option value="4">Abril</option>
                            <option value="5">Maio</option>
                            <option value="6">Junho</option>
                            <option value="7">Julho</option>
                            <option value="8">Agosto</option>
                            <option value="9">Setembro</option>
                            <option value="10">Outubro</option>
                            <option value="11">Novembro</option>
                            <option value="12">Dezembro</option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>
                            <i class="fas fa-graduation-cap"></i>
                            Ano Lectivo
                        </label>

                        <select
                            name="annee_id"
                            class="form-control">

                            <option value="">
                                Selecionar Ano
                            </option>

                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}">
                                    {{ $annee->nome }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            <i class="fas fa-chart-line"></i>
                            Tipo de Relatório
                        </label>

                        <select
                            name="report_type"
                            class="form-control">

                            <option value="">
                                Selecionar relatório
                            </option>

                            <option value="attendance_summary">
                                Resumo de Assiduidade
                            </option>

                            <option value="most_absent_students">
                                Alunos com Mais Faltas
                            </option>

                            <option value="attendance_by_class">
                                Assiduidade por Turma
                            </option>

                            <option value="monthly_attendance">
                                Assiduidade Mensal
                            </option>

                            <option value="justified_absences">
                                Faltas Justificadas
                            </option>

                            <option value="unjustified_absences">
                                Faltas Injustificadas
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>
                            <i class="fas fa-file-export"></i>
                            Exportação
                        </label>

                        <select
                            name="export"
                            class="form-control">

                            <option value="">
                                Nenhuma
                            </option>

                            <option value="pdf">
                                PDF
                            </option>

                            <option value="excel">
                                Excel
                            </option>

                        </select>

                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="btn-save">
                        <i class="fas fa-search"></i>
                        Gerar Relatório
                    </button>

                    <button type="reset" class="btn-cancel">
                        <i class="fas fa-eraser"></i>
                        Limpar
                    </button>

                </div>

            </form>

        </div>

    </fieldset>

    <div class="dashboard-cards">

        <div class="card-report">

            <i class="fas fa-user-check"></i>

            <h3>Resumo Global</h3>

            <p>
                Estatísticas gerais de presença e ausência.
            </p>

            <a href="{{ route('reports.attendance.summary') }}"
               class="btn-report">
                Visualizar
            </a>

        </div>

        <div class="card-report">

            <i class="fas fa-user-times"></i>

            <h3>Mais Faltas</h3>

            <p>
                Ranking dos alunos com mais faltas.
            </p>

            <a href="{{ route('reports.attendance.absent.students') }}"
               class="btn-report">
                Visualizar
            </a>

        </div>

        <div class="card-report">

            <i class="fas fa-school"></i>

            <h3>Por Turma</h3>

            <p>
                Comparação da assiduidade entre turmas.
            </p>

            <a href="{{ route('reports.attendance.class') }}"
               class="btn-report">
                Visualizar
            </a>

        </div>

        <div class="card-report">

            <i class="fas fa-calendar-alt"></i>

            <h3>Mensal</h3>

            <p>
                Evolução da assiduidade por mês.
            </p>

            <a href="{{ route('reports.attendance.monthly') }}"
               class="btn-report">
                Visualizar
            </a>

        </div>

        <div class="card-report">

            <i class="fas fa-file-pdf"></i>

            <h3>Exportar PDF</h3>

            <p>
                Gerar relatório completo em PDF.
            </p>

            <a href="{{ route('reports.attendance.pdf') }}"
               class="btn-report">
                Gerar
            </a>

        </div>

    </div>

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

document.addEventListener('DOMContentLoaded', function(){

    const niveauSelect = document.getElementById('niveau');
    const classeSelect = document.getElementById('classe_id');

    if(niveauSelect){

        niveauSelect.addEventListener('change', async function(){

            const niveau = this.value;

            classeSelect.innerHTML =
                '<option>A carregar...</option>';

            classeSelect.disabled = true;

            if(!niveau){

                classeSelect.innerHTML =
                    '<option>Escolha primeiro o nível</option>';

                return;
            }

            try{

                const response =
                    await fetch('/reports/classes-by-niveau/' + niveau);

                const data =
                    await response.json();

                classeSelect.innerHTML =
                    '<option value="">Todas as Turmas</option>';

                data.forEach(function(classe){

                    classeSelect.innerHTML += `
                        <option value="${classe.id}">
                            ${classe.nom ?? classe.code}
                        </option>
                    `;

                });

                classeSelect.disabled = false;

            }catch(error){

                console.error(error);

            }

        });

    }

});

</script>

</body>
</html>