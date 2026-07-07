<?php
if ( empty( $languages ) ) {
	return;
}
?>
<!-- language -->


	<ul class="language__list">
		<?php foreach ( $languages as $l ) {
			$selected = $l['active'] ? 'language__item_active' : '';
			$title    = strtoupper( $l['code'] ); ?>
			<li class="language__item <?php echo $selected; ?>">
				<a class="language__link" href="<?php echo $l['url']; ?>"><?php echo $title; ?></a>
			</li>
		<?php } ?>
	</ul>
