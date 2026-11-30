<? include "../config/core_admin.php";

	// Қолданушыны тексеру
	if (!$user_id) go('/admin/sign.php');
	else go('/admin/list');