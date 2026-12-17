<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSM-SmartSchool</title>

    <link rel="stylesheet" href="{{ asset('css/styledroit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>
        .permission-table input,
        .permission-table select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn-group-center {
            text-align: center;
            margin-top: 10px;
        }

        .action-btn {
            padding: 8px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit {
            background-color: #1c359d;
            color: white;
        }

        .btn-submit:hover {
            background-color: #142a7a;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
        }

        .error-messages {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #38a169;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
            }
        }
    </style>
</head>

<body>

<div id="overlay" class="overlay"></div>

<div class="navbar">
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
    </div>
</div>

@include('partials.sidebargesteventos')

<div class="main-content">

    <fieldset style="border-top:1px solid blue;border-bottom:1px solid blue;border-left:none;border-right:none;">
        <legend style="text-align:center">
            <h4 style="color:blue">EDITER EVENE-PROG</h4>
        </legend>

        <div class="container">

            <div style="text-align:center;">
                <img src="{{ asset('img/modif01.png') }}" alt="Modifier" style="height:50px;">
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

            <form action="{{ route('progevents.update', ['progevent' => $progevent->id]) }}" method="POST">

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
                            <td><strong>Date</strong></td>
                            <td>
                                <input
                                    type="date"
                                    name="date"
                                    value="{{ old('date', $progevent->date) }}"
                                    required>
                            </td>
                        </tr>

                         <tr>
                            <td><strong>Classe</strong></td>
                            <td>
                                <input
                                    type="classe"
                                    name="classe"
                                    value="{{ old('cla', $progevent->date) }}"
                                    required>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Jour de la semaine</strong></td>
                            <td>
                                <input
                                    type="text"
                                    name="day_of_week"
                                    id="day_of_week"
                                    value="{{ old('day_of_week', $progevent->day_of_week) }}"
                                    readonly
                                    required>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Début</strong></td>
                            <td>
                                <input
                                    type="time"
                                    name="start"
                                    value="{{ old('start', \Carbon\Carbon::parse($progevent->start)->format('H:i')) }}"
                                    required>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Fin</strong></td>
                            <td>
                                <input
                                    type="time"
                                    name="end"
                                    value="{{ old('end', \Carbon\Carbon::parse($progevent->end)->format('H:i')) }}"
                                    required>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Salle</strong></td>
                            <td>
                                <select name="sala_id" required>
                                    <option value="">
                                        -- Sélectionner la salle --
                                    </option>

                                    @foreach($salas as $sala)
                                        <option
                                            value="{{ $sala->id }}"
                                            {{ old('sala_id', $progevent->sala_id) == $sala->id ? 'selected' : '' }}>
                                            {{ $sala->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Évènement</strong></td>
                            <td>
                                <select name="event_id" required>
                                    <option value="">
                                        -- Sélectionner un évènement --
                                    </option>

                                    @foreach($events as $event)
                                        <option
                                            value="{{ $event->id }}"
                                            {{ old('event_id', $progevent->event_id) == $event->id ? 'selected' : '' }}>

                                            {{ $event->matiere->code }}
                                            -
                                            {{ $event->professor->firstname }}
                                            {{ $event->professor->lastname }}

                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>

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

    </fieldset>

</div>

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

    document.addEventListener("click", function(event) {

        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.querySelector(".menu-toggle");

        if (
            sidebar &&
            toggleBtn &&
            !sidebar.contains(event.target) &&
            !toggleBtn.contains(event.target)
        ) {

            sidebar.classList.remove("open");

            const overlay = document.getElementById("overlay");

            if (overlay) {
                overlay.classList.remove("active");
            }
        }
    });

    function toggleSubmenu(element, event) {

        if (event) {
            event.preventDefault();
        }

        element.classList.toggle("open");

        const submenu = element.nextElementSibling;

        if (submenu) {

            submenu.style.display =
                submenu.style.display === "flex"
                ? "none"
                : "flex";

            if (submenu.style.display === "flex") {
                submenu.style.flexDirection = "column";
            }
        }
    }

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const dateInput = document.querySelector('input[name="date"]');
    const dayInput = document.getElementById('day_of_week');

    function updateDayOfWeek() {

        if (!dateInput.value) {
            dayInput.value = '';
            return;
        }

        const days = [
            'Domingo',
            'Segunda-Feira',
            'Terça-Feira',
            'Quarta-Feira',
            'Quinta-Feira',
            'Sexta-Feira',
            'Sabado'
        ];

        const date = new Date(dateInput.value);
        dayInput.value = days[date.getDay()];
    }

    dateInput.addEventListener('change', updateDayOfWeek);

    updateDayOfWeek();
});
</script>
</body>
</html>