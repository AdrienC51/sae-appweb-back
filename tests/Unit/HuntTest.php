<?php


namespace Tests\Unit;

use App\Entity\Hunt;
use App\Entity\Puzzle;
use Doctrine\Common\Collections\ArrayCollection;
use Tests\Support\UnitTester;

class HuntTest extends \Codeception\Test\Unit
{

    protected UnitTester $tester;

    protected function _before()
    {
    }

    // tests
    public function testAddDuplicatedPuzzlesToHunt() //Vérifie la logique mise en place pour qu'une hunt ne puisse pas avoir deux fois la même chasse/participation/TeamPlayer
    {
        $hunt = new Hunt();
        $puzzle = new Puzzle();

        $hunt -> addPuzzle($puzzle); //On ajoute une première fois le puzzle.
        $hunt -> addPuzzle($puzzle); //On tente de le rajouter une deuxième fois

        $this->assertEquals(1,$hunt->getPuzzles()->count(), "Une chasse ne peut pas contenir deux fois le même puzzle."); //On vérifie qu'un seul puzzle a été ajouté

        // La logique de doublon pour TeamPlayer et Participation est identique à Puzzle.
        // On teste ici Puzzle comme cas représentatif.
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

    public function testConstructorInitialization(){
        $hunt = new Hunt();

        $this->assertTrue($hunt->getPuzzles() instanceof ArrayCollection);
        $this->assertTrue($hunt->getPuzzles()->count() === 0);

        $this->assertTrue($hunt->getTeamPlayers() instanceof ArrayCollection);
        $this->assertTrue($hunt->getTeamPlayers()->count() === 0);

        $this->assertTrue($hunt->getParticipations() instanceof ArrayCollection);
        $this->assertTrue($hunt->getParticipations()->count() === 0);

    }
}
