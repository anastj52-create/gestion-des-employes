@extends('layouts.app')

@section('title')
Welcome | Employes
@endsection

@section('content')
<div class="container">
    <div class="row my-5">
        <div class="col-md-6 mx-auto">
            <div class="card shadow-sm rounded">
                <div class="card-header bg-light">
                    <h3 class="p-2 text-center">Bienvenue 😊</h3>
                </div>
                <div class="card-body text-center">
                    <p class="lead">Nous sommes heureux de vous avoir parmi nous !</p>
                    
                    @guest
                    <a href="{{ url('/login') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                    @endguest
                    
                    @auth
                    <a href="{{ url('admin/home') }}" class="btn btn-primary btn-lg mt-3">
                        <i class="fas fa-home"></i> Accueil
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
