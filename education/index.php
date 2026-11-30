<? include "../config/core_edu.php";

	// Қолданушыны тексеру
	if (!$user_id) go('/education/sign.php');
	else if ($user_right) go('/education/my/list.php');
	else go('/education/my/');