@extends('layout')

@section('title', 'Présences détudiants')

@section('content')
    <h1>Liste des étudiants</h1>
    <form method="post" action="{{route('presences')}}">
    @csrf
    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Présent</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->last_name }}</td>
                    <td>{{ $student->first_name }}</td>
                    <td>
                        <input type="checkbox" name="presents[]" value="{{ $student->id }}">
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <input type="text" name="titre" value="{{$time}}">
    <button type="submit">Enregistrer une scéance</button><br><br>
    <span id="error">{{$message}}</span>
</form>    
@endsection
