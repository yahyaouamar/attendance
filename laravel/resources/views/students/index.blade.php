@extends('layout')

@section('title', 'Liste des étudiants')

@section('content')
    <h1>Liste des étudiants</h1>
    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->last_name }}</td>
                    <td>{{ $student->first_name }}</td>
                    <td>
                        <form method="post" action="https://ismazay.azurewebsites.net/deleteStudent">
                            @csrf
                            <button type="submit" name="id" value="{{ $student->id }}" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="home-button">
        <a href="/create" class="btn">Ajouter un étudiant</a>
    </div>

    <div class="home-button">
        <a href="/present" class="btn">Prendre les présences</a>
    </div>

    <div class="home-button">
        <a href="/presence" class="btn">voir les scéance</a>
    </div>

    
@endsection
