<?php
declare(strict_types=1);

if (!class_exists('CommonObject')) {
    require_once DOL_DOCUMENT_ROOT . '/core/class/commonobject.class.php';
}

class ImmoSyndic extends CommonObject
{
    public $rowid;
    public $ref;
    public $label;
    public $entity;
    public $adresse;
    public $nb_lots;
    public $tantieme_total;
    public $fk_user_creat;
    public $date_creation;
    public $tms;
    public $status;
    public $table_element = 'immo_syndic';
    public $element = 'immosyndic';

    protected $fields = array(
        'rowid' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 10, 'notnull' => 1),
        'ref' => array('type' => 'varchar(30)', 'label' => 'Ref', 'enabled' => 1, 'visible' => 1, 'position' => 20, 'notnull' => 1),
        'label' => array('type' => 'varchar(255)', 'label' => 'Label', 'enabled' => 1, 'visible' => 1, 'position' => 30),
        'entity' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 40, 'default' => 1),
        'adresse' => array('type' => 'text', 'label' => 'Adresse', 'enabled' => 1, 'visible' => 1, 'position' => 50),
        'nb_lots' => array('type' => 'integer', 'label' => 'NbLots', 'enabled' => 1, 'visible' => 1, 'position' => 60, 'default' => 0),
        'tantieme_total' => array('type' => 'integer', 'label' => 'TantiemeTotal', 'enabled' => 1, 'visible' => 1, 'position' => 70, 'default' => 1000),
        'fk_user_creat' => array('type' => 'integer', 'label' => 'Auteur', 'enabled' => 1, 'visible' => -2, 'position' => 510),
        'date_creation' => array('type' => 'datetime', 'enabled' => 1, 'visible' => -2, 'position' => 520),
        'tms' => array('type' => 'timestamp', 'enabled' => 1, 'visible' => -2, 'position' => 530),
    );

    public function __construct(DoliDB $db)
    {
        $this->db = $db;
    }

    public function create(User $user, $notrigger = false): int
    {
        $this->ref = $this->getNextNumRef();
        return $this->createCommon($user, $notrigger);
    }

    public function fetch($id, $ref = ''): int
    {
        return $this->fetchCommon($id, $ref);
    }

    public function update(User $user, $notrigger = false): int
    {
        return $this->updateCommon($user, $notrigger);
    }

    public function delete(User $user, $notrigger = false): int
    {
        return $this->deleteCommon($user, $notrigger);
    }

    public function getNextNumRef(): string
    {
        $prefix = 'SYD-' . date('Y') . '-';
        $sql = "SELECT MAX(CAST(SUBSTRING(ref FROM 'SYD-[0-9]{4}-([0-9]+)') AS INTEGER)) as maxref FROM " . $this->db->prefix() . $this->table_element . " WHERE ref LIKE '" . $prefix . "%'";
        $resql = $this->db->query($sql);
        $num = ($resql && ($obj = $this->db->fetch_object($resql))) ? ((int)$obj->maxref + 1) : 1;
        return $prefix . str_pad((string)$num, 4, '0', STR_PAD_LEFT);
    }

    public function repartitionCharges(float $montantTotal, array $lots): array
    {
        $tantiemeTotal = 0;
        foreach ($lots as $lot) {
            $tantiemeTotal += ($lot->tantieme ?? 0);
        }

        if ($tantiemeTotal === 0) {
            return [];
        }

        $repartition = [];
        foreach ($lots as $lot) {
            $tantieme = $lot->tantieme ?? 0;
            $repartition[$lot->rowid] = round($montantTotal * $tantieme / $tantiemeTotal, 2);
        }

        return $repartition;
    }
}


class ImmoSyndicLot extends CommonObject
{
    public $rowid;
    public $ref;
    public $label;
    public $entity;
    public $fk_syndic;
    public $fk_bail;
    public $tantieme;
    public $surface;
    public $fk_user_creat;
    public $fk_user_modif;
    public $tms;
    public $table_element = 'immo_syndic_lot';
    public $element = 'immosyndic_lot';

    protected $fields = array(
        'rowid' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 10, 'notnull' => 1),
        'ref' => array('type' => 'varchar(30)', 'label' => 'Ref', 'enabled' => 1, 'visible' => 1, 'position' => 20, 'notnull' => 1),
        'label' => array('type' => 'varchar(255)', 'label' => 'Label', 'enabled' => 1, 'visible' => 1, 'position' => 30),
        'entity' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 40, 'default' => 1),
        'fk_syndic' => array('type' => 'integer', 'label' => 'Syndic', 'enabled' => 1, 'visible' => 1, 'position' => 50, 'notnull' => 1),
        'fk_bail' => array('type' => 'integer', 'label' => 'Bail', 'enabled' => 1, 'visible' => 1, 'position' => 55),
        'tantieme' => array('type' => 'integer', 'label' => 'Tantieme', 'enabled' => 1, 'visible' => 1, 'position' => 60, 'default' => 100),
        'surface' => array('type' => 'real', 'label' => 'Surface', 'enabled' => 1, 'visible' => 1, 'position' => 70),
        'fk_user_creat' => array('type' => 'integer', 'label' => 'Auteur', 'enabled' => 1, 'visible' => -2, 'position' => 510),
        'fk_user_modif' => array('type' => 'integer', 'label' => 'ModifiePar', 'enabled' => 1, 'visible' => -2, 'position' => 520),
        'tms' => array('type' => 'timestamp', 'enabled' => 1, 'visible' => -2, 'position' => 530),
    );

    public function __construct(DoliDB $db)
    {
        $this->db = $db;
    }

    public function create(User $user, $notrigger = false): int
    {
        $this->ref = $this->getRefNum();
        return $this->createCommon($user, $notrigger);
    }

    public function fetch($id, $ref = ''): int
    {
        return $this->fetchCommon($id, $ref);
    }

    public function update(User $user, $notrigger = false): int
    {
        return $this->updateCommon($user, $notrigger);
    }

    public function delete(User $user, $notrigger = false): int
    {
        return $this->deleteCommon($user, $notrigger);
    }

    public function calculateShare(float $montantTotal, int $tantiemeTotal): float
    {
        if ($tantiemeTotal === 0) {
            return 0.0;
        }
        return round($montantTotal * ($this->tantieme ?? 0) / $tantiemeTotal, 2);
    }

    protected function getRefNum(): string
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(ref FROM '.*-([0-9]+)$') AS INTEGER)) as maxref FROM " . $this->db->prefix() . $this->table_element;
        $resql = $this->db->query($sql);
        $num = ($resql && ($obj = $this->db->fetch_object($resql))) ? ((int)$obj->maxref + 1) : 1;
        return 'LOT-' . str_pad((string)$num, 4, '0', STR_PAD_LEFT);
    }
}


class ImmoSyndicCharge extends CommonObject
{
    public $rowid;
    public $ref;
    public $label;
    public $entity;
    public $fk_syndic;
    public $type_charge;
    public $montant_total;
    public $date_debut;
    public $date_fin;
    public $statut;
    public $fk_user_creat;
    public $fk_user_modif;
    public $tms;
    public $date_creation;
    public $table_element = 'immo_syndic_charge';
    public $element = 'immosyndic_charge';

    protected $fields = array(
        'rowid' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 10, 'notnull' => 1),
        'ref' => array('type' => 'varchar(30)', 'label' => 'Ref', 'enabled' => 1, 'visible' => 1, 'position' => 20, 'notnull' => 1),
        'label' => array('type' => 'varchar(255)', 'label' => 'Label', 'enabled' => 1, 'visible' => 1, 'position' => 30),
        'entity' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 40, 'default' => 1),
        'fk_syndic' => array('type' => 'integer', 'label' => 'Syndic', 'enabled' => 1, 'visible' => 1, 'position' => 50, 'notnull' => 1),
        'type_charge' => array('type' => 'varchar(50)', 'label' => 'TypeCharge', 'enabled' => 1, 'visible' => 1, 'position' => 60),
        'montant_total' => array('type' => 'real', 'label' => 'MontantTotal', 'enabled' => 1, 'visible' => 1, 'position' => 70),
        'date_debut' => array('type' => 'date', 'label' => 'DateDebut', 'enabled' => 1, 'visible' => 1, 'position' => 80),
        'date_fin' => array('type' => 'date', 'label' => 'DateFin', 'enabled' => 1, 'visible' => 1, 'position' => 90),
        'statut' => array('type' => 'smallint', 'label' => 'Statut', 'enabled' => 1, 'visible' => 1, 'position' => 100, 'default' => 0),
        'fk_user_creat' => array('type' => 'integer', 'label' => 'Auteur', 'enabled' => 1, 'visible' => -2, 'position' => 510),
        'fk_user_modif' => array('type' => 'integer', 'label' => 'ModifiePar', 'enabled' => 1, 'visible' => -2, 'position' => 520),
        'tms' => array('type' => 'timestamp', 'enabled' => 1, 'visible' => -2, 'position' => 530),
        'date_creation' => array('type' => 'datetime', 'enabled' => 1, 'visible' => -2, 'position' => 540),
    );

    public function __construct(DoliDB $db)
    {
        $this->db = $db;
    }

    public function create(User $user, $notrigger = false): int
    {
        $this->ref = $this->getRefNum();
        return $this->createCommon($user, $notrigger);
    }

    public function fetch($id, $ref = ''): int
    {
        return $this->fetchCommon($id, $ref);
    }

    public function update(User $user, $notrigger = false): int
    {
        return $this->updateCommon($user, $notrigger);
    }

    public function delete(User $user, $notrigger = false): int
    {
        return $this->deleteCommon($user, $notrigger);
    }

    protected function getRefNum(): string
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(ref FROM '.*-([0-9]+)$') AS INTEGER)) as maxref FROM " . $this->db->prefix() . $this->table_element;
        $resql = $this->db->query($sql);
        $num = ($resql && ($obj = $this->db->fetch_object($resql))) ? ((int)$obj->maxref + 1) : 1;
        return 'CHG-' . str_pad((string)$num, 4, '0', STR_PAD_LEFT);
    }
}


class ImmoSyndicPaiement extends CommonObject
{
    public $rowid;
    public $fk_charge;
    public $fk_lot;
    public $montant;
    public $date_paiement;
    public $mode_paiement;
    public $statut;
    public $fk_user_creat;
    public $fk_user_modif;
    public $tms;
    public $table_element = 'immo_syndic_paiement';
    public $element = 'immosyndic_paiement';

    protected $fields = array(
        'rowid' => array('type' => 'integer', 'enabled' => 1, 'visible' => -1, 'position' => 10, 'notnull' => 1),
        'fk_charge' => array('type' => 'integer', 'label' => 'Charge', 'enabled' => 1, 'visible' => 1, 'position' => 20, 'notnull' => 1),
        'fk_lot' => array('type' => 'integer', 'label' => 'Lot', 'enabled' => 1, 'visible' => 1, 'position' => 30, 'notnull' => 1),
        'montant' => array('type' => 'real', 'label' => 'Montant', 'enabled' => 1, 'visible' => 1, 'position' => 40),
        'date_paiement' => array('type' => 'date', 'label' => 'DatePaiement', 'enabled' => 1, 'visible' => 1, 'position' => 50),
        'mode_paiement' => array('type' => 'varchar(50)', 'label' => 'ModePaiement', 'enabled' => 1, 'visible' => 1, 'position' => 60),
        'statut' => array('type' => 'smallint', 'label' => 'Statut', 'enabled' => 1, 'visible' => 1, 'position' => 70, 'default' => 0),
        'fk_user_creat' => array('type' => 'integer', 'label' => 'Auteur', 'enabled' => 1, 'visible' => -2, 'position' => 510),
        'fk_user_modif' => array('type' => 'integer', 'label' => 'ModifiePar', 'enabled' => 1, 'visible' => -2, 'position' => 520),
        'tms' => array('type' => 'timestamp', 'enabled' => 1, 'visible' => -2, 'position' => 530),
    );

    public function __construct(DoliDB $db)
    {
        $this->db = $db;
    }

    public function create(User $user, $notrigger = false): int
    {
        return $this->createCommon($user, $notrigger);
    }

    public function fetch($id, $ref = ''): int
    {
        return $this->fetchCommon($id, $ref);
    }

    public function update(User $user, $notrigger = false): int
    {
        return $this->updateCommon($user, $notrigger);
    }

    public function delete(User $user, $notrigger = false): int
    {
        return $this->deleteCommon($user, $notrigger);
    }
}
