@extends('layout')

@section('title', 'Ajouter un étudiant')

@section('content')
    <h1>Ajouter un étudiant</h1>
    <form method="post" class="addForm" action="https://ismazay.azurewebsites.net/createStudent">
        @csrf
        <label for="matricule">Matricule :</label>
        <input type="text" name="id" required><br>

        <label for="nom">Nom :</label>
        <input type="text" name="last_name" required><br>

        <label for="prenom">Prénom :</label>
        <input type="text" name="first_name" required><br>

        <button type="submit">Ajouter</button>
    </form>
@endsection
