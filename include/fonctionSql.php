<?php

if (!defined('IN_SPYOGAME')) die("Hacking attempt");


function inactifs_table_inactivite() {
	global $table_prefix;
	return $table_prefix."inactivite";
}


/**
 * Version du mod enregistree dans ogspy_mod
 * @return string
 */
function inactifs_get_version_mod() {
	global $db;
	$request = "SELECT version from ".TABLE_MOD." WHERE root='inactifs'";
	$result = $db->sql_query($request);
	list($version) = $db->sql_fetch_row($result);
	return $version;
}

function inactifs_get_mod_actif() {
	global $db;
	$request = "SELECT `active`,`root` FROM `".TABLE_MOD."` WHERE `action`='inactifs' AND `active`='1' LIMIT 1";
	$result = $db->sql_query($request);
	if (!$db->sql_numrows($result)) return false;
	return $db->sql_fetch_row($result);
}


function inactifs_get_joueurs_actifs_secteur($g_min, $g_max, $s_min, $s_max) {
	global $db;
	$request = "select distinct gp.`id`, gp.`name` from ".
							TABLE_USER_BUILDING." ao ".
							"inner join ".TABLE_GAME_POSITION." pos on pos.`id` = ao.`position_id` ".
							"inner join ".TABLE_GAME_PLAYER." gp on gp.`id` = ao.`player_id` ".
							"where ao.`type` = 'planet' ".
							"and lower(gp.`status`) not like '%v%' ".
							"and lower(gp.`status`) not like '%i%' ".
							"and lower(gp.`status`) not like '%d%' ".
							"and pos.`galaxy` <= ".(int)$g_max." and pos.`galaxy` >= ".(int)$g_min.
							"  and pos.`system` >= ".(int)$s_min."  and pos.`system` <= ".(int)$s_max;
	$result = $db->sql_query($request);
	$lignes = array();
	while ($ligne = $db->sql_fetch_row($result)) {
		$lignes[] = $ligne;
	}
	return $lignes;
}

function inactifs_get_status_joueur($player_id) {
	global $db;
	$request = "select `status` from ".TABLE_GAME_PLAYER." where `id` = ".(int)$player_id;
	$result = $db->sql_query($request);
	list($status) = $db->sql_fetch_row($result);
	return $status;
}
function inactifs_purger_joueurs_disparus() {
	global $db;
	$nom_table = inactifs_table_inactivite();
	$request = "DELETE i FROM ".$nom_table." i ".
							"LEFT JOIN ".TABLE_GAME_PLAYER." gp ON gp.`name` = i.`inactivite_nom` ".
							"WHERE gp.`id` IS NULL;";
	return $db->sql_query($request);
}

function inactifs_purger_joueurs_non_inactifs() {
	global $db;
	$nom_table = inactifs_table_inactivite();
	$request = "DELETE i FROM ".$nom_table." i ".
							"INNER JOIN ".TABLE_GAME_PLAYER." gp ON gp.`name` = i.`inactivite_nom` ".
							"WHERE lower(gp.`status`) not like '%i%' or lower(gp.`status`) like '%v%';";
	return $db->sql_query($request);
}

function inactifs_get_joueurs_inactifs() {
	global $db;
	$request = "select `id`, `name`, `datadate` from ".TABLE_GAME_PLAYER." ".
							"where lower(`status`) like '%i%' and lower(`status`) not like '%v%';";
	$result = $db->sql_query($request);
	$lignes = array();
	while ($ligne = $db->sql_fetch_row($result)) {
		$lignes[] = $ligne;
	}
	return $lignes;
}
function inactifs_est_dans_table_inactivite($nom) {
	global $db;
	$nom_table = inactifs_table_inactivite();
	$request = "select count(distinct inactivite_nom) from $nom_table where inactivite_nom = '".$db->sql_escape_string($nom)."';";
	$result = $db->sql_query($request);
	list($nb) = $db->sql_fetch_row( $result );
	return $nb;
}

function inactifs_inserer_joueur_inactif($player_id, $nom, $datadate) {
	global $db;
	$nom_table = inactifs_table_inactivite();
	$request = "INSERT INTO $nom_table ( inactivite_player_id, inactivite_nom, inactivite_date ) ".
							"VALUES ('".(int)$player_id."', '".$db->sql_escape_string($nom)."', '".(int)$datadate."')";
	return $db->sql_query($request);
}

function inactifs_get_liste_inactivite($limit = 150) {
	global $db;
	$nom_table = inactifs_table_inactivite();
	$request = "select inactivite_id, inactivite_player_id, inactivite_nom, inactivite_date from `$nom_table` order by inactivite_date desc LIMIT ".(int)$limit.";";
	$result = $db->sql_query($request);
	$lignes = array();
	while ($ligne = $db->sql_fetch_row($result)) {
		$lignes[] = $ligne;
	}
	return $lignes;
}
function inactifs_get_id_joueur($nom) {
	global $db;
	$request = "select `id` from ".TABLE_GAME_PLAYER." where `name` = '".$db->sql_escape_string($nom)."' limit 1";
	$result = $db->sql_query($request);
	list($player_id) = $db->sql_fetch_row($result);
	return (int)$player_id;
}
function inactifs_get_date_inactivite_joueur($nom, $player_id) {
	global $db;
	$nom_table = inactifs_table_inactivite();
	$request = "select inactivite_date from ".$nom_table.
							" where inactivite_nom = '".$db->sql_escape_string($nom)."'".
							" or (inactivite_player_id > 0 and inactivite_player_id = ".(int)$player_id.") limit 1";
	$result = $db->sql_query($request);
	list($inactivite_date) = $db->sql_fetch_row( $result );
	return $inactivite_date;
}

function inactifs_select_totaldef() {
	return " ,
		CASE WHEN LM < 0 THEN 0 ELSE LM*2000 END
		+ CASE WHEN LLE < 0 THEN 0 ELSE LLE*2000 END
		+ CASE WHEN LLO < 0 THEN 0 ELSE LLO*8000 END
		+ CASE WHEN CG < 0 THEN 0 ELSE CG*37000 END
		+ CASE WHEN AI < 0 THEN 0 ELSE AI*8000 END
		+ CASE WHEN LP < 0 THEN 0 ELSE LP*130000 END
		+ CASE WHEN GT < 0 THEN 0 ELSE GT*6000 END
		+ CASE WHEN PT < 0 THEN 0 ELSE PT*4000 END
		+ CASE WHEN CLE < 0 THEN 0 ELSE CLE*4000 END
		+ CASE WHEN CLO < 0 THEN 0 ELSE CLO*10000 END
		+ CASE WHEN CR < 0 THEN 0 ELSE CR*29000 END
		+ CASE WHEN VB < 0 THEN 0 ELSE VB*60000 END
		+ CASE WHEN VC < 0 THEN 0 ELSE VC*40000 END
		+ CASE WHEN REC < 0 THEN 0 ELSE REC*18000 END
		+ CASE WHEN BMD < 0 THEN 0 ELSE BMD*90000 END
		+ CASE WHEN DST < 0 THEN 0 ELSE DST*125000 END
		+ CASE WHEN EDLM < 0 THEN 0 ELSE EDLM*10000000 END
		+ CASE WHEN TRA < 0 THEN 0 ELSE TRA*85000 END
		+ CASE WHEN PB <= 0 THEN 0 ELSE PB*20000 END
		+ CASE WHEN GB <= 0 THEN 0 ELSE GB*100000
		END
		AS totaldef";
}
function inactifs_get_analyse_mines($g_min, $g_max, $s_min, $s_max, $dateRE_limit) {
	global $db;
	$request = "SELECT CONCAT(pos.`galaxy`,':',pos.`system`,':',pos.`row`), spy.`dateRE`, spy.`energie`, spy.`M`, spy.`C`, spy.`D`, gp.`name` , spy.`metal` , spy.`crystal` , spy.`deuterium` ".inactifs_select_totaldef().
							" FROM ".TABLE_PARSEDSPY." spy".
							" INNER JOIN ".TABLE_USER_BUILDING." ao ON ao.`id` = spy.`astro_object_id`".
							" INNER JOIN ".TABLE_GAME_POSITION." pos ON pos.`id` = ao.`position_id`".
							" INNER JOIN ".TABLE_GAME_PLAYER." gp ON gp.`id` = ao.`player_id`".
							" where ao.`type` = 'planet'".
							" and lower(gp.`status`) like '%i%' and lower(gp.`status`) not like '%v%'".
							" and pos.`galaxy` <= ".(int)$g_max." and pos.`galaxy` >= ".(int)$g_min.
							"  and pos.`system` >= ".(int)$s_min."  and pos.`system` <= ".(int)$s_max.
							" and spy.`dateRE` > ".(int)$dateRE_limit.
							" and spy.`M` > 1".
							" and spy.`id` = (select max(s2.`id`) from ".TABLE_PARSEDSPY." s2 where s2.`astro_object_id` = spy.`astro_object_id`)";
	$result = $db->sql_query($request);
	$lignes = array();
	while ($ligne = $db->sql_fetch_row($result)) {
		$lignes[] = $ligne;
	}
	return $lignes;
}

function inactifs_get_planetes_inactives_non_sondees($g_min, $g_max, $s_min, $s_max, $dateRE_limit, $order_by, $sens) {
	global $db;
	$request = "SELECT pos.`galaxy`, pos.`system`, pos.`row`, gp.`id`, gp.`name`".
							" FROM ".TABLE_USER_BUILDING." ao".
							" INNER JOIN ".TABLE_GAME_POSITION." pos ON pos.`id` = ao.`position_id`".
							" INNER JOIN ".TABLE_GAME_PLAYER." gp ON gp.`id` = ao.`player_id`".
							" where ao.`type` = 'planet'".
							" and lower(gp.`status`) like '%i%' and lower(gp.`status`) not like '%v%'".
							" and pos.`galaxy` <= ".(int)$g_max." and pos.`galaxy` >= ".(int)$g_min.
							"  and pos.`system` >= ".(int)$s_min."  and pos.`system` <= ".(int)$s_max.
							" and ao.`id` not in".
							" (select `astro_object_id` from ".TABLE_PARSEDSPY." spy where spy.`dateRE` > ".(int)$dateRE_limit." )";
	if( (int)$order_by == 1 && (int)$sens == 1)	$request .= "order by pos.`galaxy` desc, pos.`system` desc, pos.`row` desc;";
	if( (int)$order_by == 1 && (int)$sens == 2)	$request .= "order by pos.`galaxy` asc, pos.`system` asc, pos.`row` asc;";
	$result = $db->sql_query($request);
	$lignes = array();
	while ($ligne = $db->sql_fetch_row($result)) {
		$lignes[] = $ligne;
	}
	return $lignes;
}
