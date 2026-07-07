<?php
/**
 * return vars
 * $next
 * $prev
 * $pages
 */
extract($mia_pagination);

if (empty($pages)) {
    return;
}
$text = !empty($text) ? $text : __('Mehr laden');
if (!empty($mia_pagination['next']['page'])) {
    ?>
    <div class="section__action action pagination-block">
        <a class="link" href="#loadMore" data-paged="<?php echo $mia_pagination['next']['page']; ?>">
            <span class="link__text"><?php echo $text; ?></span>
        </a>
    </div>
<?php } ?>
