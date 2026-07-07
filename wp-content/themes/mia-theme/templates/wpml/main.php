<?php

if ( empty( $languages ) ) {
	return;
}

$lang = [];
$key  = 0;
foreach ( $languages as $l ) {
	$selected           = $l['active'] ? 'active' : '';
	$ps1                = $key == 0 ? 'sp1' : '';
	$title              = strtoupper( $l['code'] );
	$lang[ $l['code'] ] = "<div class=\"navi__item navi__sprachen {$ps1} {$selected}\">
                                <a class=\"navi__de\" href=\"{$l['url']}\">{$title}</a>
                           </div>";
	$key ++;
}
if ( ! empty( $lang ) ) {
	echo implode( '<span class="span__sprache">|</span>', $lang );
}