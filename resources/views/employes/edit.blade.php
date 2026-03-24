@extends('adminlte::page')

@section('title', 'Modifier un employé')

@section('content_header')
    <h1>Modifier un employé</h1>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-11 mx-auto">
            <div class="card my-5">
                <div class="card-header">
                    <h3 class="card-title">Modifier l'employé</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('employes.update', $employe->registration_number) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="fullname">Nom complet :</label>
                            <input type="text" id="fullname" name="fullname" class="form-control" value="{{ old('fullname', $employe->fullname) }}" placeholder="Entrez le nom complet" required >
                            @error('fullname')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="registration_number">Numéro d'inscription :</label>
                            <input type="number" id="registration_number" name="registration_number" class="form-control" value="{{ old('registration_number', $employe->registration_number) }}" placeholder="Entrez le numéro d'inscription" required >
                            @error('registration_number')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="depart">Département :</label>
                            <input type="text" id="depart" name="depart" class="form-control" value="{{ old('depart', $employe->depart) }}" placeholder="Entrez le département" required >
                            @error('depart')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="hire_date">Date d'embauche :</label>
                            <input type="date" id="hire_date" name="hire_date" class="form-control" value="{{ old('hire_date', $employe->hire_date) }}" placeholder="Sélectionnez la date d'embauche" required >
                            @error('hire_date')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone">Téléphone :</label>
                            <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $employe->phone) }}" placeholder="Entrez le numéro de téléphone" required >
                            @error('phone')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="address">Adresse :</label>
                            <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $employe->address) }}" placeholder="Entrez l'adresse" required >
                            @error('address')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="city">Ville :</label>
                            <input type="text" id="city" name="city" class="form-control" value="{{ old('city', $employe->city) }}" placeholder="Entrez la ville" required >
                            @error('city')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="salaire">Salaire :</label>
                            <input type="number" id="salaire" step="0.01" name="salaire" class="form-control" value="{{ old('salaire', $employe->salaire) }}" placeholder="Entrez le salaire" required >
                            @error('salaire')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Mettre à jour</button>
                        <a href="{{ route('employes.index') }}" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
