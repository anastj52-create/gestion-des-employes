@extends('adminlte::page')
@section('plugins.Datatables', true)
@section('title', 'Les employés')

@section('content_header')
    <h1>Bienvenue {{ Auth::user()->name }}</h1>
@endsection

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Liste des employés</h3>
                <div class="card-tools">
                    <a href="{{ url('admin/employes/create') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-plus"></i> Ajouter
                    </a>
                </div>
            </div>

            <div class="card-body">
                <table id="employesTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom complet</th>
                            <th>Département</th>
                            <th>Date d'embauche</th>
                            <th>Téléphone</th>
                            <th>Ville</th>
                            <th>Salaire</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employes as $key=> $employe)
                            <tr>
                                <td>{{ $key+=1 }}</td>
                                <td>{{ $employe->fullname }}</td>
                                <td>{{ $employe->depart }}</td>
                                <td>{{ $employe->hire_date }}</td>
                                <td>{{ $employe->phone }}</td>
                                <td>{{ $employe->city }}</td>
                                <td>{{ number_format($employe->salaire, 2) }} DH</td>
                                <td>
                                    <div class="d-flex justify-content-start">
                                        <a href="{{ route('employes.show', $employe->registration_number) }}" 
                                           class="btn btn-info btn-sm mr-2" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('employes.edit', $employe->registration_number) }}" 
                                           class="btn btn-warning btn-sm mr-2" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('employes.destroy', $employe->registration_number) }}" 
                                              method="POST" style="display: inline;">
                                            @method('DELETE')
                                            @csrf
                                            <button type="button" class="btn btn-danger btn-sm" title="Supprimer" 
                                                    onclick="deleteEm(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    $(document).ready(function(){
        $("#employesTable").DataTable({
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', text: '<i class="fas fa-copy"></i> Copier' },
                { extend: 'excel', text: '<i class="fas fa-file-excel"></i> Excel' },
                { extend: 'csv', text: '<i class="fas fa-file-csv"></i> CSV' },
                { extend: 'pdf', text: '<i class="fas fa-file-pdf"></i> PDF' },
                { extend: 'print', text: '<i class="fas fa-print"></i> Imprimer' },
                { extend: 'colvis', text: '<i class="fas fa-columns"></i> Colonnes' }
            ],
            language: {
                url: "//cdn.datatables.net/plug-ins/1.11.5/i18n/French.json"
            }
        });
    });

    function deleteEm(button) {
        Swal.fire({
            title: "Es-tu sûr?",
            text: "Vous ne pourrez pas revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Oui, supprime-le !"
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
