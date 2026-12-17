<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSM-SmartSchool</title>
    <link rel="stylesheet" href="../css/style1.css"> <!-- Link para o arquivo CSS externo -->
    <link rel="icon" href="../../img/books.png">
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
        <fieldset style="border-radius: 8px; border: 2px solid blue">
            <legend style="text-align: center;"><h3 style="text-align: center; color: blue;">PROG EVENNEMENT</h3></legend>
        
        <!-- Container Principal com Imagem e Formulário -->
        <div class="container">
            <!-- Seção da Imagem -->
            <div class="form-image">
                <img src="../../img/ajouter.png" alt="Imagem do Formulário" style="height: 50px; margin-left: 40px;">
            </div>

            <!-- Seção do Formulário -->
            <div class="form-container">
                <form action="{{ route('progevents.store') }}" method="POST">
                    @csrf
                       
                    <!-- Mensagem flutuante -->
                    @if (session('success'))
                    <div id="toast-success" class="toast">
                        {{ session('success') }}
                    </div>
                
                    <style>
                        .toast {
                            position: fixed;
                            top: 20px;
                            right: 20px;
                            background-color: #38a169; /* verde */
                            color: white;
                            padding: 15px 25px;
                            border-radius: 8px;
                            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                            z-index: 9999;
                            animation: slideIn 0.5s, fadeOut 0.5s 3.5s forwards;
                        }
                
                        @keyframes slideIn {
                            from {
                                opacity: 0;
                                transform: translateY(-20px);
                            }
                            to {
                                opacity: 1;
                                transform: translateY(0);
                            }
                        }
                
                        @keyframes fadeOut {
                            to {
                                opacity: 0;
                                transform: translateY(-20px);
                                display: none;
                            }
                        }
                    </style>
                    @endif
                
                    @if ($errors->any())
                        <p style="color: red;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </p>
                    @endif

                    <div class="col-md-6">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date"  value="{{ old('date') }}">
                    </div>  
                
                    <div class="col-md-6">
                        <label for="start" class="form-label">Debut</label>
                        <input type="time" class="form-control" id="start" name="start" value="{{ old('start') }}">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="end" class="form-label">Fin</label>
                        <input type="time" class="form-control" id="end" name="end" value="{{ old('end') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="sala_id" class="form-label">Salle</label>
                        <select name="sala_id" id="sala_id" class="form-control">
                            <option value="">-- Sélectionner la salle --</option>
                            @foreach ($salas as $sala)
                                <option value="{{ $sala->id }}" {{ old('sala_id') == $sala->id ? 'selected' : '' }}>
                                    {{ $sala->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    
                    <div class="col-md-6">
                        <label for="event_id" class="form-label">Evenement</label>
                        <select name="event_id" id="event_id" class="form-control">
                            <option value="">-- Sélectionner un evenement --</option>
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->matiere->code }} - {{ $event->professor->firstname }} {{ $event->professor->lastname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="day_of_week" class="form-label">
                            Jour de la semaine
                        </label>
                        <input type="text" class="form-control" id="day_of_week" name="day_of_week" readonly required>
                    </div>
                                        
                
                    <button type="submit" class="mt-3">Enregistrer</button>
                </form>
                
            </div>
        </div>
    </fieldset>
    </div>

    <!-- Script para Toggle do Menu -->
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
        submenu.style.display =
            submenu.style.display === "flex" ? "none" : "flex";
    }

    // Preencher automaticamente o dia da semana
    document.getElementById('date').addEventListener('change', function () {

        if (!this.value) {
            document.getElementById('day_of_week').value = '';
            return;
        }

        const data = new Date(this.value);

        const dias = {
            0: 'Domingo',
            1: 'Segunda-feira',
            2: 'Terça-feira',
            3: 'Quarta-feira',
            4: 'Quinta-Feira',
            5: 'Sexta-Feira',
            6: 'Sabado'
        };

        document.getElementById('day_of_week').value =
            dias[data.getDay()];
    });

    // Caso exista uma data carregada pelo old()
    window.addEventListener('load', function () {

        const campoData = document.getElementById('date');

        if (campoData.value) {

            const data = new Date(campoData.value);

            const dias = {
                0: 'Domingo',
                1: 'Segunda-feira',
                2: 'Terça-feira',
                3: 'Quarta-feira',
                4: 'Quinta-Feira',
                5: 'Sexta-Feira',
                6: 'Sabado'
            };

            document.getElementById('day_of_week').value =
                dias[data.getDay()];
        }
    });
</script>

</body>
</html>
