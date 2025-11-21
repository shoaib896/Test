<?php
/**
 * Search Query Class - PRICE FILTER COMPLETELY FIXED
 * Handles property search queries for Houzez theme
 * Version: 1.0.5 - PRICE FILTER NORMALIZES FORMATTED VALUES
 */

if (!defined('ABSPATH')) {
    exit;
}

class HASP_Search_Query {
    /**
     * Search properties based on criteria
     */
    public function search_properties($args = array()) {
        global $wpdb;

        $meta_query = array();
        $tax_query = array();
        $debug = true;

        if ($debug) {
            error_log('🔍 SEARCH INITIATED');
            error_log('Args: ' . print_r($args, true));
        }

        // Track price filters so we can clean up joins/where hooks later
        $price_join_filter = null;
        $price_where_filter = null;
        $price_filter_applied = false;

        // ========== KEYWORD SEARCH ==========
        $search_term = '';
        if (!empty($args['keyword'])) {
            $search_term = sanitize_text_field($args['keyword']);
        }

        // ========== PROPERTY ID SEARCH ==========
        $property_id_search = '';
        if (!empty($args['property_id'])) {
            $property_id_search = sanitize_text_field($args['property_id']);
        }

        // ========== STATUS (BUY/RENT) ==========
        if (!empty($args['status']) && $args['status'] !== 'all') {
            $status = sanitize_text_field($args['status']);
            $status_taxonomy = $this->find_taxonomy(array(
                'property_status',
                'property-status',
                'property_statuses'
            ));

            if ($status_taxonomy) {
                $tax_query[] = array(
                    'taxonomy' => $status_taxonomy,
                    'field' => 'slug',
                    'terms' => $status,
                );

                if ($debug) {
                    error_log('✅ Status filter: ' . $status);
                }
            }
        }

        // ========== PROPERTY TYPE ==========
        if (!empty($args['type']) && $args['type'] !== 'all' && $args['type'] !== '') {
            $type = sanitize_text_field($args['type']);
            $type_taxonomy = $this->find_taxonomy(array(
                'property_type',
                'property-type',
                'property_types'
            ));

            if ($type_taxonomy) {
                $tax_query[] = array(
                    'taxonomy' => $type_taxonomy,
                    'field' => 'slug',
                    'terms' => $type,
                );

                if ($debug) {
                    error_log('✅ Type filter: ' . $type);
                }
            }
        }

        // ========== LOCATION ==========
        if (!empty($args['location']) && $args['location'] !== 'all' && $args['location'] !== '') {
            $location = sanitize_text_field($args['location']);
            $location_taxonomy = $this->find_taxonomy(array(
                'property_city',
                'property-city',
                'property_area',
                'property-area',
                'property_location',
                'property-location'
            ));

            if ($location_taxonomy) {
                $tax_query[] = array(
                    'taxonomy' => $location_taxonomy,
                    'field' => 'slug',
                    'terms' => $location,
                );

                if ($debug) {
                    error_log('✅ Location filter: ' . $location);
                }
            }
        }

        // ========== BEDROOM FILTER ==========
        if (!empty($args['bedrooms']) && $args['bedrooms'] !== 'any' && $args['bedrooms'] !== '') {
            $bedroom_number = intval($args['bedrooms']);

            add_filter('posts_where', function ($where) use ($bedroom_number) {
                global $wpdb;
                $where .= $wpdb->prepare(
                    " AND (
                        {$wpdb->posts}.post_title LIKE %s OR
                        {$wpdb->posts}.post_title LIKE %s OR
                        {$wpdb->posts}.post_title LIKE %s OR
                        {$wpdb->posts}.post_title LIKE %s OR
                        {$wpdb->posts}.post_title LIKE %s OR
                        {$wpdb->posts}.post_title LIKE %s OR
                        {$wpdb->posts}.post_title LIKE %s
                    )",
                    '%' . $wpdb->esc_like($bedroom_number . ' Bedroom') . '%',
                    '%' . $wpdb->esc_like($bedroom_number . ' Bed') . '%',
                    '%' . $wpdb->esc_like($bedroom_number . 'BR') . '%',
                    '%' . $wpdb->esc_like($bedroom_number . '-Bed') . '%',
                    '%' . $wpdb->esc_like($bedroom_number . ' bed') . '%',
                    '%' . $wpdb->esc_like($bedroom_number . '-bedroom') . '%',
                    '%' . $wpdb->esc_like($bedroom_number . ' bedroom') . '%'
                );
                return $where;
            });

            if ($debug) {
                error_log('✅ Bedroom filter: ' . $bedroom_number);
            }
        }

        // ========== BATHROOMS ==========
        if (!empty($args['bathrooms']) && $args['bathrooms'] !== 'any' && $args['bathrooms'] !== '') {
            $bathrooms = intval($args['bathrooms']);
            $bathroom_key = $this->find_meta_key(array(
                'fave_property_bathrooms',
                'property_bathrooms',
                '_bathrooms'
            ));

            if ($bathroom_key) {
                $meta_query[] = array(
                    'key' => $bathroom_key,
                    'value' => $bathrooms,
                    'compare' => '>=',
                    'type' => 'NUMERIC',
                );

                if ($debug) {
                    error_log('✅ Bathrooms filter: >= ' . $bathrooms);
                }
            }
        }

        // ========== PRICE RANGE - FORMATTED VALUES NORMALIZED ==========
        $price_key = $this->find_actual_price_key();

        if ($debug) {
            error_log('💰 Price meta key: ' . ($price_key ? $price_key : 'NOT FOUND'));
        }

        if ($price_key) {
            $min_price_value = isset($args['min_price']) ? $args['min_price'] : '';
            $max_price_value = isset($args['max_price']) ? $args['max_price'] : '';

            $min_price = $this->normalize_price_input($min_price_value);
            $max_price = $this->normalize_price_input($max_price_value);

            $has_min = $min_price !== null;
            $has_max = $max_price !== null;

            if ($debug) {
                error_log('💰 Input - Raw Min: ' . $min_price_value . ' | Raw Max: ' . $max_price_value);
                error_log('💰 Normalized - Min: ' . ($has_min ? $min_price : 'NONE') . ' | Max: ' . ($has_max ? $max_price : 'NONE'));
            }

            if ($has_min || $has_max) {
                $price_filter_applied = true;

                // Join price meta once and normalize values inside SQL so commas/symbols are ignored
                $price_join_filter = function ($join) use ($wpdb, $price_key) {
                    $join .= $wpdb->prepare(
                        " INNER JOIN {$wpdb->postmeta} AS pm_price ON pm_price.post_id = {$wpdb->posts}.ID AND pm_price.meta_key = %s",
                        $price_key
                    );
                    return $join;
                };
                add_filter('posts_join', $price_join_filter);

                $price_where_filter = function ($where) use ($wpdb, $min_price, $max_price, $debug) {
                    $conditions = array();
                    if ($min_price !== null) {
                        $conditions[] = $wpdb->prepare('CAST(REPLACE(pm_price.meta_value, ",", "") AS DECIMAL(20,2)) >= %f', $min_price);
                        if ($debug) {
                            error_log('✅ APPLIED MIN PRICE: >= ' . $min_price);
                        }
                    }

                    if ($max_price !== null && $max_price != 35000000) {
                        $conditions[] = $wpdb->prepare('CAST(REPLACE(pm_price.meta_value, ",", "") AS DECIMAL(20,2)) <= %f', $max_price);
                        if ($debug) {
                            error_log('✅ APPLIED MAX PRICE: <= ' . $max_price);
                        }
                    } elseif ($max_price !== null && $max_price == 35000000 && $debug) {
                        error_log('✅ MAX PRICE 35M+: no upper limit');
                    }

                    if (!empty($conditions)) {
                        $where .= ' AND ' . implode(' AND ', $conditions);
                    }

                    return $where;
                };
                add_filter('posts_where', $price_where_filter);
            }
        }

        // ========== BUILD FINAL QUERY ==========
        $query_args = array(
            'post_type' => 'property',
            'post_status' => 'publish',
            'posts_per_page' => 12,
            'paged' => isset($args['paged']) ? max(1, intval($args['paged'])) : 1,
            'orderby' => 'date',
            'order' => 'DESC',
        );

        // Add keyword search
        if (!empty($search_term) || !empty($property_id_search)) {
            $combined_search = $search_term;
            if (!empty($property_id_search)) {
                $combined_search = !empty($search_term) ? $search_term . ' ' . $property_id_search : $property_id_search;
            }
            $query_args['s'] = $combined_search;

            if ($debug) {
                error_log('🔍 Search term: ' . $combined_search);
            }
        }

        // Add meta query with proper relation
        if (!empty($meta_query)) {
            $query_args['meta_query'] = array_merge(
                array('relation' => 'AND'),
                $meta_query
            );

            if ($debug) {
                error_log('📊 Total meta conditions: ' . count($meta_query));
                error_log('📊 Meta Query: ' . print_r($query_args['meta_query'], true));
            }
        }

        // Add tax query with proper relation
        if (!empty($tax_query)) {
            $query_args['tax_query'] = array_merge(
                array('relation' => 'AND'),
                $tax_query
            );

            if ($debug) {
                error_log('🏷️ Tax conditions: ' . count($tax_query));
            }
        }

        if ($debug) {
            error_log('📋 EXECUTING QUERY WITH: ' . print_r($query_args, true));
        }

        // Execute query
        $query = new WP_Query($query_args);

        if ($debug) {
            error_log('✅ Query result - Found: ' . $query->post_count . ' posts | Total: ' . $query->found_posts);
        }

        // Cleanup price hooks if they were added
        if ($price_filter_applied) {
            if ($price_join_filter) {
                remove_filter('posts_join', $price_join_filter);
            }
            if ($price_where_filter) {
                remove_filter('posts_where', $price_where_filter);
            }
        }

        // Cleanup bedroom filter and any other temporary where filters
        remove_all_filters('posts_where');

        return $query;
    }

    /**
     * Normalize price input by stripping non-numeric characters
     */
    private function normalize_price_input($value) {
        if (!isset($value) || $value === '') {
            return null;
        }

        $normalized = preg_replace('/[^\d.]/', '', (string) $value);
        if ($normalized === '') {
            return null;
        }

        $float_value = floatval($normalized);
        return $float_value > 0 ? $float_value : null;
    }

    /**
     * Find actual price meta key with values
     */
    private function find_actual_price_key() {
        global $wpdb;

        $keys_to_check = array(
            'fave_property_price',
            'property_price',
            '_price',
            'price'
        );

        foreach ($keys_to_check as $key) {
            $count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->postmeta}
                WHERE meta_key = %s
                AND meta_value != ''
                AND CAST(REPLACE(meta_value, ',', '') AS UNSIGNED) > 0",
                $key
            ));

            if ($count > 0) {
                error_log('✅ Price key found: ' . $key . ' (' . $count . ' properties have prices)');
                return $key;
            }
        }

        return false;
    }

    /**
     * Find taxonomy
     */
    private function find_taxonomy($taxonomies) {
        foreach ($taxonomies as $taxonomy) {
            if (taxonomy_exists($taxonomy)) {
                return $taxonomy;
            }
        }
        return false;
    }

    /**
     * Find meta key
     */
    private function find_meta_key($keys) {
        global $wpdb;

        foreach ($keys as $key) {
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = %s LIMIT 1",
                $key
            ));

            if ($exists > 0) {
                return $key;
            }
        }

        return $keys[0];
    }

    // ========== GETTER FUNCTIONS ==========

    public function get_property_types() {
        $taxonomy = $this->find_taxonomy(array(
            'property_type',
            'property-type',
            'property_types'
        ));

        if ($taxonomy) {
            $terms = get_terms(array(
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ));

            if (!is_wp_error($terms) && !empty($terms)) {
                return $terms;
            }
        }

        return array();
    }

    public function get_property_statuses() {
        $taxonomy = $this->find_taxonomy(array(
            'property_status',
            'property-status',
            'property_statuses'
        ));

        if ($taxonomy) {
            $terms = get_terms(array(
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ));

            if (!is_wp_error($terms) && !empty($terms)) {
                usort($terms, function ($a, $b) {
                    if (stripos($a->name, 'sale') !== false || stripos($a->name, 'buy') !== false) {
                        return -1;
                    }
                    if (stripos($b->name, 'sale') !== false || stripos($b->name, 'buy') !== false) {
                        return 1;
                    }
                    return strcasecmp($a->name, $b->name);
                });

                return $terms;
            }
        }

        return array();
    }

    public function get_property_locations() {
        $taxonomy = $this->find_taxonomy(array(
            'property_city',
            'property-city',
            'property_area',
            'property-area',
            'property_location',
            'property-location'
        ));

        if ($taxonomy) {
            $terms = get_terms(array(
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ));

            if (!is_wp_error($terms) && !empty($terms)) {
                return $terms;
            }
        }

        return array();
    }

    public function get_bedroom_options() {
        return array(
            '' => __('Bedrooms', 'hasp'),
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
            '6' => '6',
            '7' => '7',
            '8' => '8',
        );
    }

    public function get_bathroom_options() {
        return array(
            '' => __('Bathrooms', 'hasp'),
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
            '6' => '6',
        );
    }

    public function get_property_features() {
        $taxonomy = $this->find_taxonomy(array(
            'property_feature',
            'property-feature',
            'property_features'
        ));

        if ($taxonomy) {
            $terms = get_terms(array(
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ));

            if (!is_wp_error($terms) && !empty($terms)) {
                return $terms;
            }
        }

        return array();
    }

    public function get_min_price_rent_options() {
        return array(
            '' => __('Min Price', 'hasp'),
            '5000' => '฿5,000',
            '10000' => '฿10,000',
            '15000' => '฿15,000',
            '20000' => '฿20,000',
            '25000' => '฿25,000',
            '30000' => '฿30,000',
            '35000' => '฿35,000',
            '40000' => '฿40,000',
            '45000' => '฿45,000',
            '50000' => '฿50,000',
            '55000' => '฿55,000',
            '60000' => '฿60,000',
            '65000' => '฿65,000',
            '70000' => '฿70,000',
            '75000' => '฿75,000',
            '80000' => '฿80,000',
            '85000' => '฿85,000',
            '90000' => '฿90,000',
            '95000' => '฿95,000',
            '100000' => '฿100,000',
            '200000' => '฿200,000',
            '300000' => '฿300,000',
            '400000' => '฿400,000',
            '500000' => '฿500,000',
        );
    }

    public function get_max_price_rent_options() {
        return array(
            '' => __('Max Price', 'hasp'),
            '5000' => '฿5,000',
            '10000' => '฿10,000',
            '15000' => '฿15,000',
            '20000' => '฿20,000',
            '25000' => '฿25,000',
            '30000' => '฿30,000',
            '35000' => '฿35,000',
            '40000' => '฿40,000',
            '45000' => '฿45,000',
            '50000' => '฿50,000',
            '55000' => '฿55,000',
            '60000' => '฿60,000',
            '65000' => '฿65,000',
            '70000' => '฿70,000',
            '75000' => '฿75,000',
            '80000' => '฿80,000',
            '85000' => '฿85,000',
            '90000' => '฿90,000',
            '95000' => '฿95,000',
            '100000' => '฿100,000',
            '200000' => '฿200,000',
            '300000' => '฿300,000',
            '400000' => '฿400,000',
            '500000' => '฿500,000',
        );
    }

    public function get_min_price_buy_options() {
        return array(
            '' => __('Min Price', 'hasp'),
            '500000' => '฿500,000',
            '1000000' => '฿1,000,000',
            '1500000' => '฿1,500,000',
            '2000000' => '฿2,000,000',
            '2500000' => '฿2,500,000',
            '3000000' => '฿3,000,000',
            '3500000' => '฿3,500,000',
            '4000000' => '฿4,000,000',
            '4500000' => '฿4,500,000',
            '5000000' => '฿5,000,000',
            '6000000' => '฿6,000,000',
            '7000000' => '฿7,000,000',
            '8000000' => '฿8,000,000',
            '9000000' => '฿9,000,000',
            '10000000' => '฿10,000,000',
            '15000000' => '฿15,000,000',
            '20000000' => '฿20,000,000',
            '25000000' => '฿25,000,000',
            '30000000' => '฿30,000,000',
        );
    }

    public function get_max_price_buy_options() {
        return array(
            '' => __('Max Price', 'hasp'),
            '500000' => '฿500,000',
            '1000000' => '฿1,000,000',
            '1500000' => '฿1,500,000',
            '2000000' => '฿2,000,000',
            '2500000' => '฿2,500,000',
            '3000000' => '฿3,000,000',
            '3500000' => '฿3,500,000',
            '4000000' => '฿4,000,000',
            '4500000' => '฿4,500,000',
            '5000000' => '฿5,000,000',
            '6000000' => '฿6,000,000',
            '7000000' => '฿7,000,000',
            '8000000' => '฿8,000,000',
            '9000000' => '฿9,000,000',
            '10000000' => '฿10,000,000',
            '15000000' => '฿15,000,000',
            '20000000' => '฿20,000,000',
            '25000000' => '฿25,000,000',
            '30000000' => '฿30,000,000',
            '35000000' => '฿35,000,000 and above',
        );
    }

    public function get_min_price_options() {
        return $this->get_min_price_buy_options();
    }

    public function get_max_price_options() {
        return $this->get_max_price_buy_options();
    }
}
