<?php include "i_core.php";

	$id = $_GET['id'];
	$cat_id = $_GET['cat'];
	if ($cat_id == 1) go('/user/cours/item/?id='.$id.'&back=sub');
	elseif ($cat_id == 3) go('/user/cours/item/?id='.$id.'&back=sub');
	elseif ($cat_id == 2) go('/user/cours/masterclass/?id='.$id.'&back=sub');