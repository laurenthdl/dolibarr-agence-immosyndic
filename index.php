<?php
declare(strict_types=1);

require_once __DIR__ . '/../../main.inc.php';
require_once __DIR__ . '/class/immocsyndic.class.php';

$langs->load("immosyndic@immosyndic");
$action = GETPOST('action', 'aZ09');
$id = GETPOST('id', 'int');

if ($action === 'delete' && $id > 0) {
    $object = new ImmoSyndic($db);
    if ($object->fetch($id) > 0) {
        $object->delete($user);
        setEventMessages($langs->trans('SyndicDeleted'), null, 'mesgs');
    }
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

llxHeader('', $langs->trans('Syndic'));
print load_fiche_titre($langs->trans('Syndic'), '', 'company.png');
print '<div class="tabsAction"><a class="butAction" href="card.php?action=create">' . $langs->trans('NewBuilding') . '</a></div><br>';

$sql = "SELECT rowid, ref, label, adresse, nb_lots, tantieme_total, tms FROM " . $db->prefix() . "immo_syndic ORDER BY date_creation DESC";
$resql = $db->query($sql);

print '<table class="noborder centpercent liste"><tr class="liste_titre">';
print '<th>' . $langs->trans('Ref') . '</th>';
print '<th>' . $langs->trans('Label') . '</th>';
print '<th>' . $langs->trans('Adresse') . '</th>';
print '<th class="center">' . $langs->trans('NbLots') . '</th>';
print '<th class="center">' . $langs->trans('TantiemeTotal') . '</th>';
print '<th class="center">' . $langs->trans('Actions') . '</th>';
print '</tr>';

if ($resql) {
    while ($obj = $db->fetch_object($resql)) {
        print '<tr class="oddeven">';
        print '<td><a href="card.php?id=' . $obj->rowid . '">' . $obj->ref . '</a></td>';
        print '<td>' . dol_escape_htmltag($obj->label) . '</td>';
        print '<td>' . dol_escape_htmltag($obj->adresse) . '</td>';
        print '<td class="center">' . ((int)$obj->nb_lots) . '</td>';
        print '<td class="center">' . ((int)$obj->tantieme_total) . '</td>';
        print '<td class="center">';
        print '<a href="card.php?action=edit&id=' . $obj->rowid . '">' . img_edit() . '</a> ';
        print '<a href="' . $_SERVER["PHP_SELF"] . '?action=delete&id=' . $obj->rowid . '&token=' . newToken() . '" onclick="return confirm(\'' . $langs->trans('ConfirmDelete') . '?\')">' . img_delete() . '</a>';
        print '</td></tr>';
    }
}

print '</table>';
llxFooter();
