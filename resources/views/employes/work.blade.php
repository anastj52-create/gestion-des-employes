@extends('adminlte::page')

@section('title', 'Certificat de Travail')

@section('content')
<div class="container mt-5">
    
    <div class="card">
        <div class="card-body">
            <h2 class="text-center">CERTIFICAT DE TRAVAIL</h2>
            <p>Nous, soussignés, certifions que :</p>
            <p><strong>Nom :</strong> {{ $employe->fullname }}</p>
            <p><strong>Numéro d'enregistrement :</strong> {{ $employe->registration_number }}</p>
            <p><strong>Département :</strong> {{ $employe->depart }}</p>
            <p><strong>Date d'embauche :</strong> {{ \Carbon\Carbon::parse($employe->hire_date)->format('d/m/Y') }}</p>
            <p><strong>Date de fin (si applicable) :</strong> {{ $employe->end_date ? \Carbon\Carbon::parse($employe->end_date)->format('d/m/Y') : 'Toujours en poste' }}</p>
            <p><strong>Salaire :</strong> {{ number_format($employe->salaire, 2, ',', ' ') }} DH</p>
            <p>Durant son emploi, {{ $employe->fullname }} a fait preuve de professionnalisme, de sérieux et de rigueur dans l'exercice de ses fonctions.</p>
            <p>Le présent certificat est délivré pour servir et valoir ce que de droit. Il atteste de la véracité des informations relatives à l'emploi de {{ $employe->fullname }} au sein de notre entreprise.</p>
            <p>Ce certificat peut être utilisé pour justifier de son expérience professionnelle, de ses compétences, ainsi que de son ancienneté et de son salaire en cas de besoin.</p>
            <p>Il peut également servir à toute autre fin légale ou administrative, notamment dans le cadre de démarches pour l'obtention de crédits, de visas, ou pour toute autre procédure nécessitant la preuve de son emploi dans notre organisation.</p>
            <br>
            <p class="text-left"><strong>Fait à</strong> {{ $employe->city }}, le {{ now()->format('d/m/Y') }}</p>
            <br>
            <p class="text-left"><strong>Signature :</strong></p>
            <p class="text-left" style="font-family: 'Brush Script MT', cursive; font-size: 24px;">{{ env('DIRECTOR_NAME', 'Nom du Directeur') }}</p>
            <p class="text-left"><strong>Directeur / Responsable</strong></p>
            <div class="d-flex justify-content-start mt-4">
                <button class="btn btn-info" onclick="window.print()" id="printButton">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button id="printButton" class="btn btn-secondary ml-3" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i> Retour
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

<style>
    @media print {
        #printButton {
            display: none;
        }
    }
</style>
