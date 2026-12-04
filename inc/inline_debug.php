<?php

ob_start();
debug_print_backtrace();

file_put_contents(
	'tsk_log_'.date('Y').'.txt'
	, '- '.date('Y-m-d H:i s').PHP_EOL
		.preg_replace('/((^|\n)#[0-9]+ \\/).*(vichan|tesheke)\\//', '$1', ob_get_clean())
		.'uri_thumb <'
		.$config['uri_thumb']
		.'>'.PHP_EOL
		.'board <'
		.$board['dir']
		.'>'.PHP_EOL
		.'config.dir.thumb <'
		.$config['dir']['thumb']
		.'>'.PHP_EOL
		.PHP_EOL
	, FILE_APPEND | LOCK_EX
);
