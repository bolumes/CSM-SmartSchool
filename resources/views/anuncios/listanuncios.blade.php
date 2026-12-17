<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool</title>

    <link rel="stylesheet" href="{{ asset('css/styledroit.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">

    <style>

        /* =========================================================
           CONTAINER PRINCIPAL
        ========================================================= */

        .anuncios-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 10px 0 40px;
            box-sizing: border-box;
        }


        /* =========================================================
           CABEÇALHO DA PÁGINA
        ========================================================= */

        .anuncios-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            background: #ffffff;
            border-radius: 14px;

            padding: 18px 22px;
            margin-bottom: 22px;

            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
        }

        .anuncios-page-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .anuncios-page-icon {
            width: 46px;
            height: 46px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #eef2ff;
            color: #1c359d;

            border-radius: 12px;

            font-size: 20px;
        }

        .anuncios-page-title h2 {
            margin: 0;
            font-size: 21px;
            color: #1f2937;
            font-weight: 700;
        }

        .anuncios-page-title p {
            margin: 4px 0 0;
            color: #6b7280;
            font-size: 13px;
        }


        /* =========================================================
           GRID
        ========================================================= */

        .anuncios-grid {
            display: grid;

            grid-template-columns:
                repeat(auto-fill, minmax(320px, 1fr));

            gap: 22px;

            width: 100%;
        }


        /* =========================================================
           CARD
        ========================================================= */

        .anuncio-card {
            position: relative;

            display: flex;
            flex-direction: column;

            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 16px;

            overflow: hidden;

            box-shadow:
                0 4px 14px rgba(0, 0, 0, 0.05);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;
        }

        .anuncio-card:hover {
            transform: translateY(-4px);

            border-color: #d7def8;

            box-shadow:
                0 10px 28px rgba(0, 0, 0, 0.09);
        }


        /* =========================================================
           BARRA SUPERIOR DO CARD
        ========================================================= */

        .anuncio-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 10px;

            padding: 14px 16px;

            border-bottom: 1px solid #eef0f4;

            background: #fafbfc;
        }

        .anuncio-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            font-size: 12px;
            font-weight: 600;

            color: #6b7280;
        }

        .anuncio-date i {
            color: #1c359d;
        }


        /* =========================================================
           AÇÕES
        ========================================================= */

        .anuncio-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .anuncio-action {
            width: 32px;
            height: 32px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;

            border: 1px solid #e5e7eb;

            background: #ffffff;

            color: #64748b;

            text-decoration: none;

            cursor: pointer;

            transition: all 0.2s ease;
        }

        .anuncio-action:hover {
            background: #eef2ff;
            color: #1c359d;
            border-color: #cbd5f5;
        }

        .anuncio-action.delete:hover {
            background: #fff1f2;
            color: #dc2626;
            border-color: #fecdd3;
        }


        /* =========================================================
           CONTEÚDO
        ========================================================= */

        .anuncio-content {
            padding: 18px 18px 20px;
        }

        .anuncio-title {
            margin: 0 0 10px;

            font-size: 18px;
            line-height: 1.35;

            font-weight: 700;

            color: #1c359d;

            word-break: break-word;
        }

        .anuncio-description {
            margin: 0 0 16px;

            color: #6b7280;

            font-size: 13px;

            line-height: 1.6;
        }


        /* =========================================================
           ÁREA DO FICHEIRO
        ========================================================= */

        .anuncio-media {
            margin-top: 12px;

            border-radius: 12px;

            overflow: hidden;

            background: #f8fafc;

            border: 1px solid #e5e7eb;
        }


        /* =========================================================
           IMAGEM
        ========================================================= */

        .anuncio-image-link {
            display: block;
            position: relative;
        }

        .anuncio-img {
            display: block;

            width: 100%;
            height: 190px;

            object-fit: cover;

            transition: transform 0.3s ease;
        }

        .anuncio-image-link:hover .anuncio-img {
            transform: scale(1.03);
        }

        .image-overlay {
            position: absolute;

            inset: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(0, 0, 0, 0);

            color: transparent;

            transition: all 0.25s ease;
        }

        .anuncio-image-link:hover .image-overlay {
            background: rgba(0, 0, 0, 0.35);
            color: #ffffff;
        }

        .image-overlay i {
            font-size: 25px;
        }


        /* =========================================================
           PDF / DOCUMENTOS
        ========================================================= */

        .anuncio-file {
            display: flex;
            align-items: center;

            gap: 14px;

            padding: 16px;

            text-decoration: none;

            color: #1f2937;

            transition: background 0.2s ease;
        }

        .anuncio-file:hover {
            background: #f1f5f9;
        }

        .file-icon {
            width: 42px;
            height: 42px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: #fee2e2;
            color: #dc2626;

            font-size: 20px;
        }

        .file-info {
            min-width: 0;
        }

        .file-title {
            display: block;

            font-size: 13px;
            font-weight: 700;

            color: #374151;
        }

        .file-subtitle {
            display: block;

            margin-top: 3px;

            font-size: 11px;

            color: #9ca3af;
        }

        .file-arrow {
            margin-left: auto;

            color: #94a3b8;
        }


        /* =========================================================
           SEM FICHEIRO
        ========================================================= */

        .no-file {
            padding: 25px;

            text-align: center;

            color: #94a3b8;

            font-size: 13px;
        }

        .no-file i {
            display: block;

            margin-bottom: 8px;

            font-size: 24px;
        }


        /* =========================================================
           ESTADO VAZIO
        ========================================================= */

        .empty-anuncios {
            grid-column: 1 / -1;

            background: #ffffff;

            border: 1px dashed #cbd5e1;

            border-radius: 16px;

            padding: 55px 20px;

            text-align: center;

            color: #64748b;
        }

        .empty-anuncios i {
            font-size: 42px;

            color: #94a3b8;

            margin-bottom: 15px;
        }

        .empty-anuncios h3 {
            margin: 0 0 6px;

            color: #374151;

            font-size: 17px;
        }

        .empty-anuncios p {
            margin: 0;

            font-size: 13px;
        }


        /* =========================================================
           TOAST
        ========================================================= */

        .toast {
            position: fixed;

            top: 20px;
            right: 20px;

            display: flex;
            align-items: center;
            gap: 10px;

            background: #166534;
            color: #ffffff;

            padding: 13px 18px;

            border-radius: 10px;

            z-index: 9999;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.15);

            animation:
                slideIn 0.4s ease,
                fadeOut 0.5s 3.5s forwards;
        }

        .toast i {
            font-size: 16px;
        }

        @keyframes slideIn {

            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        @keyframes fadeOut {

            to {
                opacity: 0;
                transform: translateY(-15px);
            }

        }


        /* =========================================================
           RESPONSIVO
        ========================================================= */

        @media (max-width: 900px) {

            .anuncios-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 650px) {

            .anuncios-container {
                padding-left: 5px;
                padding-right: 5px;
            }

            .anuncios-page-header {
                padding: 15px;

                align-items: flex-start;
            }

            .anuncios-page-title h2 {
                font-size: 18px;
            }

            .anuncios-grid {
                grid-template-columns: 1fr;

                gap: 16px;
            }

            .anuncio-img {
                height: 200px;
            }

        }

        @media (max-width: 420px) {

            .anuncios-page-header {
                padding: 13px;
            }

            .anuncios-page-icon {
                width: 40px;
                height: 40px;
            }

            .anuncio-content {
                padding: 15px;
            }

            .anuncio-title {
                font-size: 16px;
            }

        }

    </style>
</head>

<body>


<!-- =========================================================
     NAVBAR
========================================================= -->

<div class="navbar">

    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
    </div>

</div>


@include('partials.sidebarwelcome')


<!-- =========================================================
     MAIN
========================================================= -->

<div class="main-content">

    <div class="anuncios-container">


        <!-- =====================================================
             CABEÇALHO
        ====================================================== -->

        <div class="anuncios-page-header">

            <div class="anuncios-page-title">

                <div class="anuncios-page-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>

                <div>

                    <h2>
                        Lista de Anúncios
                    </h2>

                    <p>
                        Consulte as informações e comunicados da escola.
                    </p>

                </div>

            </div>

        </div>


        <!-- =====================================================
             MENSAGEM DE SUCESSO
        ====================================================== -->

        @if(session('success'))

            <div class="toast">

                <i class="fas fa-check-circle"></i>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        @endif


        @php

            $user = Auth::guard('web')->user();

            $isAdminOrDirection = $user !== null
                && in_array($user->function, [
                    'Admin',
                    'Direction',
                ], true);

        @endphp


        <!-- =====================================================
             LISTA DE ANÚNCIOS
        ====================================================== -->

        <div class="anuncios-grid">

            @forelse ($anuncios as $anuncio)


                <!-- =================================================
                     CARD
                ================================================== -->

                <article class="anuncio-card">


                    <!-- =================================================
                         TOPO
                    ================================================== -->

                    <div class="anuncio-card-top">

                        <div class="anuncio-date">

                            <i class="far fa-calendar-alt"></i>

                            <span>
                                {{ \Carbon\Carbon::parse($anuncio->date)->format('d/m/Y') }}
                            </span>

                        </div>


                        <!-- AÇÕES -->

                        <div class="anuncio-actions">


                            <!-- VER -->

                            <a
                                href="{{ route('anuncios.show', $anuncio->id) }}"
                                class="anuncio-action"
                                title="Ver anúncio"
                            >

                                <i class="fas fa-eye"></i>

                            </a>


                            @if ($isAdminOrDirection)


                                <!-- EDITAR -->

                                <a
                                    href="{{ route('anuncios.edit', $anuncio->id) }}"
                                    class="anuncio-action"
                                    title="Editar anúncio"
                                >

                                    <i class="fas fa-edit"></i>

                                </a>


                                <!-- ELIMINAR -->

                                <button
                                    type="button"
                                    class="anuncio-action delete"
                                    onclick="confirmDelete({{ $anuncio->id }})"
                                    title="Eliminar anúncio"
                                >

                                    <i class="fas fa-trash-alt"></i>

                                </button>


                            @endif

                        </div>

                    </div>


                    <!-- =================================================
                         CONTEÚDO
                    ================================================== -->

                    <div class="anuncio-content">


                        <!-- TÍTULO -->

                        <h3 class="anuncio-title">

                            {{ $anuncio->titre }}

                        </h3>


                        <!-- =================================================
                             FICHEIRO
                        ================================================== -->

                        @if($anuncio->fichier)

                            @php

                                $filePath =
                                    asset('storage/' . $anuncio->fichier);

                                $extension =
                                    strtolower(
                                        pathinfo(
                                            $anuncio->fichier,
                                            PATHINFO_EXTENSION
                                        )
                                    );

                            @endphp


                            <div class="anuncio-media">


                                <!-- ===============================
                                     IMAGEM
                                ================================ -->

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'webp']))

                                    <a
                                        href="{{ $filePath }}"
                                        data-lightbox="img-{{ $anuncio->id }}"
                                        class="anuncio-image-link"
                                    >

                                        <img
                                            src="{{ $filePath }}"
                                            alt="{{ $anuncio->titre }}"
                                            class="anuncio-img"
                                            loading="lazy"
                                        >

                                        <div class="image-overlay">

                                            <i class="fas fa-search-plus"></i>

                                        </div>

                                    </a>


                                <!-- ===============================
                                     PDF
                                ================================ -->

                                @elseif($extension === 'pdf')

                                    <a
                                        href="{{ $filePath }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="anuncio-file"
                                    >

                                        <div class="file-icon">

                                            <i class="fas fa-file-pdf"></i>

                                        </div>


                                        <div class="file-info">

                                            <span class="file-title">
                                                Documento PDF
                                            </span>

                                            <span class="file-subtitle">
                                                Clique para abrir
                                            </span>

                                        </div>


                                        <div class="file-arrow">

                                            <i class="fas fa-external-link-alt"></i>

                                        </div>

                                    </a>


                                <!-- ===============================
                                     OUTROS FICHEIROS
                                ================================ -->

                                @else

                                    <a
                                        href="{{ $filePath }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="anuncio-file"
                                    >

                                        <div class="file-icon">

                                            <i class="fas fa-file-alt"></i>

                                        </div>


                                        <div class="file-info">

                                            <span class="file-title">
                                                Ficheiro anexado
                                            </span>

                                            <span class="file-subtitle">
                                                {{ strtoupper($extension) }}
                                                · Clique para abrir
                                            </span>

                                        </div>


                                        <div class="file-arrow">

                                            <i class="fas fa-download"></i>

                                        </div>

                                    </a>

                                @endif

                            </div>


                        @else


                            <!-- SEM FICHEIRO -->

                            <div class="anuncio-media">

                                <div class="no-file">

                                    <i class="far fa-file"></i>

                                    <span>
                                        Este anúncio não possui ficheiro.
                                    </span>

                                </div>

                            </div>

                        @endif


                    </div>

                </article>


            @empty


                <!-- =================================================
                     LISTA VAZIA
                ================================================== -->

                <div class="empty-anuncios">

                    <i class="fas fa-bullhorn"></i>

                    <h3>
                        Nenhum anúncio disponível
                    </h3>

                    <p>
                        Não existem anúncios publicados neste momento.
                    </p>

                </div>


            @endforelse

        </div>

    </div>

</div>


<!-- =========================================================
     SCRIPTS
========================================================= -->

<script>


/* =========================================================
   MENU SIDEBAR
========================================================= */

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


/* =========================================================
   FECHAR AO CLICAR FORA
========================================================= */

document.addEventListener("click", function (event) {

    const sidebar =
        document.getElementById("sidebar");

    const toggleBtn =
        document.querySelector(".menu-toggle");

    const overlay =
        document.getElementById("overlay");


    if (!sidebar || !toggleBtn) {

        return;

    }


    const clickedInsideSidebar =
        sidebar.contains(event.target);

    const clickedToggle =
        toggleBtn.contains(event.target);


    if (!clickedInsideSidebar && !clickedToggle) {

        sidebar.classList.remove("open");


        if (overlay) {

            overlay.classList.remove("active");

        }

    }

});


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


/* =========================================================
   CONFIRMAÇÃO DE ELIMINAÇÃO
========================================================= */

function confirmDelete(id) {

    Swal.fire({

        title: 'Eliminar anúncio?',

        text: 'Esta ação não pode ser desfeita.',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#dc2626',

        cancelButtonColor: '#64748b',

        confirmButtonText:
            '<i class="fas fa-trash-alt"></i> Sim, eliminar',

        cancelButtonText:
            'Cancelar',

        reverseButtons: true

    }).then((result) => {


        if (result.isConfirmed) {

            const form =
                document.getElementById(
                    'delete-form-' + id
                );


            if (form) {

                form.submit();

            }

        }

    });

}

</script>


<!-- =========================================================
     LIGHTBOX
========================================================= -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

</body>
</html>