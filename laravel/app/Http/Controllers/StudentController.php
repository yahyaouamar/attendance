<?php
namespace App\Http\Controllers;

use App\Models\Student;
use DateTime;
use Illuminate\Http\Request;


class StudentController extends Controller {

    public function createForm(){
        return view('students.addForm');
    }


    public function addStudent(Request $request) {
        $matricule = $request->input('matricule');
        $nom = $request->input('nom');
        $prenom = $request->input('prenom');
    
        Student::create($matricule, $nom, $prenom);
        return redirect('students');
    }
    
    public function findStudent($id) {
        $student = Student::find($id);
        dump($student);
    }

    public function getAllStudents() {
        dump(Student::getAll());
    }

    public function updateStudentLastName($id, $last_name) {
        Student::updateLast($id, $last_name);
        return redirect('students');
    }

    public function makePresent($id) {
        Student::present($id);
        return redirect('getAllPresent');
    }

    public function notPresentAny($id) {
        Student::notPresent($id);
        return redirect('getAllPresent');
    }

    public function getAllPresentStudents() {
        $students = Student::orderBy('id')->get();
        $date = new DateTime();
        $time = $date->format('d-m-Y H:i');
        $message = session('error');
        session(['error' => ""]);
        return view('students.presences', compact('students', 'time', 'message'));
    }

    public function getPresentStudents($sceance) {
        dump(Student::getAllPresent($sceance));
    }

    public function listStudents(){
        $students = Student::orderBy('id')->get();
        session(['error' => ""]);
        return view('students.index', compact('students'));
    }


    //POST

    public function createStudentPOST(Request $request) {
        $id = $request->input('id');
        $first_name = $request->input('first_name');
        $last_name = $request->input('last_name');
        $student = Student::create($id, $first_name, $last_name);
        return redirect('students');
    }

    public function deleteStudentPOST(Request $request) {
        $id = $request->input('id');
        Student::deleteStu($id);
        return redirect('students');
    }

    public function prendrePrecense(Request $request) {
        $presents = $request->input('presents');
        $sceance = $request->input('titre');
        try {
            Student::present($presents, $sceance);
            $StudentsPresents = Student::getAllPresent($sceance);
            return view('students.lesson', compact('StudentsPresents'));
        } catch( \Exception $e) {
            $message = $e->getMessage();
            session(['error' => $message]);
            return redirect('present');
        }
        return redirect('students');

    }

    public function getPresence(){
            $StudentsPresents = Student::getPresents();
            return view('students.lesson', compact('StudentsPresents'));
    }
}