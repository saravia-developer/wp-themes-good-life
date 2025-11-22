<?php

class ArticlesController {

  public static function get_categories() {
    return get_categories([
      'exclude' => [1]
    ]);
  }

  public static function get_filtered_articles() {
    if (empty($_GET['gl_type_category'])) {
      return get_posts([
        'numberposts' => -1,
        'suppress_filters' => false
      ]);
    }

    $cats = sanitize_text_field($_GET['gl_type_category']);
    $cats = explode(' ', $cats);

    $tax_query = ['relation' => 'AND'];

    foreach ($cats as $cat) {
      $tax_query[] = [
        'taxonomy' => 'category',
        'field' => 'slug',
        'terms' => $cat,
        'operator' => 'IN',
      ];
    }

    return get_posts([
      'post_type' => 'post',
      'numberposts' => -1,
      'post_status' => 'publish',
      'tax_query' => $tax_query,
      'suppress_filters' => false,
    ]);
  }

  public static function capitalize($name) {
    return strtoupper($name[0]) . substr($name, 1);
  }
}
