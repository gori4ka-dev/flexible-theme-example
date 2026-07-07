<?php

namespace MIA\Theme;

if (!class_exists('Pagination')) {
    class Pagination
    {
        var $query;
        var $show_items = 5;
        var $paged = 1;
        /**
         * wp_query / array
         * @var string
         */
        var $query_type;

        function __construct($query = '')
        {
            if (is_object($query)) {
                $this->set_query($query);
                $this->set_query_type('wp_query');
                if (isset($_GET['pagenum'])) {
                    $this->set_paged($_GET['pagenum']);
                }
                if ($query->get('paged')) {
                    $this->set_paged($query->get('paged'));
                }
            }
            if (is_array($query)) {
                $this->set_query($query);
                $this->set_query_type('array');
            }
        }

        /**
         * @param mixed $query
         */
        public function set_query($query)
        {
            $this->query = $query;
        }

        /**
         * @return mixed
         */
        public function get_query()
        {
            return $this->query;
        }

        /**
         * @param mixed $query_type
         */
        public function set_query_type($query_type)
        {
            $this->query_type = $query_type;
        }

        /**
         * @return string
         */
        public function get_query_type()
        {
            return $this->query_type;
        }

        /**
         * @param mixed $paged
         */
        public function set_paged($paged)
        {
            $this->paged = $paged;
        }

        /**
         * @return int
         */
        public function get_paged()
        {
            return $this->paged;
        }

        /**
         * @param int $show_items
         */
        public function set_show_items($show_items)
        {
            $this->show_items = $show_items;
        }

        /**
         * @return int
         */
        public function get_show_items()
        {
            return $this->show_items;
        }

        function render($template = 'main', $args = [], $echo = 1)
        { 
            $mia_pagination = $this->pagination();
            ob_start();
            $template_args = ['mia_pagination' => $mia_pagination];
            if (!empty($args)) {
                $template_args = array_merge($template_args, $args);
            }
            Theme()->get_template_part("pagination/{$template}.php", $template_args);
            $return = ob_get_clean();
            if (!$echo) {
                return $return;
            }
            echo $return;
        }

        function pagination()
        {

            $query = $this->get_query();
            $range = $this->get_show_items();
            $showitems = ($range * 2) + 1;
            $paged = $this->get_paged();
            $pagination = [];
            if ($this->get_query_type() == 'wp_query') {
                $is_comment = ($query instanceof \WP_Comment_Query);
                $pages = !empty($query->max_num_pages) ? $query->max_num_pages : 1;
                $prev_url = $is_comment ? add_query_arg('pagenum', $paged - 1, get_permalink($query->query_vars['post_id'])) : esc_url(get_pagenum_link($paged - 1));
                $prev = array(
                    'url' => $prev_url,
                    'page' => $paged - 1,
                );

                $next_url = $is_comment ? add_query_arg('pagenum', $paged + 1, get_permalink($query->query_vars['post_id'])) : esc_url(get_pagenum_link($paged + 1));
                $next = array(
                    'url' => $next_url,
                    'page' => $paged + 1,
                );
                if (1 != $pages) {
                    $pagination['prev'] = ($paged > 1) ? $prev : [];
                    $pagination['next'] = ($paged < $pages) ? $next : [];

                    for ($i = 1; $i <= $pages; $i++) {
                        if (1 != $pages && (!($i >= $paged + $range + 1 || $i <= $paged - $range - 1) || $pages <= $showitems)) {
                            $url = $is_comment ? add_query_arg('pagenum', $i, get_permalink($query->query_vars['post_id'])) : esc_url(get_pagenum_link($i));
                            $pagination['pages'][] = array(
                                'url' => $url,
                                'page' => $i,
                                'active' => $paged == $i,
                            );
                        }
                    }
                }

            }

            return $pagination;
        }
    }
}