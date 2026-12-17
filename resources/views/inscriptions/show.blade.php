<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Détails de l'inscription
    </title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet"
        href="{{ asset('css/style1.css') }}">

    <link rel="icon"
        href="{{ asset('img/books.png') }}">

    <style>

        .card-detail{
            width:100%;
            max-width:900px;
            margin:auto;
        }

        .header-detail{
            display:flex;
            align-items:center;
            gap:20px;
            padding:20px;
            margin-bottom:20px;
            background:linear-gradient(
                135deg,
                #1c359d,
                #34495e
            );
            color:white;
            border-radius:10px;
        }

        .header-icon{
            width:70px;
            height:70px;
            border-radius:50%;
            background:white;
            color:#1c359d;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
        }

        .details-table{
            width:100%;
            border-collapse:collapse;
        }

        .details-table th{
            width:35%;
            background:#1c359d;
            color:white;
            padding:12px;
            border:1px solid #ddd;
            text-align:left;
        }

        .details-table td{
            padding:12px;
            border:1px solid #ddd;
            background:#f8f9fa;
        }

        .section-title{
            margin-top:25px;
            margin-bottom:10px;
            padding:10px;
            background:#1c359d;
            color:white;
            border-radius:5px;
        }

        .actions{
            margin-top:20px;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .btn-custom{
            padding:10px 18px;
            color:white;
            text-decoration:none;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        .btn-print{
            background: #1c359d;
        }

        .btn-warning{
            background:#f39c12;
        }

        .btn-danger{
            background:#c0392b;
        }

        .btn-secondary{
            background:#7f8c8d;
        }

    </style>

</head>

<body>

<div class="navbar">

    <div class="menu-toggle"
        onclick="toggleMenu()">
        ☰
    </div>

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}">
    </div>

</div>

@include('partials.sidebargestacad')

<div class="main-content">

<fieldset style="border-top:1px solid blue;border-bottom:1px solid blue;border-left:none;border-right:none;">

<legend align="center"><h4  style=" text-align:center; color:blue; "> Détails de l'inscription  </h4></legend>

<div class="container">

   @if(session('success'))

    <div
        id="success-message"
        style="
            background:#d4edda;
            color:#155724;
            border:1px solid #c3e6cb;
            padding:15px;
            border-radius:8px;
            margin-bottom:20px;
            font-weight:bold;
            transition:opacity .5s ease;
        "
    >

        <i class="fas fa-check-circle"></i>

        {{ session('success') }}

    </div>

@endif
<div class="form-image">

    <img
        src="{{ asset('img/det.png') }}"
        style="
            height:70px;
            margin-left:40px;
        ">

</div>

<div class="form-container">

<div class="card-detail">

<div class="header-detail">

    <div class="header-icon">
        <i class="fas fa-user-graduate"></i>
    </div>

    <div>

        <h2>
            {{ $inscription->eleve->nome }}
            {{ $inscription->eleve->apelido }}
        </h2>

        <p>
            Matricule:
            <strong>
                {{ $inscription->eleve->matricula }}
            </strong>
        </p>

    </div>

</div>

<h3 class="section-title">
    Informations de l'inscription
</h3>

<table class="details-table">

    <tbody>
         <tr>
            <th>Date création</th>
            <td>

                @if($inscription->created_at)

                    {{ $inscription->created_at->format('d/m/Y H:i') }}

                @else

                    -

                @endif

            </td>
        </tr>
        <tr>
            <th>Élève</th>
            <td>
                {{ $inscription->eleve->nome }}
                {{ $inscription->eleve->apelido }}
            </td>
        </tr>

        <tr>
            <th>Matricule</th>
            <td>
                {{ $inscription->eleve->matricula }}
            </td>
        </tr>

        <tr>
            <th>Classe</th>
            <td>
                {{ $inscription->classe->name ?? '-' }}
            </td>
        </tr>

         <tr>
            <th>Année Scolaire</th>
            <td>
                {{ $inscription->anneeScolaire->nome ?? '-' }}
            </td>
        </tr>

    </tbody>

</table>

<div class="actions">

    <a href="{{ route('inscriptions.receipt', $inscription->id) }}"
       class="btn-custom btn-print">

        <i class="fas fa-print"></i>
        Comprovativo

    </a>

    <a href="{{ route('inscriptions.edit',$inscription->id) }}"
        class="btn-custom btn-warning">

        <i class="fas fa-edit"></i>
        Modifier

    </a>

     <a  class="btn-custom btn-secondary">

        <i class="fas fa-arrow-left"></i>
        Retour

    </a>

    <form action="#"
        method="POST"
        style="display:inline;">

        @csrf
        @method('DELETE')

        <button
            class="btn-custom btn-danger"
            onclick="return confirm('Voulez-vous vraiment supprimer cette inscription ?')">

            <i class="fas fa-trash"></i>
            Supprimer

        </button>

    </form>

</div>

</div>
</div>
</div>

</fieldset>

</div>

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




document.addEventListener('DOMContentLoaded', function () {

    const message =
        document.getElementById('success-message');

    if (message) {

        setTimeout(function () {

            message.style.opacity = '0';

            setTimeout(function () {

                message.remove();

            }, 500);

        }, 3000); // 3 segundos

    }

});

</script>

</body>
</html>