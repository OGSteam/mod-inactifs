<?php

	if (!defined('IN_SPYOGAME')) die("Hacking attempt");
	require_once(__DIR__."/include/fonctionSql.php");

	global $db,$table_prefix;
	$nom_table= $table_prefix."inactivite";
	//**********************************************************************************************************
	//on recupere la liste des inactifs de la table pour enlever les joueurs qui ne jouent plus, ou qui ne sont plus inactif
	//**********************************************************************************************************
	
	//etape 1 suppression des joueurs disparus de l'univers connu
	inactifs_purger_joueurs_disparus();
	
	
	//etape 2 suppression des joueurs qui ne sont plus inactif ou qui sont en mv
	inactifs_purger_joueurs_non_inactifs();
	
	//************************************
	//on recherche les joueurs inactifs
	//************************************
	//OGSpy 4.0.x : on insere les joueurs inactifs qui ne sont pas encore dans la table, avec la date de premiere detection
	foreach (inactifs_get_joueurs_inactifs() as $ligne_inactif) {
		list($player_id, $player, $datadate) = $ligne_inactif;
		//si joueur n'est pas dans la table inactivite, on l'insere
		if (inactifs_est_dans_table_inactivite($player) == 0) {
			inactifs_inserer_joueur_inactif($player_id, $player, $datadate);
		}
	}
	//***************************************
	//on afffiche la table inactivite
	//***************************************
	$lignes_inactivite = inactifs_get_liste_inactivite();
	$ttttttttt = time();
	echo "<table style=\"background-color: rgba(0,0,0,0.8);\" cellpudding=0 cellspacing=0 border=1>";
	echo "<th>Nom</th>";
	if(UNITROUVE) echo "<th>War riders</th>";
	echo "<th>Général rank</th><th>Général point</th><th>Militaire rank</th><th>Militaire point</th><th>Date</th><th>nb jours ".help("inactif_nbjours", $help["inactif_nbjours"])."</th>";
	foreach($lignes_inactivite as $ligne_inactivite){
		list($index, $inactivite_player_id, $nom, $date_inactivite) = $ligne_inactivite;
		$trouve = False;
		$ligne = "<tr><td><a href='".SEARCH.urlencode($nom)."&strict=on'>".htmlentities($nom)."</a></td>";
		if(UNITROUVE) $ligne .="<td><a href='".WARRIDERS.urlencode($nom)."'>".htmlentities($nom)."</a></td>";
		$inactivite_player_id = (int)$inactivite_player_id;
		if($inactivite_player_id == 0) $inactivite_player_id = inactifs_get_id_joueur($nom);
		$individual_ranking = ($inactivite_player_id > 0) ? galaxy_show_ranking_unique_player($inactivite_player_id) : array();
		
		while ($ranking = current($individual_ranking)){
		  
			$datadate = date("d M Y", key($individual_ranking))." &eacute; ".date("H", key($individual_ranking))."h";
			$general_rank = isset($ranking["general"]) ?  formate_number($ranking["general"]["rank"]) : "&nbsp;";
			$general_points = isset($ranking["general"]) ? formate_number($ranking["general"]["points"]) : "&nbsp;";
			$fleet_rank = isset($ranking["military"]) ?  formate_number($ranking["military"]["rank"]) : "&nbsp;";
			$fleet_points = isset($ranking["military"]) ?  formate_number($ranking["military"]["points"]) : "&nbsp;";
			
			$ligne.="<td>$general_rank</td><td>$general_points</td><td>$fleet_rank</td><td>$fleet_points</td>";
			$trouve = True;
			break;
		}
		if(!$trouve) $ligne.="<td></td><td></td><td></td><td></td>";
		$dif = $ttttttttt - $date_inactivite;
		$ligne .="<td>".date("d M Y", $date_inactivite)." &agrave; ".date("H", $date_inactivite)."h</td><td style='text-align:right;'>".(round($dif/(3600*24),1))."</td></tr>";
		echo $ligne;
	}
	echo "</table>"; 

