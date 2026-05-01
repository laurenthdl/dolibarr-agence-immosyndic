<?php
declare(strict_types=1);

require_once __DIR__ . '/../../main.inc.php';
require_once __DIR__ . '/class/immocsyndic.class.php';

$langs->load("immosyndic@immosyndic");
$action = GETPOST('action', 'aZ09');
$id = GETPOST('id', 'int');

$object = new ImmoSyndic($db);

if ($action === 'create' && GETPOST('label', 'alpha')) {
    $object->label = GETPOST('label', 'alpha');
    $object->adresse = GETPOST('adresse', 'none');
    $object->nb_lots = (int)GETPOST('nb_lots', 'int');
    $object->tantieme_total = (int)GETPOST('tantieme_total', 'int');
    $res = $object->create($user);
    if ($res > 0) {
        setEventMessages($langs->trans('SyndicCreated') . ' : ' . $object->ref, null, 'mesgs');
        header("Location: card.php?id=" . $object->rowid);
        exit;
    }
}

if ($action === 'update' && $id > 0 && $object->fetch($id) > 0) {
    $object->label = GETPOST('label', 'alpha');
    $object->adresse = GETPOST('adresse', 'none');
    $object->nb_lots = (int)GETPOST('nb_lots', 'int');
    $object->tantieme_total = (int)GETPOST('tantieme_total', 'int');
    if ($object->update($user) > 0) {
        setEventMessages($langs->trans('SyndicUpdated'), null, 'mesgs');
        header("Location: card.php?id=" . $id);
        exit;
    }
}

if ($id > 0) {
    $object->fetch($id);
}

$title = ($action === 'create') ? $langs->trans('NewBuilding') : (($action === 'edit') ? $langs->trans('Modify') : $langs->trans('Card'));
llxHeader('', $title);
print load_fiche_titre($title, '', 'company.png');

if ($action === 'create' || $action === 'edit') {
    print '<form method="POST">';
    print '<input type="hidden" name="token" value="' . newToken() . '">';
    if ($action === 'edit') {
        print '<input type="hidden" name="id" value="' . $id . '">';
    }
    print '<input type="hidden" name="action" value="' . ($action === 'create' ? 'create' : 'update') . '">';
    print '<table class="border centpercent">';
    print '<tr><td class="fieldrequired">' . $langs->trans('Label') . '</td><td><input name="label" value="' . dol_escape_htmltag($object->label ?? '') . '" class="minwidth300"></td></tr>';
    print '<tr><td>' . $langs->trans('Adresse') . '</td><td><textarea name="adresse" rows="3">' . dol_escape_htmltag($object->adresse ?? '') . '</textarea></td></tr>';
    print '<tr><td>' . $langs->trans('NbLots') . '</td><td><input name="nb_lots" type="number" value="' . ((int)($object->nb_lots ?? 0)) . '" class="minwidth100"></td></tr>';
    print '<tr><td>' . $langs->trans('TantiemeTotal') . '</td><td><input name="tantieme_total" type="number" value="' . ((int)($object->tantieme_total ?? 1000)) . '" class="minwidth100"></td></tr>';
    print '</table>';
    print '<div class="center"><input type="submit" class="button" value="' . $langs->trans('Save') . '"> <a class="butActionDelete" href="index.php">' . $langs->trans('Cancel') . '</a></div></form>';
} else {
    print '<table class="border centpercent">';
    print '<tr><td class="titlefield">' . $langs->trans('Ref') . '</td><td>' . dol_escape_htmltag($object->ref ?? '') . '</td></tr>';
    print '<tr><td>' . $langs->trans('Label') . '</td><td>' . dol_escape_htmltag($object->label ?? '') . '</td></tr>';
    print '<tr><td>' . $langs->trans('Adresse') . '</td><td>' . nl2br(dol_escape_htmltag($object->adresse ?? '')) . '</td></tr>';
    print '<tr><td>' . $langs->trans('NbLots') . '</td><td>' . ((int)($object->nb_lots ?? 0)) . '</td></tr>';
    print '<tr><td>' . $langs->trans('TantiemeTotal') . '</td><td>' . ((int)($object->tantieme_total ?? 0)) . '</td></tr>';
    print '</table>';
    print '<div class="tabsAction"><a class="butAction" href="card.php?action=edit&id=' . $id . '">' . $langs->trans('Modify') . '</a> <a class="butAction" href="index.php">' . $langs->trans('Back') . '</a></div>';
}

llxFooter();
