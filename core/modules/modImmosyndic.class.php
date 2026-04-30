<?php
declare(strict_types=1);
require_once DOL_DOCUMENT_ROOT . '/core/modules/DolibarrModules.class.php';
class modImmosyndic extends DolibarrModules {
    public function __construct($db) {
        $this->db = $db; $this->numero = 700006; $this->rights_class = 'immosyndic';
        $this->family = "other"; $this->module_position = '90';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = "Syndic";
        $this->version = '1.0.0'; $this->const_name = 'MAIN_MODULE_' . strtoupper($this->name);
        $this->picto = 'company'; $this->config_page_url = array("");
        $this->depends = array('mod_immocore'=>1);
        $this->langfiles = array("immosyndic"); $this->phpmin = array(8,1);
        $this->need_dolibarr_version = array(23,0);
        $this->menu = array(); $r=0;
        $this->menu[$r] = array('fk_menu'=>'fk_mainmenu=immobilier','type'=>'left','titre'=>'Syndic','mainmenu'=>'immobilier','leftmenu'=>'immosyndic','url'=>'/custom/immosyndic/index.php','langs'=>'immosyndic','position'=>700012,'perms'=>'1','user'=>2); $r++;
        $this->rights = array(); $this->rights_class = 'immosyndic'; $r=0;
        $this->rights[$r][0] = 700006001; $this->rights[$r][1] = 'Lire'; $this->rights[$r][3] = 0; $this->rights[$r][4] = 'read'; $r++;
        $this->rights[$r][0] = 700006002; $this->rights[$r][1] = 'Ecrire'; $this->rights[$r][3] = 0; $this->rights[$r][4] = 'write'; $r++;
        $this->rights[$r][0] = 700006003; $this->rights[$r][1] = 'Supprimer'; $this->rights[$r][3] = 0; $this->rights[$r][4] = 'delete';
    }
    public function init($options=''): int { $sql=array(); return $this->_init($sql,$options); }
    public function remove($options=''): int { $sql=array(); return $this->_remove($sql,$options); }
}
