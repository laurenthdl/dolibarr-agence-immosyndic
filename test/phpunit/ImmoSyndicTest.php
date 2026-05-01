<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../../class/immocsyndic.class.php';

class ImmoSyndicTest extends PHPUnit\Framework\TestCase
{
    protected DoliDB $db;
    protected User $user;

    protected function setUp(): void
    {
        $this->db = new DoliDB();
        $this->user = new User();
    }

    /** @test */
    public function syndicClassShouldExist(): void
    {
        $this->assertTrue(class_exists('ImmoSyndic'));
    }

    /** @test */
    public function lotShouldCalculateShareCorrectly(): void
    {
        $lot = new ImmoSyndicLot($this->db);
        $lot->tantieme = 150;
        $lot->rowid = 1;

        $share = $lot->calculateShare(1000.0, 1000);

        $this->assertEquals(150.0, $share);
    }

    /** @test */
    public function chargeShouldBeDistributedByTantieme(): void
    {
        $syndic = new ImmoSyndic($this->db);

        $lot1 = new ImmoSyndicLot($this->db);
        $lot1->rowid = 1;
        $lot1->tantieme = 300;

        $lot2 = new ImmoSyndicLot($this->db);
        $lot2->rowid = 2;
        $lot2->tantieme = 700;

        $repartition = $syndic->repartitionCharges(1000.0, [$lot1, $lot2]);

        $this->assertEquals(300.0, $repartition[1]);
    }

    /** @test */
    public function chargeShouldBeDistributedByTantiemeForSecondLot(): void
    {
        $syndic = new ImmoSyndic($this->db);

        $lot1 = new ImmoSyndicLot($this->db);
        $lot1->rowid = 1;
        $lot1->tantieme = 300;

        $lot2 = new ImmoSyndicLot($this->db);
        $lot2->rowid = 2;
        $lot2->tantieme = 700;

        $repartition = $syndic->repartitionCharges(1000.0, [$lot1, $lot2]);

        $this->assertEquals(700.0, $repartition[2]);
    }

    /** @test */
    public function paiementClassShouldExist(): void
    {
        $this->assertTrue(class_exists('ImmoSyndicPaiement'));
    }

    /** @test */
    public function numRefShouldMatchSydFormat(): void
    {
        $syndic = new ImmoSyndic($this->db);
        $ref = $syndic->getNextNumRef();

        $this->assertMatchesRegularExpression('/^SYD-\d{4}-\d{4}$/', $ref);
    }
}
