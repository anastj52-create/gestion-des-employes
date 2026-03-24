@extends('adminlte::page')

@section('title', 'Attestation de Congé')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h2 class="text-center">ATTESTATION DE CONGÉ</h2>
            <p>Nous, soussignés, certifions que :</p>
            <p><strong>Nom :</strong> {{ $employe->fullname }}</p>
            <p><strong>Numéro d'enregistrement :</strong> {{ $employe->registration_number }}</p>
            <p><strong>Département :</strong> {{ $employe->depart }}</p>
            <p><strong>Date de début du congé :</strong> 
                {{ \Carbon\Carbon::parse($employe->leave_start_date)->format('d/m/Y') }}
            </p>
            <p><strong>Date de fin du congé :</strong> 
                {{ \Carbon\Carbon::parse($employe->leave_start_date)->addMonth()->format('d/m/Y') }}
            </p>
            <p><strong>Durée du congé :</strong> 1 mois</p>
            <p>La présente attestation est délivrée à {{ $employe->fullname }} afin de justifier de son absence durant la période de congé précisée ci-dessus, qui s'étend sur un mois, du {{ \Carbon\Carbon::parse($employe->leave_start_date)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($employe->leave_start_date)->addMonth()->format('d/m/Y') }}.</p>
            <p>Ce congé a été accordé conformément aux règles internes de notre entreprise, dans le respect des droits de l'employé et en conformité avec la législation en vigueur. Il peut être utilisé par l'employé pour toute procédure nécessitant une justification officielle de son absence, comme la demande de remboursement de frais médicaux, l'obtention de crédits, ou d'autres démarches administratives nécessitant la preuve de son statut d'employé et de son absence temporaire.</p>
            <p>Cette attestation est délivrée pour servir et valoir ce que de droit, et pour garantir que l'employé est en règle avec ses droits en matière de congé et d'absence professionnelle.</p>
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
