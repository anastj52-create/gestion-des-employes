@extends('adminlte::page')

@section('title', 'Détails de l\'employé')

@section('content_header')
    <h1>Détails de l'employé</h1>
@endsection

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informations sur l'employé</h3>
                <div class="card-tools">
                    <a href="{{ route('employes.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Numéro d'enregistrement :</th>
                        <td>{{ $employe->registration_number }}</td>
                    </tr>
                    <tr>
                        <th>Nom complet :</th>
                        <td>{{ $employe->fullname }}</td>
                    </tr>
                    <tr>
                        <th>Département :</th>
                        <td>{{ $employe->depart }}</td>
                    </tr>
                    <tr>
                        <th>Date d'embauche :</th>
                        <td>{{ \Carbon\Carbon::parse($employe->hire_date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Téléphone :</th>
                        <td>{{ $employe->phone }}</td>
                    </tr>
                    <tr>
                        <th>Ville :</th>
                        <td>{{ $employe->city }}</td>
                    </tr>
                    <tr>
                        <th>Adresse :</th>
                        <td>{{ $employe->address }}</td>
                    </tr>
                    <tr>
                        <th>Salaire :</th>
                        <td>{{ number_format($employe->salaire, 2) }} DH</td>
                    </tr>
                    <tr>
                        <th>Date de création :</th>
                        <td>{{ \Carbon\Carbon::parse($employe->created_at)->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <div>
                    <a href="{{ route('employes.edit', $employe->registration_number) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>

                    <form action="{{ route('employes.destroy', $employe->registration_number) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger" onclick="confirmDelete(this)">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>

                <div>
                    <a href="{{ route('vacantion',$employe->registration_number) }}" class="btn btn-primary">
                        <i class="fas fa-plane"></i> Demande de congé
                    </a>

                    <a href="{{ route('certificate',$employe->registration_number) }}" class="btn btn-success">
                        <i class="fas fa-file-alt"></i> Attestation de travail
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    function confirmDelete(button) {
        Swal.fire({
            title: "Es-tu sûr ?",
            text: "Cette action est irréversible !",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Oui, supprimer",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
</script>

@if (session()->has('success'))
    <script>
        Swal.fire({
            position: "top-end",
            icon: "success",
            title: "{{ session()->get('success') }}",
            showConfirmButton: false,
            timer: 2500
        });
    </script>
@endif
@endsection
