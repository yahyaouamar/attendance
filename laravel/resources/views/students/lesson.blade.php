@extends('layout')

@section('title', 'Liste des Présences Liées à la Leçon')

@section('content')
    <h1>Liste des Présences</h1>
<table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>scéance</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($StudentsPresents as $present)
                <tr>
                <td>{{$present['scéance']}}</td>
                    <td>{{$present['student_id']}}</td>
                    
                    
                </tr>
            @endforeach
        </tbody>
    </table>


    
    <div class="home-button">
        <a href="/students" class="btn">Retour à la liste des étudiants</a>
    </div>

@endsection