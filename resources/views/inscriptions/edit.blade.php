<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="{{ asset('css/style1.css') }}">

    <link rel="icon"
          href="{{ asset('img/books.png') }}">

</head>

<body>

<div class="navbar">

    <div class="menu-toggle"
         onclick="toggleMenu()">
        ☰
    </div>

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}"
             alt="Logo">
    </div>

</div>

@include('partials.sidebargestacad')

<div class="main-content">

    <fieldset style="
        border-top:1px solid blue;
        border-bottom:1px solid blue;
        border-left:none;
        border-right:none;
    ">

        <legend style="text-align:center;">

            <h4 style="
                text-align:center;
                color:blue;
            ">
                EDITAR INSCRIÇÃO
            </h4>

        </legend>

        <div class="container">

            <div class="form-image">

                <img
                    src="{{ asset('img/modif01.png') }}"
                    alt="Editar Inscrição"
                    style="
                        height:50px;
                        margin-left:40px;
                    "
                >

            </div>

            <div class="form-container">

                @if(session('success'))

                    <div style="
                        color:green;
                        background:#e8f5e9;
                        padding:10px;
                        margin-bottom:15px;
                        border-radius:5px;
                    ">
                        {{ session('success') }}
                    </div>

                @endif

                @if($errors->any())

                    <div style="
                        color:red;
                        background:#ffebee;
                        padding:10px;
                        margin-bottom:15px;
                        border-radius:5px;
                    ">
                        <ul>

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form
                    action="{{ route('inscriptions.update', $inscription->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    <div class="col-md-12">

                        <label class="form-label">
                            Matrícula
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $inscription->eleve->matricula }}"
                            readonly style="background-color: lightblue"
                        >

                    </div>

                    <div class="col-md-12">

                        <label class="form-label">
                            Aluno
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $inscription->eleve->nome }} {{ $inscription->eleve->apelido }}"
                            readonly style="background-color: lightblue"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Ano Letivo
                        </label>

                        <select
                            name="annee_scolaire_id"
                            class="form-control"
                            required
                        >

                            @foreach($anneesScolaires as $annee)

                                <option
                                    value="{{ $annee->id }}"
                                    {{
                                        old(
                                            'annee_scolaire_id',
                                            $inscription->annee_scolaire_id
                                        ) == $annee->id
                                        ? 'selected'
                                        : ''
                                    }}
                                >
                                    {{ $annee->nome }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-12">

                        <label class="form-label">
                            Data
                        </label>

                        <input
                        type="text"
                        class="form-control"
                        value="{{ $inscription->created_at ? $inscription->created_at->format('d/m/Y H:i') : '-' }}"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Classe
                        </label>

                        <select
                            name="classe_id"
                            class="form-control"
                            required
                        >

                            @foreach($classes as $classe)

                                <option
                                    value="{{ $classe->id }}"
                                    {{
                                        old(
                                            'classe_id',
                                            $inscription->classe_id
                                        ) == $classe->id
                                        ? 'selected'
                                        : ''
                                    }}
                                >

                                    {{ $classe->code }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                                        <div
                        style="
                            margin-top:20px;
                            display:flex;
                            gap:10px;
                        "
                    >

                        <button
                            type="submit"
                            class="mt-3"
                        >
                            Atualizar
                        </button>

                         <div
                            style="
                                display:inline-block;
                                padding:10px 20px;
                                background:#777;
                                color:white;
                                text-decoration:none;
                                border-radius:5px;
                            "
                        >
                            Cancelar
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </fieldset>

</div>

<script>

function toggleMenu()
{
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

function toggleSubmenu(element)
{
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