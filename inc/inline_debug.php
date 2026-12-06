<?php

ob_start();
debug_print_backtrace();

$inline_debug_stack = preg_replace('/((^|\n)#[0-9]+ \\/).*(vichan|tesheke)\\//', '$1', ob_get_clean());

if ($inline_debug_arg === 'line') {
	file_put_contents(
		'tsk_log_'.date('Y').'.txt'
		, '- '.date('Y-m-d H:i s').' line'.PHP_EOL
			.$inline_debug_stack
			.PHP_EOL
		, FILE_APPEND | LOCK_EX
	);
} else if (str_contains($inline_debug_stack, '/inc/mod/pages.php(2249): openBoard')) {

	file_put_contents(
		'tsk_log_'.date('Y').'.txt'
		, '- '.date('Y-m-d H:i s').PHP_EOL
			.$inline_debug_stack
			.'uri_thumb <'
			.$config['uri_thumb']
			.'>'.PHP_EOL
			.'board <'
			.$GLOBALS['board']['uri']
			.'>'.PHP_EOL
			.'debug <'.$inline_debug_arg.'>'.PHP_EOL
			.PHP_EOL
		, FILE_APPEND | LOCK_EX
	);
};
