<?php
	/**
	 *	index.php Page d'accès au module analyseI
	 *	@package	analyseI
	 *	@author	benneb 
	 *	created	 : 09/02/2010  
	 *	modified : 10/02/2010
	 */
	if (!defined('IN_SPYOGAME')) die("Hacking attempt");
	require_once(__DIR__."/include/fonctionSql.php");
	
	
		function since($timestamp){
	$now = time();
    $since = (int)($timestamp * 24 *60 *60) ;
    $difference = (int) ($now - $since);
    return $difference;
	}
    // retourn le tableau de recherche utilisable sur toutes les pages
    function tab_recherche(){
        global $pub_g_max , $pub_g_min , $pub_s_min , $pub_s_max ,$server_config , $pub_since;
    
    if(isset($pub_g_max)) $g_max = (int)$pub_g_max;
	else $g_max = $server_config['num_of_galaxies']; 
    if(isset($pub_g_min)) $g_min = (int)$pub_g_min;
	else $g_min = $server_config['num_of_galaxies']; 
	if(isset($pub_s_max)) $s_max = (int)$pub_s_max;
	else $s_max = $server_config['num_of_systems']; 
    if(isset($pub_s_min)) $s_min = (int)$pub_s_min;
	else $s_min = $server_config['num_of_systems']; 
	if(isset($pub_since)) $since = (int)$pub_since;
	else $since = 30;
   
   $tab_retour = array();
   $tab_retour["g_max"]=$g_max;
   $tab_retour["g_min"]=$g_min;
   $tab_retour["s_max"]=$s_max;
   $tab_retour["s_min"]=$s_min;
    $tab_retour["since"]=$since;

	
    return $tab_retour ;
    
    
	}
	function preparationTri($tab_player, $nb_colonne){
	
		$tabAlgo = array();
		for ($x=0; $x<count($tab_player); $x++){
			$line = explode('|',$tab_player[$x]);

			for ($i=0; $i<$nb_colonne; $i++){
				  $tabAlgo[$i][$x] = $line[$i];
			}
		}
		return $tabAlgo;
	}

	require_once("views/page_header.php");

	$mod_actif = inactifs_get_mod_actif();
	if ($mod_actif === false) die('Mod désactivé !');
	list($active,$root) = $mod_actif;
	
	$uni_trouve = true;
	global $server_config;
	if(isset($server_config['xtense_universe']))
	{
		$url = $server_config['xtense_universe'];
		if(strlen($url) >= 20)
		{
			if( strstr($url, "uni") != "") $uni = substr($url,10,strlen($url)-19);
			else 			               $uni = substr($url,7,strlen($url)-16);
			
			define('WARRIDERS','http://www.war-riders.de/fr/'.$uni.'/details/player/');
		}
		else $uni_trouve = false;
		
	}
	else $uni_trouve = false;
		
	define('ACTION','inactifs');
	//define('UNITROUVE',false);
	define('UNITROUVE',$uni_trouve);
	define('SEARCH','index.php?action=search&type_search=player&string_search=');
	define('FOLDER_ANALYSEI','mod/'.$root);
	include(FOLDER_ANALYSEI."/help.php");

	// Menu
	$menuInactifs = array();
	$menu1 = "joueur_absent"; $menulabel1 = "Joueurs Absents";
	$menu2 = "inactivite";    $menulabel2 = "Inactivite inactif";
	$menu3 = "analyseMI";     $menulabel3 = "Analyse mine inactif";
	$menu4 = "non_sonde";     $menulabel4 = "Inactif non sond&eacute;";

	$menuInactifs[] = [$menu1, $menulabel1];
	$menuInactifs[] = [$menu2, $menulabel2];
	$menuInactifs[] = [$menu3, $menulabel3];
	$menuInactifs[] = [$menu4, $menulabel4];


	global $menuInactifs , $pub_subaction;
	require_once("mod/inactifs/view/menu.php");

	    //On  affiche de la page demandée
	    if ($pub_subaction == $menu1) include("$menu1.php");
	elseif ($pub_subaction == $menu2) include("$menu2.php");
	elseif ($pub_subaction == $menu3) include("$menu3.php");
	elseif ($pub_subaction == $menu4) include("$menu4.php");
	//Si la page a afficher n'est pas définie, on affiche la première
	else include("$menu1.php");
    
    
   
    
	
	//ecriture dans les logs lors de l'utilisation du mod
	global $log;
	$log->info("[mod] ".$user_data['name']." consulte le module ".ACTION);

		//footer
	require_once("mod/inactifs/view/footer.php");

	require_once("views/page_tail.php");
