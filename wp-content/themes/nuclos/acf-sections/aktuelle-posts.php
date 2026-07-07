<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data              = get_element();
$header            = $data['header'];
$items_offset_args = [
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'fields'         => 'ids'

];
$items_offset      = new WP_Query( $items_offset_args );
$args              = [
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 3,
	'post__in'   => $items_offset->posts
];
$items             = new WP_Query( $args );
if ( ! count( $items->posts ) ) {
	return;
}
$pagination = new \MIA\Theme\Pagination( $items );
?>
<!-- CATEGORY -->
<section class="<?php echo section_class( "section", $data ); ?>" <?php section_attr( $data ) ?>>
    <script>
        window.posts__args = <?php echo json_encode( $args );
		?>
    </script>
    <div class="container">
        <header class="section__header">
            <span class="section__subtitle"><?php echo $header['subtitle'] ?></span>
            <span class="section__title h2"><?php echo $header['title'] ?></span>
        </header>
        <main class="section__main">
			<?php if ( ! empty( $header['text'] ) ) { ?>
                <div class="section__wysiwyg wysiwyg">
                    <div class="row">
                        <div class="col col_5 col_tab-12">
							<?php echo wpautop( $header['text'] ); ?>
                        </div>
                    </div>
                </div>
			<?php } ?>
            <div class="articles">
                <div class="articles__content">
                    <div class="row articles-block">
						<?php foreach ( $items->posts as $item ) {
							Theme()->get_template_part( "post-item.php", [
								'item' => $item,
							] );
						} ?>
                    </div>
                </div>
                <div class="articles__action pagination-block">
					<?php $pagination->render(); ?>
                </div>
				<?php if ( ! empty( $data['link'] ) ) { ?>
                    <div class="articles__action pagination-link">
                        <div class="articles__nav nav">
                            <ul class="nav__list">
                                <li class="nav__item current">
									<?php echo acf_link( $data['link'], 'btn' ); ?>
                                </li>
                            </ul>
                        </div>
                    </div>
				<?php } ?>
            </div>
        </main>
    </div>
</section>