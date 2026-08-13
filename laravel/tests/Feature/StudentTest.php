<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Student;

class StudentTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testFindStudent()
    {
        // Créez un étudiant fictif en base de données
        // $student = Student::create([
        //     'id' => 1,
        //     'first_name' => 'ibrahim',
        //     'last_name' => 'tahiri',
        // ]);
        $student = Student::create(1, 'ibrahim', 'tahiri');


        $response = $this->get('/find/1');

        $response->assertStatus(200);

        // Vérifiez que les détails de l'étudiant sont présents dans la réponse
        // $response->assertSeeText($student->first_name);
        // //see texte prend juste le texte
        // $response->assertSeeText($student->last_name);
    }


}
