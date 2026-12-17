<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/styledroit.css') }}">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link
        rel="icon"
        href="{{ asset('img/books.png') }}">

    <style>

        .permission-table input,
        .permission-table select,
        .permission-table textarea{
            width:100%;
            padding:8px 10px;
            border:1px solid #ccc;
            border-radius:4px;
            box-sizing:border-box;
        }

        .btn-group-center{
            text-align:center;
            margin-top:10px;
        }

        .action-btn{
            padding:8px 20px;
            margin:0 10px;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }

        .btn-submit{
            background:#1c359d;
            color:white;
        }

        .btn-cancel{
            background:#6c757d;
            color:white;
        }

        .error-messages{
            background:#f8d7da;
            color:#721c24;
            padding:10px;
            border-radius:4px;
            margin-bottom:15px;
        }

        #cours-fields,
        #other-fields{
            display:none;
        }

    </style>

</head>

<body>

<div id="overlay" class="overlay"></div>

<div class="navbar">

    <div
        class="menu-toggle"
        onclick="toggleMenu()">

        ☰

    </div>

    <div class="logo">

        <img
            src="{{ asset('img/logo.png') }}"
            alt="Logo">

    </div>

</div>

@include('partials.sidebargesteventos')

<div class="main-content">

    <fieldset
        style="
            border-top:1px solid blue;
            border-bottom:1px solid blue;
            border-left:none;
            border-right:none;
        ">

        <legend style="text-align:center">

            <h4 style="color:blue">
                EDITER EVENEMENT
            </h4>

        </legend>

        <div class="container">

            <div style="text-align:center;">

                <img
                    src="{{ asset('img/modif01.png') }}"
                    alt="Modifier"
                    style="height:50px;">

            </div>

            <br>

            @if(session('success'))
                <div class="toast">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())

                <div class="error-messages">

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                action="{{ route('events.update', ['event'=>$event->id]) }}"
                method="POST">

                @csrf
                @method('PUT')

                <table class="permission-table">

                    <thead>

                        <tr>
                            <th>ATTRIBUT</th>
                            <th>VALEUR</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                <strong>Type</strong>
                            </td>

                            <td>

                                <select
                                    name="type"
                                    id="type"
                                    required>

                                    <option value="">
                                        -- Sélectionner un type --
                                    </option>

                                    <option
                                        value="Cours"
                                        {{ old('type',$event->type) == 'Cours' ? 'selected' : '' }}>
                                        Cours
                                    </option>

                                    <option
                                        value="Seminaire"
                                        {{ old('type',$event->type) == 'Seminaire' ? 'selected' : '' }}>
                                        Seminaire
                                    </option>

                                    <option
                                        value="Workshop"
                                        {{ old('type',$event->type) == 'Workshop' ? 'selected' : '' }}>
                                        Workshop
                                    </option>

                                    <option
                                        value="Autres"
                                        {{ old('type',$event->type) == 'Autres' ? 'selected' : '' }}>
                                        Autres
                                    </option>

                                </select>

                            </td>

                        </tr>

                    </tbody>

                </table>

                <br>

                <table
                    class="permission-table"
                    id="cours-fields">

                    <tbody>

                        <tr>

                            <td width="30%">
                                <strong>Classe</strong>
                            </td>

                            <td>

                                <select
                                    name="classe_id"
                                    id="classe_id">

                                    <option value="">
                                        -- Sélectionner une classe --
                                    </option>

                                    @foreach($classes as $classe)

                                        <option
                                            value="{{ $classe->id }}"
                                            {{ old('classe_id',$event->classe_id) == $classe->id ? 'selected' : '' }}>

                                            {{ $classe->code }}

                                        </option>

                                    @endforeach

                                </select>

                            </td>

                        </tr>

                        <tr>

                            <td>
                                <strong>Matière</strong>
                            </td>

                            <td>

                                <select
                                    name="matiere_id"
                                    id="matiere_id">

                                    <option value="">
                                        -- Sélectionner une matière --
                                    </option>

                                    @foreach($matieres as $matiere)

                                        <option
                                            value="{{ $matiere->id }}"
                                            {{ old('matiere_id',$event->matiere_id) == $matiere->id ? 'selected' : '' }}>

                                            {{ $matiere->name }}
                                            ({{ $matiere->level }})

                                        </option>

                                    @endforeach

                                </select>

                            </td>

                        </tr>

                        <tr>

                            <td>
                                <strong>Professeur</strong>
                            </td>

                            <td>

                                <select
                                    name="professor_id"
                                    id="professor_id">

                                    <option value="">
                                        -- Sélectionner un professeur --
                                    </option>

                                    @foreach($professors as $professor)

                                        <option
                                            value="{{ $professor->id }}"
                                            {{ old('professor_id',$event->professor_id) == $professor->id ? 'selected' : '' }}>

                                            {{ $professor->firstname }}
                                            {{ $professor->lastname }}

                                        </option>

                                    @endforeach

                                </select>

                            </td>

                        </tr>

                                                </tr>

                    </tbody>

                </table>

                {{-- SEMINAIRE / WORKSHOP / AUTRES --}}

                <table
                    class="permission-table"
                    id="other-fields">

                    <tbody>

                        <tr id="name-row">

                            <td width="30%">
                                <strong>Nom</strong>
                            </td>

                            <td>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name', $event->name ?? '') }}">

                            </td>

                        </tr>

                        <tr id="author-row">

                            <td>
                                <strong>Auteur</strong>
                            </td>

                            <td>

                                <input
                                    type="text"
                                    name="author"
                                    id="author"
                                    value="{{ old('author', $event->author ?? '') }}">

                            </td>

                        </tr>

                        <tr id="description-row">

                            <td>
                                <strong>Description</strong>
                            </td>

                            <td>

                                <textarea
                                    name="description"
                                    id="description"
                                    rows="5">{{ old('description', $event->description ?? '') }}</textarea>

                            </td>

                        </tr>

                    </tbody>

                </table>

                <table class="permission-table">

                    <tbody>

                        <tr>

                            <td colspan="2">

                                <div class="btn-group-center">

                                    <button
                                        type="reset"
                                        class="action-btn btn-cancel">

                                        Annuler

                                    </button>

                                    <button
                                        type="submit"
                                        class="action-btn btn-submit">

                                        Actualiser

                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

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

    if(sidebar){
        sidebar.classList.toggle("open");
    }

    if(overlay){
        overlay.classList.toggle("active");
    }
}

document.addEventListener("click", function(event){

    const sidebar =
        document.getElementById("sidebar");

    const toggleBtn =
        document.querySelector(".menu-toggle");

    if(
        sidebar &&
        toggleBtn &&
        !sidebar.contains(event.target) &&
        !toggleBtn.contains(event.target)
    ){

        sidebar.classList.remove("open");

        const overlay =
            document.getElementById("overlay");

        if(overlay){
            overlay.classList.remove("active");
        }
    }

});

function toggleSubmenu(element,event){

    if(event){
        event.preventDefault();
    }

    element.classList.toggle("open");

    const submenu =
        element.nextElementSibling;

    if(submenu){

        submenu.style.display =
            submenu.style.display === "flex"
            ? "none"
            : "flex";

        submenu.style.flexDirection =
            "column";
    }
}

document.addEventListener('DOMContentLoaded', function(){

    const typeSelect =
        document.getElementById('type');

    const coursFields =
        document.getElementById('cours-fields');

    const otherFields =
        document.getElementById('other-fields');

    const classeSelect =
        document.getElementById('classe_id');

    const matiereSelect =
        document.getElementById('matiere_id');

    function updateFields(){

        if(typeSelect.value === 'Cours'){

            coursFields.style.display =
                'table';

            otherFields.style.display =
                'none';

        }else if(
            typeSelect.value === 'Seminaire' ||
            typeSelect.value === 'Workshop' ||
            typeSelect.value === 'Autres'
        ){

            coursFields.style.display =
                'none';

            otherFields.style.display =
                'table';

        }else{

            coursFields.style.display =
                'none';

            otherFields.style.display =
                'none';
        }
    }

    typeSelect.addEventListener(
        'change',
        updateFields
    );

    updateFields();

    if(classeSelect){

        classeSelect.addEventListener(
            'change',
            function(){

                const classeId =
                    this.value;

                matiereSelect.innerHTML =
                    '<option value="">-- Sélectionner une matière --</option>';

                if(!classeId){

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

                        option.value =
                            matiere.id;

                        option.textContent =
                            matiere.name;

                        matiereSelect.appendChild(option);

                    });

                    matiereSelect.disabled =
                        false;

                })

                .catch(error => {

                    console.error(
                        'Erreur chargement matières',
                        error
                    );

                });

            }
        );
    }

});

</script>

</body>
</html>