<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Novo Ano Letivo - CSM SmartSchool</title>

    <link rel="icon" href="{{ asset('img/books.png') }}">

    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
          rel="stylesheet">

    <style>

        .school-wrapper{
            width:100%;
            padding:25px;
            box-sizing:border-box;
        }

        .school-card{
            max-width:1100px;
            margin:auto;
            background:#fff;
            border-radius:15px;
            padding:25px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }

        .page-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:15px;
            margin-bottom:25px;
        }

        .header-left{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .header-icon{
            width:60px;
            height:60px;
            border-radius:15px;
            background:#1c359d;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
        }

        .page-title{
            margin:0;
            color:#1c359d;
            font-size:28px;
            font-weight:700;
        }

        .page-subtitle{
            margin-top:5px;
            color:#64748b;
            font-size:14px;
        }

        .btn{
            border:none;
            border-radius:8px;
            padding:10px 18px;
            text-decoration:none;
            color:white;
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-weight:600;
            cursor:pointer;
            transition:.2s;
        }

        .btn:hover{
            opacity:.9;
            color:white;
        }

        .btn-success{
            background:#16a34a;
        }

        .btn-secondary{
            background:#64748b;
        }

        .alert{
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .alert-danger{
            background:#fef2f2;
            border:1px solid #fecaca;
            color:#b91c1c;
        }

        .form-section{
            border:1px solid #e5e7eb;
            border-radius:12px;
            overflow:hidden;
            margin-bottom:20px;
        }

        .form-section-header{
            background:#f8fafc;
            padding:15px 20px;
            border-bottom:1px solid #e5e7eb;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .form-section-body{
            padding:20px;
        }

        .form-section-title{
            margin:0;
            font-size:15px;
            font-weight:700;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1.5fr 1fr 1fr;
            gap:20px;
        }

        .form-group label{
            display:block;
            margin-bottom:6px;
            font-size:13px;
            font-weight:700;
        }

        .form-control{
            width:100%;
            height:45px;
            padding:0 12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            outline:none;
        }

        .form-control:focus{
            border-color:#1c359d;
            box-shadow:0 0 0 3px rgba(28,53,157,.10);
        }

        .required{
            color:red;
        }

        .field-error{
            display:block;
            margin-top:5px;
            color:#dc2626;
            font-size:12px;
        }

        .status-card{
            padding:18px;
            background:#f8fafc;
            border:1px solid #e5e7eb;
            border-radius:10px;
        }

        .info-box{
            margin-top:20px;
            background:#eff6ff;
            border-left:5px solid #2563eb;
            padding:15px;
            border-radius:8px;
            color:#1e3a8a;
        }

        .summary-box{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:15px;
            margin-top:20px;
        }

        .summary-item{
            background:#f8fafc;
            border:1px solid #e5e7eb;
            border-radius:10px;
            padding:20px;
            text-align:center;
        }

        .summary-item i{
            font-size:22px;
            color:#1c359d;
            margin-bottom:10px;
        }

        .summary-item strong{
            display:block;
            margin-bottom:8px;
        }

        .actions{
            margin-top:25px;
            display:flex;
            justify-content:flex-end;
            gap:10px;
        }

        @media(max-width:768px){

            .form-grid{
                grid-template-columns:1fr;
            }

            .summary-box{
                grid-template-columns:1fr;
            }

            .actions{
                flex-direction:column-reverse;
            }

            .btn{
                width:100%;
                justify-content:center;
            }
        }

    </style>

</head>

<body>

    {{-- NAVBAR --}}
    <div class="navbar">

        <div class="menu-toggle" onclick="toggleMenu()">
            ☰
        </div>

        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
        </div>

    </div>

    @include('partials.sidebargestacad')

    <div class="main-content">

    <div class="school-wrapper">

        <div class="school-card">

            {{-- HEADER --}}

            <div class="page-header">

                <div class="header-left">

                    <div class="header-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>

                    <div>

                        <h2 class="page-title">
                            Novo Ano Letivo
                        </h2>

                        <p class="page-subtitle">
                            Registe um novo ano letivo no sistema.
                        </p>

                    </div>

                </div>

                <a href="{{ route('annees-scolaires.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>
                    Voltar

                </a>

            </div>

            {{-- ERROS --}}

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Corrija os seguintes erros:
                    </strong>

                    <ul style="margin-top:10px;">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('annees-scolaires.store') }}"
                  method="POST">

                @csrf

                {{-- DADOS PRINCIPAIS --}}

                <div class="form-section">

                    <div class="form-section-header">

                        <i class="fas fa-school"></i>

                        <h3 class="form-section-title">
                            Dados do Ano Letivo
                        </h3>

                    </div>

                    <div class="form-section-body">

                        <div class="form-grid">

                            <div class="form-group">

                                <label for="nome">

                                    Ano Letivo
                                    <span class="required">*</span>

                                </label>

                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    class="form-control"
                                    value="{{ old('nome') }}"
                                    placeholder="Ex.: 2026/2027"
                                    required>

                            </div>

                            <div class="form-group">

                                <label for="data_inicio">

                                    Data de Início
                                    <span class="required">*</span>

                                </label>

                                <input
                                    type="date"
                                    id="data_inicio"
                                    name="data_inicio"
                                    class="form-control"
                                    value="{{ old('data_inicio') }}"
                                    required>

                            </div>

                            <div class="form-group">

                                <label for="data_fim">

                                    Data de Fim
                                    <span class="required">*</span>

                                </label>

                                <input
                                    type="date"
                                    id="data_fim"
                                    name="data_fim"
                                    class="form-control"
                                    value="{{ old('data_fim') }}"
                                    required>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ESTADO --}}

                <div class="form-section">

                    <div class="form-section-header">

                        <i class="fas fa-toggle-on"></i>

                        <h3 class="form-section-title">
                            Estado
                        </h3>

                    </div>

                    <div class="form-section-body">

                        <div class="status-card">

                            <label class="active-label">

                                <input
                                    type="checkbox"
                                    name="ativo"
                                    value="1"
                                    {{ old('ativo') ? 'checked' : '' }}>

                                <span>
                                    Definir como Ano Letivo Ativo
                                </span>

                            </label>

                            <small class="info-text">

                                Apenas um ano letivo pode estar ativo de cada vez.

                            </small>

                        </div>

                    </div>

                </div>

                {{-- BOTÕES --}}

                <div class="actions">

                    <a href="{{ route('annees-scolaires.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-times"></i>
                        Cancelar

                    </a>

                    <button type="submit"
                            class="btn btn-success">

                        <i class="fas fa-save"></i>
                        Guardar Ano Letivo

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

    <script>

        function toggleMenu() {

            const sidebar =
                document.getElementById("sidebar");

            const overlay =
                document.getElementById("overlay");

            if (sidebar) {
                sidebar.classList.toggle("open");
            }

            if (overlay) {
                overlay.classList.toggle("active");
            }
        }

        function toggleSubmenu(element) {

            element.classList.toggle("open");

            const submenu =
                element.nextElementSibling;

            if (submenu) {

                submenu.style.display =
                    submenu.style.display === "flex"
                        ? "none"
                        : "flex";
            }
        }

    </script>

</body>

</html>