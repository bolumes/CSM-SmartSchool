<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSM-SmartSchool</title>

    <link rel="stylesheet" href="../css/style1.css">
    <link rel="icon" href="../../img/books.png">

    <style>
        #cours-fields,
        #other-fields{
            display:none;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <div class="logo">
            <img src="../../img/logo.png">
        </div>
    </div>

    @include('partials.sidebargesteventos')

    <div class="main-content">

        <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">
            <legend style="text-align:center;"><h4 style="text-align:center; color:blue;"> Creer un Événement </h4> </legend>

            <div class="container">

                <div class="form-image">
                    <img
                        src="../../img/ajouter.png"
                        alt="Imagem do Formulário"
                        style="height:50px; margin-left:40px;">
                </div>

                <div class="form-container">

                    <form action="{{ route('events.store') }}" method="POST">

                        @csrf

                        @if(session('success'))

                            <div id="toast-success" class="toast">
                                {{ session('success') }}
                            </div>

                            <style>
                                .toast{
                                    position:fixed;
                                    top:20px;
                                    right:20px;
                                    background-color:#38a169;
                                    color:white;
                                    padding:15px 25px;
                                    border-radius:8px;
                                    box-shadow:0 5px 15px rgba(0,0,0,.2);
                                    z-index:9999;
                                    animation:
                                        slideIn .5s,
                                        fadeOut .5s 3.5s forwards;
                                }

                                @keyframes slideIn{
                                    from{
                                        opacity:0;
                                        transform:translateY(-20px);
                                    }
                                    to{
                                        opacity:1;
                                        transform:translateY(0);
                                    }
                                }

                                @keyframes fadeOut{
                                    to{
                                        opacity:0;
                                        transform:translateY(-20px);
                                    }
                                }
                            </style>

                        @endif

                        @if($errors->any())
                            <p style="color:red;">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </p>
                        @endif

                        <div class="col-md-6">
                            <label for="type" class="form-label"> Type</label>
                            <select
                                name="type"
                                id="type"
                                class="form-control">

                                <option value="">
                                    -- Sélectionner un type --
                                </option>

                                <option value="Cours">
                                    Cours
                                </option>

                                <option value="Seminaire">
                                    Seminaire
                                </option>

                                <option value="Workshop">
                                    Workshop
                                </option>

                                <option value="Autres">
                                    Autres
                                </option>

                            </select>
                        </div>

                        <br>

                        <!-- CAMPOS PARA COURS -->

                        <div id="cours-fields">

                            <div class="col-md-6">
                            <label for="classe_id" class="form-label">
                                Classe
                            </label>

                            <select
                                name="classe_id"
                                id="classe_id"
                                class="form-control">

                                <option value="">
                                    -- Sélectionner une classe --
                                </option>

                                @foreach($classes as $classe)

                                    <option
                                        value="{{ $classe->id }}"
                                        {{ old('classe_id') == $classe->id ? 'selected' : '' }}>

                                        {{ $classe->code }}

                                    </option>

                                @endforeach

                            </select>
                        </div>

                            <div class="col-md-6">
                                <label for="matiere_id" class="form-label">
                                    Matière
                                </label>

                                <select
                                name="matiere_id"
                                id="matiere_id"
                                class="form-control"
                                disabled>

                                <option value="">
                                    -- Sélectionner une matière --
                                </option>

                            </select>
                            </div>

                            <br>

                            <div class="col-md-6">
                                <label for="professor_id" class="form-label">
                                    Professeur
                                </label>

                                <select
                                    name="professor_id"
                                    id="professor_id"
                                    class="form-control">

                                    <option value="">
                                        -- Sélectionner un professeur --
                                    </option>

                                    @foreach($professors as $professor)

                                        <option
                                            value="{{ $professor->id }}"
                                            {{ old('professor_id') == $professor->id ? 'selected' : '' }}>

                                            {{ $professor->firstname }}
                                            {{ $professor->lastname }}

                                        </option>

                                    @endforeach

                                </select>
                            </div>

                        </div>

                        <!-- CAMPOS PARA SEMINARIO / WORKSHOP / OUTROS -->

                        <div id="other-fields">

                            <div class="col-md-6">
                                <label for="name" class="form-label">
                                    Nom
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}">
                            </div>

                            <br>

                            <div class="col-md-6">
                                <label for="author" class="form-label">
                                    Auteur
                                </label>

                                <input
                                    type="text"
                                    id="author"
                                    name="author"
                                    class="form-control"
                                    value="{{ old('author') }}">
                            </div>

                            <br>

                            <div class="col-md-12">
                                <label for="description" class="form-label">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    rows="4"
                                    class="form-control">{{ old('description') }}</textarea>
                            </div>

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

    <script>

        function toggleMenu() {

            const sidebar =
                document.getElementById("sidebar");

            const overlay =
                document.getElementById("overlay");

            sidebar.classList.toggle("open");
            overlay.classList.toggle("active");
        }

        function toggleSubmenu(element) {

            element.classList.toggle("open");

            const submenu =
                element.nextElementSibling;

            submenu.style.display =
                submenu.style.display === "flex"
                ? "none"
                : "flex";
        }

        document.addEventListener('DOMContentLoaded', function () {

            const typeSelect =
                document.getElementById('type');

            const coursFields =
                document.getElementById('cours-fields');

            const otherFields =
                document.getElementById('other-fields');

            function updateFields() {

                if(typeSelect.value === 'Cours'){

                    coursFields.style.display = 'block';
                    otherFields.style.display = 'none';

                }else if(
                    typeSelect.value === 'Seminaire' ||
                    typeSelect.value === 'Workshop' ||
                    typeSelect.value === 'Autres'
                ){

                    coursFields.style.display = 'none';
                    otherFields.style.display = 'block';

                }else{

                    coursFields.style.display = 'none';
                    otherFields.style.display = 'none';
                }
            }

            typeSelect.addEventListener(
                'change',
                updateFields
            );

            updateFields();

        });



    const classeSelect =
    document.getElementById('classe_id');

const matiereSelect =
    document.getElementById('matiere_id');

classeSelect.addEventListener(
    'change',
    function () {

        const classeId = this.value;

        matiereSelect.innerHTML =
            '<option value="">-- Sélectionner une matière --</option>';

        if (!classeId) {

            matiereSelect.disabled = true;
            return;
        }

        fetch(
            `/events/matieres-by-classe/${classeId}`
        )
        .then(response => response.json())
        .then(data => {

            data.forEach(matiere => {

                const option =
                    document.createElement('option');

                option.value = matiere.id;
                option.textContent = matiere.name;

                matiereSelect.appendChild(option);

            });

            matiereSelect.disabled = false;
        });
    }
);

    </script>

</body>
</html>