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

.permission-icon{
    width:32px;
    height:32px;
    transition:.3s;
}

.permission-icon:hover{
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

    .permission-icon{
        width:24px;
        height:24px;
    }

    .export-btn{
        width:100%;
        margin-top:10px;
    }

    /* Opcional: esconder a função no telemóvel */
    th:nth-child(1),
    td:nth-child(1){
        display:none;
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
            <legend style="text-align: center;"><h3 style="text-align: center; color: blue;">Permissions Direction</h3></legend>
        
        <!-- Container Principal com Imagem e Formulário -->
        <div class="container">

            <!-- Seção do Formulário -->
            <div class="form-container">

            <div class="table-responsive">
                @php
                $userFunction = Auth::user()->function;
                $isAdminOrDirection = $userFunction === 'Admin' || 
                $userFunction === 'Direction' || 
                $userFunction === 'Se_Direction' || 
                $userFunction === 'Se_Administratif' || 
                $userFunction === 'Se_Financier'|| 
                $userFunction === 'Se_Pedagogique';
                $loggedInUserId = Auth::id(); // ID do usuário logado
            @endphp
            
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Fonction</th>
                        <th>Permissions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td align="center">{{ $user->firstname }}</td>
                            <td align="center">{{ $user->function }}</td>

                            {{-- PERMISSIONS --}}
                            <td align="center">
                                <a href="{{ route('users.showPerDirection', ['user' => $user]) }}">
                                    <img src="../../img/chat15.jpg" alt="Ver" style="width: 32px; height: 32px;">
                                </a>
                            </td>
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
