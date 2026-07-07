<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
$type = $data['type'];
if ( $type !== 'custom' ) {
	$args = [
		'post_type'      => 'stellenangebote',
		'post_status'    => 'publish',
		'posts_per_page' => $data['per_page'],
		'orderby'        => 'menu_order',
		'order'          => 'ASC'
	];
	if ( $type == 'selected' ) {
		$args['post__in'] = $data['selected'];
		$args['orderby']  = 'post__in';
	}
	$items = new WP_Query( $args );
	if ( ! count( $items->posts ) ) {
		return;
	}
	$pagination = new \MIA\Theme\Pagination( $items );
}
if ( $type == 'custom' && empty( $data['custom'] ) ) {
	return;
}
?>

<div class="<?php echo section_class( "layout__section section", $data ); ?>" <?php section_attr( $data ) ?>>
	<?php if ( $type !== 'custom' ) { ?>
        <script>
            window.stellenangebote__args = <?php echo json_encode( $args );?>
        </script>
	<?php } ?>
    <div class="section__header text-center">
        <div class="container container_tertiary">
			<?php if ( ! empty( $data['subtitle'] ) ) { ?>
                <div class="section__subtitle subtitle">
                    <span class="subtitle__text h5"><?php echo $data['subtitle']; ?></span>
                </div>
			<?php } ?>
			<?php if ( ! empty( $data['title'] ) ) { ?>
                <div class="section__title title">
                    <span class="title__text h2"><?php echo $data['title'] ?></span>
                </div>
			<?php } ?>
        </div>
    </div>
    <div class="section__main">
        <div class="container ">
            <div class="box">
                <div class="box__list">
                    <div class="row articles-block">
						<?php
						if ( $type !== 'custom' ) {
							foreach ( $items->posts as $item ) {
								Theme()->get_template_part( 'stellenangebote-item.php', [
									'title' => $item->post_title,
									'place' => get_field( 'place', $item->ID ),
									'type'  => get_field( 'type', $item->ID ),
									'text'  => get_field( 'text', $item->ID ),
									'link'  => get_field( 'link', $item->ID ),
								] );
							}
						} elseif ( $type == 'custom' ) {

							foreach ( $data['custom'] as $item ) {
								Theme()->get_template_part( 'stellenangebote-item.php', [
									'title' => $item['title'],
									'place' => $item['place'],
									'type'  => $item['type'],
									'text'  => $item['text'],
									'link'  => $item['link'],
								] );
							}

						} ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

	<?php
	if ( $type !== 'custom' ) {
		$pagination->render( 'loadmore', [ 'text' => $data['mehr_laden'] ] );
	}
	?>
</div>