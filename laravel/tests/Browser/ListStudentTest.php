<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Link;
use Tests\DuskTestCase;

class ListStudentTest extends DuskTestCase {


    /**
     * A Dusk test example.
     */
    public function testListEtudiant(): void {
        $this->browse(function (Browser $browser) {
            $browser->visit('/students')
                    ->assertSee('OZKARA');
        });
    }
}
