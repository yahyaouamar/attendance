<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'first_name',
        'last_name',
    ];

    public static function getAll()
    {
        $result = DB::select("SELECT * FROM students");
        return $result;
    }

    public static function find($id)
    {
        $result = DB::select("SELECT * FROM students WHERE id = ?", [$id]);
        return $result;
    }

    public static function create($id, $first_name, $last_name)
    {
        DB::insert("INSERT INTO students (id, first_name, last_name) VALUES (?, ?, ?)", [$id, $first_name, $last_name]);
    }

    public static function deleteStu($id)
    {
        DB::delete("DELETE FROM students WHERE id = ?", [$id]);
    }

    public static function updateLast($id, $last_name)
    {
        DB::update("UPDATE students SET last_name = ? WHERE id = ?", [$last_name, $id]);
    }

    public static function present($students, $sceance)
    {
        $existSceance = DB::select("SELECT scéance FROM presents WHERE scéance = ?", [$sceance]);

        if ($students === null || empty($students)) {
            throw new Exception("Il faut sélectionner des élèves");
        }

        if (count($existSceance) === 0) {
            foreach ($students as $student) {
                DB::insert("INSERT INTO presents (student_id, scéance) VALUES (?, ?)", [$student, $sceance]);
            }
        } else {
            throw new Exception("Cette scéance existe déjà");
        }
    }

    public static function notPresent($id)
    {
        DB::delete("DELETE FROM presents WHERE student_id = ?", [$id]);
    }

    public static function findPresent($id)
    {
        $result = DB::select("SELECT * FROM presents P JOIN students S ON P.student_id = S.id WHERE student_id = ?", [$id]);
        return $result;
    }

    public static function getAllPresent($sceance)
    {
        $result = DB::select("SELECT * FROM presents P JOIN students S ON P.student_id = S.id WHERE scéance = ?", [$sceance]);
        return $result;
    }

    public static function getPresents()
    {
        $result = DB::select("SELECT * FROM presents ORDER BY scéance");
        return $result;
    }
}
