<?php
/**
 * Pro Bridge
 * Manages free vs pro features, season data, and pro addon detection
 *
 * @package AM_Weather_Effects
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check if Pro addon is active
 *
 * @return bool
 */
function amwe_is_pro_active() {
    return apply_filters( 'amwe_is_pro_active', false );
}

/**
 * Get the Pro purchase URL
 *
 * @return string
 */
function amwe_get_pro_url() {
    return apply_filters( 'amwe_pro_url', 'https://amstudios.anthonymorningstar.com/shop/product/am-weather-effects-pro' );
}

/**
 * Get all available seasons with their objects
 * Pro addon extends this via filter
 *
 * @return array
 */
function amwe_get_seasons() {

    $seasons = array(

        // ========== FREE SEASONS ==========

        'christmas' => array(
            'label'   => __( 'Christmas', 'am-weather-effects' ),
            'icon'    => '🎄',
            'is_pro'  => false,
            'objects' => array(
                'snowflake1' => array(
                    'label'  => __( 'Snowflake 1', 'am-weather-effects' ),
                    'file'   => 'christmas/snowflake1.png',
                    'is_pro' => false,
                ),
                'snowflake2' => array(
                    'label'  => __( 'Snowflake 2', 'am-weather-effects' ),
                    'file'   => 'christmas/snowflake2.png',
                    'is_pro' => false,
                ),
                'snowflake3' => array(
                    'label'  => __( 'Snowflake 3', 'am-weather-effects' ),
                    'file'   => 'christmas/snowflake3.png',
                    'is_pro' => false,
                ),
                // Pro objects added via filter
                'ball' => array(
                    'label'  => __( 'Christmas Ball', 'am-weather-effects' ),
                    'file'   => 'christmas/ball.png',
                    'is_pro' => true,
                ),
                'bell' => array(
                    'label'  => __( 'Bell', 'am-weather-effects' ),
                    'file'   => 'christmas/bell.png',
                    'is_pro' => true,
                ),
                'candy' => array(
                    'label'  => __( 'Candy Cane', 'am-weather-effects' ),
                    'file'   => 'christmas/candy.png',
                    'is_pro' => true,
                ),
                'gift' => array(
                    'label'  => __( 'Gift Box', 'am-weather-effects' ),
                    'file'   => 'christmas/gift.png',
                    'is_pro' => true,
                ),
                'hat' => array(
                    'label'  => __( 'Santa Hat', 'am-weather-effects' ),
                    'file'   => 'christmas/hat.png',
                    'is_pro' => true,
                ),
                'ribbon' => array(
                    'label'  => __( 'Ribbon', 'am-weather-effects' ),
                    'file'   => 'christmas/ribbon.png',
                    'is_pro' => true,
                ),
                'santa' => array(
                    'label'  => __( 'Santa', 'am-weather-effects' ),
                    'file'   => 'christmas/santa.png',
                    'is_pro' => true,
                ),
                'sleigh' => array(
                    'label'  => __( 'Sleigh', 'am-weather-effects' ),
                    'file'   => 'christmas/sleigh.png',
                    'is_pro' => true,
                ),
                'snowman' => array(
                    'label'  => __( 'Snowman', 'am-weather-effects' ),
                    'file'   => 'christmas/snowman.png',
                    'is_pro' => true,
                ),
                'socks' => array(
                    'label'  => __( 'Stockings', 'am-weather-effects' ),
                    'file'   => 'christmas/socks.png',
                    'is_pro' => true,
                ),
                'star' => array(
                    'label'  => __( 'Star', 'am-weather-effects' ),
                    'file'   => 'christmas/star.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'winter' => array(
            'label'   => __( 'Winter', 'am-weather-effects' ),
            'icon'    => '❄️',
            'is_pro'  => false,
            'objects' => array(
                'snow1' => array(
                    'label'  => __( 'Snowfall 1', 'am-weather-effects' ),
                    'file'   => 'winter/snow1.png',
                    'is_pro' => false,
                ),
                'snow2' => array(
                    'label'  => __( 'Snowfall 2', 'am-weather-effects' ),
                    'file'   => 'winter/snow2.png',
                    'is_pro' => false,
                ),
                'snowflake_w1' => array(
                    'label'  => __( 'Snowflake', 'am-weather-effects' ),
                    'file'   => 'winter/snowflake1.png',
                    'is_pro' => false,
                ),
            ),
        ),

        'autumn' => array(
            'label'   => __( 'Autumn', 'am-weather-effects' ),
            'icon'    => '🍂',
            'is_pro'  => false,
            'objects' => array(
                'leaf1' => array(
                    'label'  => __( 'Leaf 1', 'am-weather-effects' ),
                    'file'   => 'autumn/leaf1.png',
                    'is_pro' => false,
                ),
                'leaf2' => array(
                    'label'  => __( 'Leaf 2', 'am-weather-effects' ),
                    'file'   => 'autumn/leaf2.png',
                    'is_pro' => false,
                ),
                'leaf3' => array(
                    'label'  => __( 'Leaf 3', 'am-weather-effects' ),
                    'file'   => 'autumn/leaf3.png',
                    'is_pro' => false,
                ),
            ),
        ),

        'rain' => array(
            'label'   => __( 'Rain', 'am-weather-effects' ),
            'icon'    => '🌧️',
            'is_pro'  => false,
            'objects' => array(
                'raindrop1' => array(
                    'label'  => __( 'Rain Drop 1', 'am-weather-effects' ),
                    'file'   => 'rain/raindrop1.png',
                    'is_pro' => false,
                ),
                'raindrop2' => array(
                    'label'  => __( 'Rain Drop 2', 'am-weather-effects' ),
                    'file'   => 'rain/raindrop2.png',
                    'is_pro' => false,
                ),
                'umbrella' => array(
                    'label'  => __( 'Umbrella', 'am-weather-effects' ),
                    'file'   => 'rain/umbrella.png',
                    'is_pro' => true,
                ),
                'cloud' => array(
                    'label'  => __( 'Cloud', 'am-weather-effects' ),
                    'file'   => 'rain/cloud.png',
                    'is_pro' => true,
                ),
            ),
        ),

        // ========== PRO SEASONS ==========

        'spring' => array(
            'label'   => __( 'Spring', 'am-weather-effects' ),
            'icon'    => '🌸',
            'is_pro'  => true,
            'objects' => array(
                'spring_leaf1' => array(
                    'label'  => __( 'Spring Leaf 1', 'am-weather-effects' ),
                    'file'   => 'spring/leaf1.png',
                    'is_pro' => true,
                ),
                'spring_leaf2' => array(
                    'label'  => __( 'Spring Leaf 2', 'am-weather-effects' ),
                    'file'   => 'spring/leaf2.png',
                    'is_pro' => true,
                ),
                'spring_leaf3' => array(
                    'label'  => __( 'Spring Leaf 3', 'am-weather-effects' ),
                    'file'   => 'spring/leaf3.png',
                    'is_pro' => true,
                ),
                'flower1' => array(
                    'label'  => __( 'Flower', 'am-weather-effects' ),
                    'file'   => 'spring/flower1.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'summer' => array(
            'label'   => __( 'Summer', 'am-weather-effects' ),
            'icon'    => '☀️',
            'is_pro'  => true,
            'objects' => array(
                'sun' => array(
                    'label'  => __( 'Sun', 'am-weather-effects' ),
                    'file'   => 'summer/sun.png',
                    'is_pro' => true,
                ),
                'beach_ball' => array(
                    'label'  => __( 'Beach Ball', 'am-weather-effects' ),
                    'file'   => 'summer/beach_ball.png',
                    'is_pro' => true,
                ),
                'palm' => array(
                    'label'  => __( 'Palm Leaf', 'am-weather-effects' ),
                    'file'   => 'summer/palm.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'halloween' => array(
            'label'   => __( 'Halloween', 'am-weather-effects' ),
            'icon'    => '🎃',
            'is_pro'  => true,
            'objects' => array(
                'ghost' => array(
                    'label'  => __( 'Ghost', 'am-weather-effects' ),
                    'file'   => 'halloween/ghost.png',
                    'is_pro' => true,
                ),
                'bat' => array(
                    'label'  => __( 'Bat', 'am-weather-effects' ),
                    'file'   => 'halloween/bat.png',
                    'is_pro' => true,
                ),
                'moon' => array(
                    'label'  => __( 'Moon', 'am-weather-effects' ),
                    'file'   => 'halloween/moon.png',
                    'is_pro' => true,
                ),
                'pumpkin' => array(
                    'label'  => __( 'Pumpkin', 'am-weather-effects' ),
                    'file'   => 'halloween/pumpkin.png',
                    'is_pro' => true,
                ),
                'spiderweb' => array(
                    'label'  => __( 'Spider Web', 'am-weather-effects' ),
                    'file'   => 'halloween/spiderweb.png',
                    'is_pro' => true,
                ),
                'witch' => array(
                    'label'  => __( 'Witch', 'am-weather-effects' ),
                    'file'   => 'halloween/witch.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'thanksgiving' => array(
            'label'   => __( 'Thanksgiving', 'am-weather-effects' ),
            'icon'    => '🦃',
            'is_pro'  => true,
            'objects' => array(
                'turkey' => array(
                    'label'  => __( 'Turkey', 'am-weather-effects' ),
                    'file'   => 'thanksgiving/turkey.png',
                    'is_pro' => true,
                ),
                'cornucopia' => array(
                    'label'  => __( 'Cornucopia', 'am-weather-effects' ),
                    'file'   => 'thanksgiving/cornucopia.png',
                    'is_pro' => true,
                ),
                'pumpkin_t' => array(
                    'label'  => __( 'Pumpkin', 'am-weather-effects' ),
                    'file'   => 'thanksgiving/pumpkin.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'valentine' => array(
            'label'   => __( "Valentine's Day", 'am-weather-effects' ),
            'icon'    => '💕',
            'is_pro'  => true,
            'objects' => array(
                'rose' => array(
                    'label'  => __( 'Rose', 'am-weather-effects' ),
                    'file'   => 'valentine/rose.png',
                    'is_pro' => true,
                ),
                'heart' => array(
                    'label'  => __( 'Heart', 'am-weather-effects' ),
                    'file'   => 'valentine/heart.png',
                    'is_pro' => true,
                ),
                'balloon_v' => array(
                    'label'  => __( 'Balloon', 'am-weather-effects' ),
                    'file'   => 'valentine/balloon.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'newyear' => array(
            'label'   => __( 'New Year', 'am-weather-effects' ),
            'icon'    => '🎆',
            'is_pro'  => true,
            'objects' => array(
                'balloon_ny' => array(
                    'label'  => __( 'Balloon', 'am-weather-effects' ),
                    'file'   => 'newyear/balloon.png',
                    'is_pro' => true,
                ),
                'celebration' => array(
                    'label'  => __( 'Celebration', 'am-weather-effects' ),
                    'file'   => 'newyear/celebration.png',
                    'is_pro' => true,
                ),
                'firework' => array(
                    'label'  => __( 'Firework', 'am-weather-effects' ),
                    'file'   => 'newyear/firework.png',
                    'is_pro' => true,
                ),
            ),
        ),

        'birthday' => array(
            'label'   => __( 'Birthday', 'am-weather-effects' ),
            'icon'    => '🎂',
            'is_pro'  => true,
            'objects' => array(
                'balloon_b' => array(
                    'label'  => __( 'Balloon', 'am-weather-effects' ),
                    'file'   => 'birthday/balloon.png',
                    'is_pro' => true,
                ),
                'cake' => array(
                    'label'  => __( 'Cake', 'am-weather-effects' ),
                    'file'   => 'birthday/cake.png',
                    'is_pro' => true,
                ),
                'confetti' => array(
                    'label'  => __( 'Confetti', 'am-weather-effects' ),
                    'file'   => 'birthday/confetti.png',
                    'is_pro' => true,
                ),
            ),
        ),
    );

    // Allow Pro addon to modify seasons data
    return apply_filters( 'amwe_seasons_data', $seasons );
}

/**
 * Get objects for a specific season
 *
 * @param string $season Season key
 * @return array
 */
function amwe_get_season_objects( $season ) {
    $seasons = amwe_get_seasons();

    if ( ! isset( $seasons[ $season ] ) ) {
        return array();
    }

    return $seasons[ $season ]['objects'];
}

/**
 * Check if a specific season is available (free or pro active)
 *
 * @param string $season Season key
 * @return bool
 */
function amwe_is_season_available( $season ) {
    $seasons = amwe_get_seasons();

    if ( ! isset( $seasons[ $season ] ) ) {
        return false;
    }

    // Free season — always available
    if ( ! $seasons[ $season ]['is_pro'] ) {
        return true;
    }

    // Pro season — only if pro is active
    return amwe_is_pro_active();
}

/**
 * Check if a specific object is available
 *
 * @param string $season Season key
 * @param string $object Object key
 * @return bool
 */
function amwe_is_object_available( $season, $object ) {
    $seasons = amwe_get_seasons();

    if ( ! isset( $seasons[ $season ]['objects'][ $object ] ) ) {
        return false;
    }

    $obj = $seasons[ $season ]['objects'][ $object ];

    if ( ! $obj['is_pro'] ) {
        return true;
    }

    return amwe_is_pro_active();
}

/**
 * Get image URL for a falling object
 * Checks pro addon directory first, then free plugin directory
 *
 * @param string $file Relative file path
 * @return string Full URL
 */
function amwe_get_object_image_url( $file ) {

    // Check if Pro addon provides the image
    $pro_url = apply_filters( 'amwe_object_image_url', '', $file );
    if ( ! empty( $pro_url ) ) {
        return $pro_url;
    }

    // Default: use free plugin assets
    return AMWE_PLUGIN_URL . 'assets/images/' . $file;
}

/**
 * Get only the available (usable) objects for a season
 * Filters out pro objects if pro is not active
 *
 * @param string $season Season key
 * @return array
 */
function amwe_get_available_objects( $season ) {
    $objects   = amwe_get_season_objects( $season );
    $available = array();

    foreach ( $objects as $key => $obj ) {
        if ( ! $obj['is_pro'] || amwe_is_pro_active() ) {
            $available[ $key ] = $obj;
        }
    }

    return $available;
}