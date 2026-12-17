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

       .receipt-card{
    max-width:900px;
    margin:auto;
    background:white;
    border-radius:12px;
    padding:35px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.receipt-header{
    display:flex;
    align-items:center;
    gap:20px;
    border-bottom:3px solid #1c359d;
    padding-bottom:20px;
    margin-bottom:20px;
}

.receipt-logo img{
    width:90px;
}

.receipt-school h1{
    color:#1c359d;
    margin:0;
}

.receipt-school p{
    margin-top:5px;
    color:#666;
}

.receipt-number{
    background:#eef4ff;
    color:#1c359d;
    padding:10px;
    border-radius:8px;
    font-weight:bold;
    text-align:right;
    margin-bottom:20px;
}

.receipt-section{
    margin-bottom:25px;
}

.receipt-section h3{
    background:#1c359d;
    color:white;
    padding:10px;
    border-radius:6px;
}

.receipt-table{
    width:100%;
    border-collapse:collapse;
}

.receipt-table th{
    width:35%;
    background:#f4f6fa;
    padding:12px;
    text-align:left;
    border:1px solid #ddd;
}

.receipt-table td{
    padding:12px;
    border:1px solid #ddd;
}

.receipt-message{
    margin-top:20px;
    padding:20px;
    background:#f8fafc;
    border-left:4px solid #1c359d;
    border-radius:6px;
    line-height:1.8;
}

.signature-area{
    display:flex;
    justify-content:space-between;
    margin-top:60px;
}

.signature-box{
    text-align:center;
    width:250px;
}

@media print {

    .navbar,
    #sidebar,
    .actions,
    .no-print{
        display:none !important;
    }

    body{
        background:white;
    }

    .receipt-card{
        box-shadow:none;
        border:none;
        margin:0;
        width:100%;
    }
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




 
<div class="receipt-card">

    <!-- CABEÇALHO -->

    <div class="receipt-header">

        <div class="receipt-logo">

            <img
                src="{{ asset('img/logo.png') }}"
                alt="Logo"
            >

        </div>

        <div class="receipt-school">

            <h1>CSM - SmartSchool</h1>

            <p>
                Comprovativo Oficial de Inscrição
            </p>

        </div>

    </div>

    <!-- NUMERO -->

    <div class="receipt-number">

        Nº INS-
        {{ str_pad($inscription->id, 6, '0', STR_PAD_LEFT) }}

    </div>

    <!-- ALUNO -->

    <div class="receipt-section">

        <h3>
            <i class="fas fa-user-graduate"></i>
            Dados do Aluno
        </h3>

        <table class="receipt-table">

            <tr>
                <th>Nome Completo</th>
                <td>
                    {{ $inscription->eleve->nome }}
                    {{ $inscription->eleve->apelido }}
                </td>
            </tr>

            <tr>
                <th>Matrícula</th>
                <td>
                    {{ $inscription->eleve->matricula }}
                </td>
            </tr>

        </table>

    </div>

    <!-- INSCRIÇÃO -->

    <div class="receipt-section">

        <h3>
            <i class="fas fa-school"></i>
            Dados da Inscrição
        </h3>

        <table class="receipt-table">

            <tr>
                <th>Ano Letivo</th>
                <td>
                    {{ $inscription->anneeScolaire->nome }}
                </td>
            </tr>

            <tr>
                <th>Classe</th>
                <td>
                    {{ $inscription->classe->code }}
                </td>
            </tr>

            <tr>
                <th>Data de Inscrição</th>
                <td>
                    {{ \Carbon\Carbon::parse($inscription->created_at)->format('d/m/Y H:i') }}
                </td>
            </tr>

        </table>

    </div>

    <!-- MENSAGEM -->

    <div class="receipt-message">

        Certifica-se que o aluno acima identificado foi regularmente inscrito
        no sistema académico da instituição para o ano letivo indicado.

    </div>

    <!-- ASSINATURA -->

    <div class="signature-area">

        <div class="signature-box">

            __________________________

            <br>

            Serviço Académico

        </div>

        <div class="signature-box">

            __________________________

            <br>

            Direção

        </div>

    </div>

    <!-- BOTÕES -->

    <div class="actions no-print">

        <button
            onclick="window.print()"
            class="btn btn-primary">

            <i class="fas fa-print"></i>
            Imprimir

        </button>

        <a
            href="{{ route('inscriptions.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Voltar

        </a>

    </div>

</div>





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

</script>

</body>
</html>