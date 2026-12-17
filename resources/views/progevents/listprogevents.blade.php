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
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

tbody tr:nth-child(even){
    background:#f8fafc;
}

tbody tr:hover{
    background:#eef4ff;
}

.table-responsive{
    width:100%;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
}

.action-icon{
    width:30px;
    height:30px;
    transition:.3s;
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

@media (max-width:768px){

    .main-content{
        padding:8px;
    }

    fieldset{
        padding:5px;
    }

    th{
        font-size:11px;
        padding:8px 4px;
    }

    td{
        font-size:11px;
        padding:8px 4px;
    }

    .action-icon{
        width:22px;
        height:22px;
    }

    .export-btn{
        width:100%;
        margin-top:10px;
    }

    table{
        font-size:11px;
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
   @include('partials.sidebargesteventos')
   
    <!-- Conteúdo Principal -->
    <div class="main-content">
        <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">
            <legend style="text-align: center;"><h3 style="text-align: center; color: blue;">Liste des Événements Programmés</h3></legend>
        
        <!-- Container Principal com Imagem e Formulário -->
        <div class="container">

            <!-- Seção do Formulário -->
            <div class="form-container">

                @php
                $userFunction = Auth::user()->function;
                $isAdminOrDirection = $userFunction === 'Admin' || $userFunction === 'Direction';
            @endphp
            
            <div class="table-responsive">

            <table>
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th>Type</th>
                        <th>Classe</th>
                        <th>Matiere</th>
                        <th>Salle</th>
                        <th>Professor</th>
                        <th colspan="3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($progevents as $progevent)
                        <tr>
                                      
                            <!-- Exibindo 'type' da matéria relacionada ao evento -->
                            <td align="center">
                                {{ $progevent->event?->type ?? 'N/A' }}
                            </td>

                            <!-- Exibindo 'classe'  -->
                            <td align="center">
                                {{ $progevent->event?->classe?->code ?? 'N/A' }}
                            </td>
            
                            <!-- Exibindo 'code' da matéria relacionada ao evento -->
                            <td align="center">
                                {{ $progevent->event?->matiere?->code ?? 'N/A' }}
                            </td>

                            <!-- Exibindo 'sala' da matéria relacionada ao evento -->
                            <td align="center">
                                {{ $progevent->sala?->name ?? 'N/A' }}
                            </td>
            
                            <!-- Exibindo o nome do professor relacionado ao evento -->
                            <td align="center">
                                {{ $progevent->event?->professor?->firstname }} {{ $progevent->event?->professor?->lastname }}
                            </td>
            
                            <td align="center">
                                <a href="{{ route('progevents.show', $progevent->id) }}" title="Ver detalhes">
                                    <img src="{{ asset('img/det.png') }}" alt="Ver" style="width: 30px; height: 30px;">
                                </a>
                            </td>
                            
                            @if ($isAdminOrDirection)
                                <td align="center">
                                
                                        <a href="{{ route('progevents.edit', ['progevent' => $progevent->id]) }}" title="Editar">
                                            <img src="{{ asset('img/modif02.png') }}" alt="Editar" style="width: 30px; height: 30px;">
                                        </a>
                                </td>
                            @else
                               <span style="color: #ccc;">—</span>
                            @endif
            
                            @if ($isAdminOrDirection)
                                <td align="center">
                                        <form id="delete-form-{{ $progevent->id }}" action="{{ route('progevents.destroy', $progevent->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                
                                        <button onclick="confirmDelete({{ $progevent->id }})" style="background: none; border: none;" title="Excluir">
                                            <img src="{{ asset('img/del0.png') }}" alt="Excluir" style="width: 30px; height: 30px;">
                                        </button>  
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
 
            <form action="{{ route('progevents.export') }}" method="POST">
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
