<?php


namespace Tests\Unit;

use App\Entity\Hunt;
use App\Entity\Puzzle;
use Tests\Support\UnitTester;

class HuntTest extends \Codeception\Test\Unit
{

    protected UnitTester $tester;

    protected function _before()
    {
    }

    // tests
    public function testAddDuplicatedElementsToHunt() //Vérifie la logique mise en place pour qu'une hunt ne puisse pas avoir deux fois la même chasse/participation/TeamPlayer
    {
        $hunt = new Hunt();
        $puzzle = new Puzzle();

        $hunt -> addPuzzle($puzzle); //On ajoute une première fois le puzzle.
        $hunt -> addPuzzle($puzzle); //On tente de le rajouter une deuxième fois

        $this->assertEquals(1,$hunt->getPuzzles()->count(), "Une chasse ne peut pas contenir deux fois le même puzzle."); //On vérifie qu'un seul puzzle a été ajouté
    }

    public function testRemovePuzzleNotInHunt() //Test essayant d'enlever un puzzle à une chasse qui ne le contient pas.
    {
        $hunt = new Hunt();
        $puzzle = new Puzzle();

        $hunt->removePuzzle($puzzle);
        $this->assertEquals(0,$hunt->getPuzzles()->count());
        $this->assertNull($puzzle->getHunt());
    }

    public function testRemovePuzzleInHunt()
    {
        $hunt = new Hunt();
        $puzzle = new Puzzle();

        $hunt->addPuzzle($puzzle); //On ajoute un puzzle dans la chasse.

        $this->assertEquals(1,$hunt->getPuzzles()->count(),"Le puzzle a bien été ajouté à la chasse.");

        $hunt->removePuzzle($puzzle); //On enlève le puzzle précédemment ajouté.

        $this->assertEquals(0,$hunt->getPuzzles()->count(), "Le puzzle à été enlevé de la chasse.");
    }

    /* Imaginons que seule l'entité Hunt existe. Le reste de l'application est inaccessible.
    Quelles sont les règles métiers internes de l'entité Hunt ?

    Contrainte d'unicité sur les puzzles d'une chasse. une chasse ne peut pas avoir deux fois le même puzzle.

    Pour pouvoir enlever un puzzle, on veut que ce dernier soit dans la chasse.

    Pareil pour les TeamPlayer et les participations

    Les collections puzzles, teamplayers et participations sont correctement initialisées.
    */
}
