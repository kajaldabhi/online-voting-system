<?php
	include 'includes/session.php';

	$return = 'home.php';
	if(isset($_GET['return'])){
		$return = $_GET['return'];
	}

	if(isset($_POST['save'])){
		$title = $_POST['title'];
		$results_declared = isset($_POST['results_declared']) ? 1 : 0;

		$file = 'config.ini';
		$content = 'election_title = '.$title."\n";
		$content .= 'results_declared = '.$results_declared."\n";

		file_put_contents($file, $content);

		$_SESSION['success'] = 'Election title updated successfully';
		
	}
	else{
		$_SESSION['error'] = "Fill up config form first";
	}

	header('location: '.$return);

?>