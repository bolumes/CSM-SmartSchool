<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de Professores - CSM-SmartSchool</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        tr {
            height: 40px;
        }

        tbody tr:hover {
            background-color: #afc393;
            cursor: pointer;
            color: blue;
        }

        th {
            background-color: #1c359d;
            color: white;
            padding: 10px;
        }

        td {
            padding: 5px;
        }

        .action-img {
            width: 30px;
            height: 30px;
        }

        .export-button {
            background-color: #1c359d;
            color: white;
            border: none;
            padding: 10px 18px;
            cursor: pointer;
            border-radius: 4px;
        }

        .export-button:hover {
            background-color: #152875;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .small-popup {
            font-size: 16px;
            padding: 20px;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <div class="navbar">

        <div class="menu-toggle" onclick="toggleMenu()">
            ☰
        </div>

        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="CSM-SmartSchool">
        </div>
    </div>


    {{-- Sidebar --}}
    @include('partials.sidebarsettings')


    {{-- Conteúdo Principal --}}
    <div class="main-content">

        <fieldset style="border-top: 1px solid blue;border-bottom: 1px solid blue;border-left: none; border-right: none;
        ">

            <legend style="text-align: center;">
                <h4 style="text-align: center; color: blue;">
                    LISTA DE PROFESSORES
                </h4>
            </legend>


            <div class="container">

                <div class="form-container">

                    @php
                        $userFunction = Auth::user()->function ?? null;

                        $isAdminOrDirection =
                            $userFunction === 'Admin' ||
                            $userFunction === 'Direction';

                        $loggedInUserId = Auth::id();
                    @endphp


                    {{-- Tabela --}}
                    <table border="1" style="width: 100%; border-collapse: collapse;">

                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th colspan="2">ACTIONS</th>
                            </tr>
                        </thead>


                        <tbody>

                            @forelse ($professors as $professor)

                                <tr>


                                    {{-- Nome --}}
                                    <td align="center">
                                        {{ $professor->lastname }}
                                    </td>


                                    {{-- Primeiro nome --}}
                                    <td align="center">
                                        {{ $professor->firstname }}
                                    </td>


                                    {{-- Ver detalhes --}}
                                    <td align="center">

                                        <a href="#">

                                            <img
                                                src="{{ asset('img/det.png') }}"
                                                alt="Ver detalhes"
                                                class="action-img"
                                            >

                                        </a>

                                    </td>


                                    {{-- Editar --}}
                                    <td align="center">

                                        @if ($isAdminOrDirection || $loggedInUserId === $professor->id)

                                            <a href="{{ route('users.edit', ['user' => $professor]) }}">

                                                <img
                                                    src="{{ asset('img/modif02.png') }}"
                                                    alt="Editar"
                                                    class="action-img"
                                                >

                                            </a>

                                        @else

                                            <span style="color: #ccc;">
                                                —
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="empty-message">

                                        <i class="fas fa-user-slash"></i>

                                        Nenhum professor encontrado.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>


                    <br>


                    {{-- Exportar --}}
                    <form
                        action="{{ route('professors.export') }}"
                        method="GET"
                    >

                        <button
                            type="submit"
                            class="export-button"
                        >

                            <i class="fas fa-file-excel"></i>

                            EXPORTAR EM EXCEL

                        </button>

                    </form>


                </div>

            </div>

        </fieldset>

    </div>


    {{-- JavaScript --}}
    <script>

        function toggleMenu() {

            const sidebar = document.getElementById("sidebar");
            const overlay = document.getElementById("overlay");

            if (sidebar) {
                sidebar.classList.toggle("open");
            }

            if (overlay) {
                overlay.classList.toggle("active");
            }
        }


        function toggleSubmenu(element) {

            element.classList.toggle("open");

            const submenu = element.nextElementSibling;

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

