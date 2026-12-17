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
   @include('partials.sidebargestacad')

    <!-- Conteúdo Principal -->
    <div class="main-content">
         <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">
            <legend style="text-align: center;"><h4 style="text-align: center; color: blue;">Afetar Professor</h4></legend>
        
        <!-- Container Principal com Imagem e Formulário -->
        <div class="container">
            <!-- Seção da Imagem -->
            <div class="form-image">
                <img src="../../img/ajouter.png" alt="Imagem do Formulário" style="height: 50px; margin-left: 40px;">
            </div>

            <!-- Seção do Formulário -->
            <div class="form-container">
                <form action="{{ route('professors.affectation.store') }}" method="POST">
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
                background-color: #38a169;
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
        <p style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        </p>
    @endif

    <!-- Professeur -->
    <div class="col-md-12">
        <label class="form-label">
            Professeur
        </label>

        <select name="user_id" class="form-control" required>
            <option value="">
                Sélectionner un professeur
            </option>

            @foreach($professors as $professor)
                <option value="{{ $professor->id }}"
                    {{ old('user_id') == $professor->id ? 'selected' : '' }}>
                    {{ $professor->firstname }}
                    {{ $professor->lastname }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div class="col-md-12">
        <label class="form-label">
            Niveau
        </label>

        <select
            id="niveau_id"
            name="niveau"
            class="form-control"
            required
        >
            <option value="">
                Sélectionner un niveau
            </option>

            @foreach($niveaux as $niveau)
                <option value="{{ $niveau }}">
                    {{ $niveau }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <!-- Classe -->
    <div class="col-md-12" id="classe_container" style="display:none;">
        <label class="form-label">
            Classe
        </label>

        <select id="classe_id" name="classe_id" class="form-control" required >
            <option value="">Sélectionner une classe</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" data-level="{{ $classe->level }}">
                        {{ $classe->code }}
                    </option>
                @endforeach
        </select>
    </div>

    <br>

    <!-- Matière -->
    <div class="col-md-12" id="matiere_container" style="display:none;">
        <label class="form-label">
            Matière
        </label>

        <select id="matiere_id" name="matiere_id" class="form-control" required>
            <option value="">
                Sélectionner une matière
            </option>
                @foreach($matieres as $matiere)
                    <option  value="{{ $matiere->id }}" data-level="{{ $matiere->level }}">
                        {{ $matiere->name }}
                    </option>
                @endforeach
        </select>
    </div>

    <br>

    <!-- Année Scolaire -->
    <div class="col-md-12">
        <label class="form-label">
            Année Scolaire
        </label>

        <select name="annee_scolaire_id" class="form-control" required>
            <option value="">
                Sélectionner une année scolaire
            </option>

            @foreach($annees as $annee)
                <option
                    value="{{ $annee->id }}"
                    {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}
                >
                    {{ $annee->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <button type="submit" class="mt-3">
        Enregistrer
    </button>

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
            submenu.style.display = submenu.style.display === "flex" ? "none" : "flex";
        }
    </script>

   <script>

document.addEventListener('DOMContentLoaded', function () {

    const niveau = document.getElementById('niveau_id');
    const classe = document.getElementById('classe_id');
    const matiere = document.getElementById('matiere_id');

    const classeContainer =
        document.getElementById('classe_container');

    const matiereContainer =
        document.getElementById('matiere_container');

    niveau.addEventListener('change', function () {

        let niveauSelectionne = this.value;

        if(niveauSelectionne === '')
        {
            classeContainer.style.display = 'none';
            matiereContainer.style.display = 'none';

            classe.value = '';
            matiere.value = '';

            return;
        }

        classeContainer.style.display = 'block';
        matiereContainer.style.display = 'block';

        // FILTRAR CLASSES
        Array.from(classe.options).forEach(function(option){

            if(option.value === '')
            {
                option.hidden = false;
                return;
            }

            option.hidden =
                option.dataset.level !== niveauSelectionne;
        });

        // FILTRAR MATIÈRES
        Array.from(matiere.options).forEach(function(option){

            if(option.value === '')
            {
                option.hidden = false;
                return;
            }

            option.hidden =
                option.dataset.level !== niveauSelectionne;
        });

        classe.value = '';
        matiere.value = '';
    });

});

</script>
</body>
</html>
