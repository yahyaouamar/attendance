<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class crudTest extends TestCase{


    /**
     * Test if the page load.
     */
    public function test_liste_des_étudiants(): void {

        $response = $this->get('/students');

        $response->assertStatus(200);
        $response->assertSee("Liste des étudiants");
    }

    /**
     * Test if the students load.
     */
    public function test_liste_des_étudiants_un_étudiant(): void {
        $this->get('/create/58143/Ozkara/Zeki');

        $response = $this->get('/students');

        $response->assertStatus(200);
        $response->assertSee("OZKARA");
    }

    public function test_add_student(): void {
        $data = [
            'id' => 12345,
            'first_name' => 'Bob',
            'last_name' => 'Bricoleur',
        ];

        $response = $this->get('/create/12345/Bob/Bricoleur');

        $response->assertStatus(302);
        $this->assertDatabaseHas('students', $data);
    }

    public function test_delete_student(): void {

        $data = [
            'id' => 12345,
            'first_name' => 'Bob',
            'last_name' => 'Bricoleur',
        ];

        $response = $this->get('/delete/12345');

        $response->assertStatus(302);
        $this->assertDatabaseMissing('students', $data);
    }

    
}
