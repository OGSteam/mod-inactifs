<?php
/**
 *	update..php Page analyseI
 *	@package	analyseI
 *	@author	benneb 
 *	created	: 10/02/2010   
 *	modified	: 11/02/2010  
 */

if (!defined('IN_SPYOGAME')) {
    die("Hacking attempt");
}

global $db, $table_prefix;
$mod_folder = "inactifs";
$mod_name = "Analyse Inactifs";
$is_ok = update_mod($mod_folder, $mod_name);

// OGSpy 4.0.x : reconstruction de la table du mod (l'historique precedent n'est pas conserve)
if ($is_ok == true) {
    $db->sql_query("DROP TABLE IF EXISTS `".$table_prefix.'inactivite'."`");
    $query = "CREATE TABLE `".$table_prefix.'inactivite'."` ("
        . " inactivite_id INT NOT NULL AUTO_INCREMENT, "
        . " inactivite_player_id INT NOT NULL DEFAULT 0, "
        . " inactivite_nom VARCHAR(65) NOT NULL, "
        . " inactivite_date INT NOT NULL, "
        . " primary key ( inactivite_id ), "
        . " KEY ( inactivite_nom )"
        . " ) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_bin";
    $db->sql_query($query);
}

