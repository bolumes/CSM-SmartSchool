<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pla-moss</title>
    <link rel="stylesheet" href="../css/style1.css"> <!-- Link para o arquivo CSS externo -->
    <link rel="icon" href="../../img/books.png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Estilos adicionais para o botão de pesquisa */
        tr {
            height: 40px;
        }

        tr:hover {
            height: 40px;
            background-color: #afc393;
            cursor: pointer;
            color: blue;
        }

        th {
            background-color: #1c359d;
            color: white;
        }

        /* Estilo para o SweetAlert personalizado */
        .small-popup {
            font-size: 16px; /* Ajuste o tamanho da fonte */
            padding: 20px; /* Adiciona mais espaço dentro da caixa */
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <div class="logo" ><img src="../../img/logo.png" ></div>
    </div>


    <!--partials sidebar-->
    @include('partials.sidebargestacad')

    <!-- Conteúdo Principal -->
    <div class="main-content">
        <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">
            <legend style="text-align: center;"><h4 style="text-align: center; color: blue;">LISTE DES PARENTS</h4></legend>
        
        <!-- Container Principal com Imagem e Formulário -->
        <div class="container">

            <!-- Seção do Formulário -->
            <div class="form-container">

                @php
                $userFunction = Auth::user()->function;
                $isAdminOrDirection = $userFunction === 'Admin' || $userFunction === 'Direction';
                $loggedInUserId = Auth::id(); // ID do usuário logado
            @endphp
            
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Fonction</th>
                        <th>Educando</th>
                        <th colspan="3">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td align="center">{{ $user->firstname }}</td>
                            <td align="center">{{ $user->function }}</td>

                            <td align="center">

                                @if($user->function === 'Parent')

                                    @php
                                        $eleves = \App\Models\Eleve::where('parent_id', $user->id)->get();
                                    @endphp

                                    @forelse($eleves as $eleve)

                                        {{ $eleve->nome }} {{ $eleve->apelido }}

                                        @if(!$loop->last)
                                            <br>
                                        @endif

                                    @empty

                                        -
                                        
                                    @endforelse

                                @else

                                    -

                                @endif

                            </td>
            
                            {{-- Botão "Ver Detalhes" (todos podem ver) --}}
                            <td align="center">
                                <a href="{{ route('parent.show', ['user' => $user]) }}">
                                    <img src="../../img/det.png" alt="Ver" style="width: 30px; height: 30px;">
                                </a>
                            </td>
            
                            {{-- Botão "Editar" --}}
                            @if ($isAdminOrDirection || $loggedInUserId === $user->id)
                                <td align="center">
                                    <a href="{{ route('parent.edit', ['user' => $user]) }}">
                                        <img src="../../img/modif02.png" alt="Editar" style="width: 30px; height: 30px;">
                                    </a>
                                </td>
                            @else
                                 <span style="color: #ccc;">—</span>
                            @endif
            
                            {{-- Botão "Suprimir" --}}
                            @if ($isAdminOrDirection || $loggedInUserId === $user->id)
                                <td align="center">
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy', ['user' => $user]) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
            
                                    <button type="button" onclick="confirmDelete({{ $user->id }})" style="background: none; border: none; cursor: pointer;">
                                        <img src="../../img/del0.png" alt="Suprimir" style="width: 30px; height: 30px;">
                                    </button>
                                </td>
                            @else
                                 <span style="color: #ccc;">—</span>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

             <br>
 
            <form action="{{ route('parent.export') }}" method="POST">
                    @csrf
               <input type="submit" name="expo" value="EXPORTER EM EXCEL" style="">
           </form>
            
            </div>
        </div>
    </fieldset>
    </div>

    <script>
        function confirmDelete(userId) {
            Swal.fire({
                title: 'Tem certeza?',
                text: "Essa ação não pode ser desfeita.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar',
                customClass: {
                    popup: 'small-popup' // Adiciona uma classe personalizada para controlar o tamanho
                },
                width: '400px' // Ajuste a largura da janela
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + userId).submit();
                }
            });
        }
    </script>
    
    <style>
        /* Estilo para o SweetAlert personalizado */
        .small-popup {
            font-size: 16px; /* Ajuste o tamanho da fonte */
            padding: 20px; /* Adiciona mais espaço dentro da caixa */
        }
    </style>

    
    
</body>
</html>

<script>
    function toggleMenu() {
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");

        sidebar.classList.toggle("open");
        overlay.classList.toggle("active");
    }

    function toggleSubmenu(element) {
        element.classList.toggle("open");
        const submenu = element.nextElementSibling;
        submenu.style.display = submenu.style.display === "flex" ? "none" : "flex";
    }
</script>
