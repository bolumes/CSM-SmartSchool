<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSM-SmartSchool</title>
    <link rel="stylesheet" href="../css/style1.css"> <!-- Link para o arquivo CSS externo -->
    <link rel="icon" href="../../img/books.png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        
        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        th{
            background:#1c359d;
            color:#fff;
            padding:12px;
            text-align:center;
            font-size:14px;
            font-weight:600;
        }

        td{
            padding:10px;
            border-bottom:1px solid #e5e7eb;
            text-align:center;
        }

        tr{
            transition:all .3s ease;
        }

        tbody tr:nth-child(even){
            background:#f8fafc;
        }

        tbody tr:hover{
            background:#eef4ff;
            color:inherit;
        }

        .educando-link{
            display:inline-block;
            background:#e8efff;
            color:#1c359d;
            text-decoration:none;
            padding:5px 10px;
            margin:2px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
            border:1px solid #c7d2fe;
            transition:all .3s ease;
        }

        .educando-link:hover{
            background:#1c359d;
            color:#fff;
            transform:translateY(-2px);
            box-shadow:0 4px 8px rgba(28,53,157,.25);
        }

        .action-icon{
            width:30px;
            height:30px;
            transition:transform .2s ease;
        }

        .action-icon:hover{
            transform:scale(1.15);
        }

        .export-btn{
            background:#16a34a;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:8px;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
        }

        .export-btn:hover{
            background:#15803d;
        }

        .small-popup{
            font-size:16px;
            padding:20px;
        }

        .table-responsive{
            width:100%;
            overflow-x:auto;
            -webkit-overflow-scrolling:touch;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }



       @media (max-width:768px){

    th{
        font-size:11px;
        padding:6px;
    }

    td{
        font-size:11px;
        padding:6px;
    }

    .educando-link{
        display:block;
        width:fit-content;
        margin:2px auto;
        font-size:10px;
        padding:3px 6px;
    }

    .action-icon{
        width:20px;
        height:20px;
    }

    .main-content{
        padding:8px;
    }

    fieldset{
        padding:5px;
    }

    .export-btn{
        width:100%;
    }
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
    @include('partials.sidebarsettings')

    <!-- Conteúdo Principal -->
    <div class="main-content">
        <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">
            <legend style="text-align: center;"><h4 style="text-align: center; color: blue;">LISTE USERS</h4></legend>
        
        <!-- Container Principal com Imagem e Formulário -->
        <div class="container">

            <!-- Seção do Formulário -->
            <div class="form-container">

                @php
                $userFunction = Auth::user()->function;
                $isAdminOrDirection = $userFunction === 'Admin' || $userFunction === 'Direction';
                $loggedInUserId = Auth::id(); // ID do usuário logado
            @endphp

            <div class="table-responsive">

            <table>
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

                                        <a href="{{ route('eleves.show', $eleve->id) }}"
                                        class="educando-link">
                                            {{ $eleve->matricula }}
                                        </a>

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
                                <a href="{{ route('users.show', ['user' => $user]) }}">
                                    <img src="../../img/det.png" alt="Ver" style="width: 30px; height: 30px;">
                                </a>
                            </td>
            
                            {{-- Botão "Editar" --}}
                            @if ($isAdminOrDirection || $loggedInUserId === $user->id)
                                <td align="center">
                                    <a href="{{ route('users.edit', ['user' => $user]) }}">
                                        <img src="../../img/modif02.png" alt="Editar" style="width: 30px; height: 30px;">
                                    </a>
                                </td>
                            @else
                                 <span style="color: #ccc;">—</span>
                            @endif
            
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>

            </div>

             <br>
 
            <form action="{{ route('users.export') }}" method="POST">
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
