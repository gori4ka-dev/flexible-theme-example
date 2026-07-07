<?php

$link  = get_permalink( $item->ID );
$image = get_field( 'thumbnail', $item->ID );
$title = get_field( 'title', $item->ID );
if ( empty( $title ) ) {
	$title = $post->post_title;
}
$excerpt = get_field( 'excerpt', $item->ID );
if ( empty( $excerpt ) ) {
	$excerpt = $item->post_excerpt;
}
if ( empty( $excerpt ) ) {
	$excerpt = Theme()->text_excerpt( $post->post_content );
}
$date = get_the_date( null, $item );
?>
<div class="col col_4 col_tab-6 col_mob-12">
    <article class="articles__item article">
        <div class="article__media media"
             style="<?php echo acf_style_bg_image( $image ); ?>">
            <a href="<?php echo $link; ?>" class="media__link"></a>
        </div>
        <div class="article__content">
            <div class="article__date">
                <span class="date-text"><?php echo $date; ?></span>
            </div>
            <div class="article__title">
                <a href="<?php echo $link; ?>"
                   class="title-text h3"><?php echo $title; ?></a>
            </div>
            <div class="article__text">
				<?php echo wpautop( $excerpt ); ?>
            </div>
        </div>
    </article>
</div>