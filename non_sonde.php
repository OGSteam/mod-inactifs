<?php

	if (!defined('IN_SPYOGAME')) die("Hacking attempt");
	require_once(__DIR__."/include/fonctionSql.php");
	
	global $db , $table_prefix ;

     // global $pub_ , $pub_g_min , $pub_s_min , $pub_s_max ,$server_config , $pub_subaction , $pub_action;
     
	if(isset($pub_order_by)) $order_by = $pub_order_by;
	else $order_by = 1;
	
	if(isset($pub_sens)) $sens = $pub_sens;
	else $sens = 1;
    
    
    
     $value = array() ;
     $value = tab_recherche() ;
     
	
	//planetes inactives non sondees du secteur (requete dans include/fonctionSql.php)
	$lignes_planetes = inactifs_get_planetes_inactives_non_sondees($value["g_min"], $value["g_max"], $value["s_min"], $value["s_max"], since($value["since"]), $order_by, $sens);
	$tab_player = array();
	$index_tab = 0;
	$ttttttttt = time();
	foreach($lignes_planetes as $ligne_planete){
		list($galaxy,$system,$row,$player_id,$player) = $ligne_planete;
		$inactivite_date = inactifs_get_date_inactivite_joueur($player, $player_id);
		if($inactivite_date > 0)
		{
			$dif = $ttttttttt - $inactivite_date;
			$tab_player[$index_tab] = "$player|$galaxy:$system:$row|".(round($dif/(3600*24),1));
		}
		else
		{
			$tab_player[$index_tab] = "$player|$galaxy:$system:$row|mettre_a_jour_ogspy";
		}
		
		$index_tab++;
	}
	$nb_colonne = 3;
	
	//--------------------------------------
	//algorithme de tri sur la colonne n° order_by
	$tabAlgo = array();
	$sort_by = SORT_REGULAR;
	$tabAlgo = preparationTri($tab_player, $nb_colonne);
	if(count($tabAlgo) > 0)
	{
		$a = $tabAlgo[$order_by];
		if($sens == 1 && $order_by <> 1)	arsort($a, $sort_by);
		if($sens == 2 && $order_by <> 1)	 asort($a, $sort_by);
	}
	//---------------------------------------

     require_once("mod/inactifs/view/recherche.php");

     
	$link ="index.php?action=".ACTION."&subaction=non_sonde&since=".$value["since"]."&g_max=".$value["g_max"]."&g_min=".$value["g_min"]."&s_max=".$value["s_max"]."&s_min=".$value["s_min"]."";
	
    echo "<table style=\"background-color: rgba(0,0,0,0.8);\" cellpudding=0 cellspacing=0 border=1>";
	echo "<tr><th><a href='".$link."&order_by=0&sens=1'><img src='images/asc.png'></a>  Nom  <a href='".$link."&order_by=0&sens=2'><img src='images/desc.png'></a></th>
		       <th><a href='".$link."&order_by=1&sens=1'><img src='images/asc.png'></a>  Coord  <a href='".$link."&order_by=1&sens=2'><img src='images/desc.png'></a></th>
			  <th><a href='".$link."&order_by=2&sens=1'><img src='images/asc.png'></a>  nb jours  ".help("inactif_nbjours", $help["inactif_nbjours"])."<a href='".$link."&order_by=2&sens=2'><img src='images/desc.png'></a></th>
		</tr>";
	if(count($tabAlgo) > 0)
	{
		foreach ($a as $k => $v){

				if(strlen($tabAlgo[0][$k]) > 2 )
				{
					echo "<tr>";
					echo "<td><a href='".SEARCH.urlencode($tabAlgo[0][$k])."&strict=on'>".htmlentities($tabAlgo[0][$k])."</a></td>";
					echo "<td style='text-align:right;'>".$tabAlgo[1][$k]."</td>";
					echo "<td style='text-align:right;'>".$tabAlgo[2][$k]."</td>";
					echo "</tr>";
				}
		}
	}
	echo "</table>";
    	
