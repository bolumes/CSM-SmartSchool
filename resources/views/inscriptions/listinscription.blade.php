<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool</title>

    <link rel="stylesheet" href="../css/style1.css">
    <link rel="icon" href="../../img/books.png">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        tr{
            height:40px;
        }

        tr:hover{
            background:#afc393;
            cursor:pointer;
            color:blue;
        }

        th{
            background:#1c359d;
            color:white;
        }

    </style>

</head>

<body>

<div class="navbar">

    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <div class="logo">
        <img src="../../img/logo.png">
    </div>

</div>

@include('partials.sidebargestacad')

<div class="main-content">

    <fieldset style="border-top:1px solid blue;border-bottom:1px solid blue;border-left:none;border-right:none;">

        <legend style="text-align:center;">
            <h4 style="color:blue;">
                LISTE D'INSCRIPTIONS
            </h4>
        </legend>

        <div class="container">
            <div class="form-container">

                <form method="GET"
                      action="{{ route('inscriptions.index') }}"
                      style="margin-bottom:20px;padding:15px;background:#f5f7fb;border:1px solid #ddd;border-radius:8px;">

                    <table style="width:100%;">
                        <tr>

                            <td width="35%">
                                <select name="classe_id"
                                        class="form-control"
                                        style="width:100%;height:45px;">

                                    <option value="">
                                        -- Selecionar Classe --
                                    </option>

                                    @foreach($classes as $classe)
                                        <option value="{{ $classe->id }}"
                                            {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                            {{ $classe->code }}
                                        </option>
                                    @endforeach

                                </select>
                            </td>

                            <td width="35%">
                                <select name="annee_scolaire_id"
                                        class="form-control"
                                        style="width:100%;height:45px;">

                                    <option value="">
                                        -- Selecionar Ano Letivo --
                                    </option>

                                    @foreach($anneesScolaires as $annee)

                                        <option value="{{ $annee->id }}"
                                            {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>

                                            {{ $annee->nome }}

                                            @if($annee->ativo)
                                                (Ativo)
                                            @endif

                                        </option>

                                    @endforeach

                                </select>
                            </td>

                            <td width="15%">
                                <button type="submit"
                                        style="width:100%;height:45px;background:#1c359d;color:white;border:none;border-radius:5px;">

                                    <i class="fas fa-search"></i>
                                    Filtrar

                                </button>
                            </td>

                            <td width="15%">

                                <a href="{{ route('inscriptions.index') }}"
                                   style="display:flex;
                                          justify-content:center;
                                          align-items:center;
                                          height:45px;
                                          background:#6c757d;
                                          color:white;
                                          text-decoration:none;
                                          border-radius:5px;">

                                    <i class="fas fa-times"></i>
                                    &nbsp;Limpar

                                </a>

                            </td>

                        </tr>
                    </table>

                </form>

                @php
                    $userFunction = Auth::user()->function;

                    $isAdminOrDirection =
                        $userFunction === 'Admin' ||
                        $userFunction === 'Direction';
                @endphp

                @if(request()->filled('classe_id') && request()->filled('annee_scolaire_id'))

<table border="1"
       style="width:100%;border-collapse:collapse;">

    <thead>

        <tr>

            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date</th>
            <th colspan="3">Actions</th>

        </tr>

    </thead>

    <tbody>

        @forelse($inscriptions as $inscription)

        <tr>

            <td align="center">
                {{ $inscription->eleve->matricula ?? '-' }}
            </td>

            <td align="center">
                {{ $inscription->eleve->nome ?? '-' }}
            </td>

            <td align="center">
                {{ $inscription->eleve->apelido ?? '-' }}
            </td>

            <td align="center">
                {{ \Carbon\Carbon::parse($inscription->data_inscricao)->format('d/m/Y') }}
            </td>

           <td align="center">
                <a href="{{ route('inscriptions.show', $inscription->id) }}" title="Detalhes">
                    <img src="../../img/det.png" style="width: 30px;">
                </a>

            </td>

            @if($isAdminOrDirection)

                    <td align="center">
                        <a href="{{ route('inscriptions.edit', $inscription->id) }}" title="Editar">
                            <img src="../../img/modif02.png" style="width: 30px;">
                        </a>
                    </td>

                @else

                    <td align="center">
                        —
                    </td>

                @endif


                <!-- =================================
                        ELIMINAR
                ================================== -->

                @if($isAdminOrDirection)

                    <td align="center">


                        <form
                            id="delete-form-{{ $inscription->eleve->id }}"
                            action="{{ route('eleves.destroy', $inscription->eleve->id) }}"
                            method="POST"
                            style="display: none;"
                        >
                            @csrf
                            @method('DELETE')
                        </form>

                        <button
                            type="button"
                            onclick="confirmDelete({{ $inscription->eleve->id }})"
                            style="background:none;border:none;"
                        >


                        <button
                            type="button"
                            onclick="confirmDelete({{ $inscription->eleve->id }})"
                            style="
                                background:none;
                                border:none;
                            "
                        >

                            <img
                                src="../../img/del0.png"
                                style="width: 30px;"
                            >

                        </button>


                    </td>

                @else

                    <td align="center">
                        —
                    </td>

                @endif

        </tr>

        @empty

        <tr>
            <td colspan="9" align="center">
                Nenhuma inscrição encontrada
            </td>
        </tr>

        @endforelse

    </tbody>

</table>

<div style="margin-top:20px;">
    {{ $inscriptions->links() }}
</div>

@endif

            </div>
        </div>

    </fieldset>

</div>

<script>

function confirmDelete(id)
{
    Swal.fire({
        title: 'Tem certeza?',
        text: 'Essa ação não pode ser desfeita.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
    }).then((result)=>{

        if(result.isConfirmed){
            document.getElementById('delete-form-'+id).submit();
        }

    });
}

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

<script>

function toggleMenu() {

    const sidebar =
        document.getElementById("sidebar");

    const overlay =
        document.getElementById("overlay");


    if (!sidebar || !overlay) {

        console.error(
            "Sidebar ou overlay não encontrados no DOM"
        );

        return;

    }


    sidebar.classList.toggle("open");

    overlay.classList.toggle("active");

}


/* =========================================================
   FECHAR AO CLICAR NO OVERLAY
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const overlay =
            document.getElementById("overlay");

        const sidebar =
            document.getElementById("sidebar");


        if (overlay) {

            overlay.addEventListener(
                "click",
                function () {

                    sidebar.classList.remove(
                        "open"
                    );

                    overlay.classList.remove(
                        "active"
                    );

                }
            );

        }

    }
);


/* =========================================================
   SUBMENU
========================================================= */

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