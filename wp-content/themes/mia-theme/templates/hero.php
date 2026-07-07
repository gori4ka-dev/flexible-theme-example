<?php
$hero = get_field( 'header', get_queried_object_id() );
if ( ! empty( $hero ) ) {
	$type = $hero['type'];
	Theme()->get_template_part( "hero-{$type}.php", [ 'hero' => $hero ] );
}

