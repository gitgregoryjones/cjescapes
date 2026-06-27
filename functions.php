<?php
/**
 * CJ Escapes WordPress theme helpers.
 */

function cjescapes_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus(
        array(
            'primary' => __( 'Primary Navigation', 'cjescapes' ),
            'footer'  => __( 'Footer Navigation', 'cjescapes' ),
        )
    );
}
add_action( 'after_setup_theme', 'cjescapes_theme_setup' );

function cjescapes_enqueue_assets() {
    wp_enqueue_style( 'cjescapes-style', get_stylesheet_uri(), array(), '1.0.0' );
    wp_enqueue_script( 'cjescapes-navigation', get_template_directory_uri() . '/theme-navigation.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'cjescapes_enqueue_assets' );

function cjescapes_managed_image_url( $option_name, $fallback_relative_path ) {
    $attachment_id = absint( get_option( $option_name ) );
    $managed_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'full' ) : '';

    if ( $managed_url ) {
        return $managed_url;
    }

    if ( preg_match( '#^https?://#', $fallback_relative_path ) ) {
        return $fallback_relative_path;
    }

    return get_template_directory_uri() . '/' . ltrim( $fallback_relative_path, '/' );
}

function cjescapes_theme_image_options() {
    return array(
        'cjescapes_header_background_image_id' => array(
            'label'       => __( 'CJ Escapes Header Background Image', 'cjescapes' ),
            'description' => __( 'Background image used behind the shared site header/navigation.', 'cjescapes' ),
        ),
        'cjescapes_header_mobile_logo_image_id' => array(
            'label'       => __( 'CJ Escapes Mobile Header Logo', 'cjescapes' ),
            'description' => __( 'Logo image shown in the mobile header.', 'cjescapes' ),
        ),
        'cjescapes_header_desktop_logo_image_id' => array(
            'label'       => __( 'CJ Escapes Desktop Header Logo', 'cjescapes' ),
            'description' => __( 'Round logo image shown in the desktop header.', 'cjescapes' ),
        ),
        'cjescapes_home_hero_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Hero Image', 'cjescapes' ),
            'description' => __( 'Full-screen animated/background image at the top of the CJ Travel Escapes template.', 'cjescapes' ),
        ),
        'cjescapes_home_about_background_image_id' => array(
            'label'       => __( 'CJ Travel Escapes About Background Image', 'cjescapes' ),
            'description' => __( 'Background image behind the About Chandra section.', 'cjescapes' ),
        ),
        'cjescapes_home_advisor_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Advisor Image', 'cjescapes' ),
            'description' => __( 'Portrait/decorative advisor image in the About section.', 'cjescapes' ),
        ),
        'cjescapes_home_honeymoon_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Honeymoon Card Image', 'cjescapes' ),
            'description' => __( 'Image used for the romantic honeymoon service card.', 'cjescapes' ),
        ),

        'cjescapes_home_destination_card_background_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Destination Card Background Image', 'cjescapes' ),
            'description' => __( 'Decorative background image used by one of the destination card overlays.', 'cjescapes' ),
        ),
        'cjescapes_home_hero_overlay_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Hero Overlay Image', 'cjescapes' ),
            'description' => __( 'Legacy decorative hero overlay image option; the main hero now uses CJ Travel Escapes Hero Image.', 'cjescapes' ),
        ),
        'cjescapes_home_chandra_large_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Chandra Large Image', 'cjescapes' ),
            'description' => __( 'Large Chandra image used in the upper content section.', 'cjescapes' ),
        ),
        'cjescapes_home_services_background_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Services Background Image', 'cjescapes' ),
            'description' => __( 'Background image behind the services section.', 'cjescapes' ),
        ),
        'cjescapes_home_beach_icon_background_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Beach Icon Background Image', 'cjescapes' ),
            'description' => __( 'Small background image used behind the beach service icon.', 'cjescapes' ),
        ),
        'cjescapes_home_honeymoon_icon_background_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Honeymoon Icon Background Image', 'cjescapes' ),
            'description' => __( 'Small background image used behind the honeymoon service icon.', 'cjescapes' ),
        ),
        'cjescapes_home_turks_caicos_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Turks & Caicos Feature Image', 'cjescapes' ),
            'description' => __( 'Image used for the Turks & Caicos featured destination card.', 'cjescapes' ),
        ),
        'cjescapes_home_st_lucia_image_id' => array(
            'label'       => __( 'CJ Travel Escapes St. Lucia Feature Image', 'cjescapes' ),
            'description' => __( 'Image used for the St. Lucia featured destination card.', 'cjescapes' ),
        ),
        'cjescapes_home_dubai_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Dubai Feature Image', 'cjescapes' ),
            'description' => __( 'Image used for the Dubai featured destination card.', 'cjescapes' ),
        ),
        'cjescapes_home_cruise_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Cruise Card Image', 'cjescapes' ),
            'description' => __( 'Image used for the luxury cruise service card.', 'cjescapes' ),
        ),
        'cjescapes_home_beach_resort_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Beach Resort Card Image', 'cjescapes' ),
            'description' => __( 'Image used for the beach resort service card.', 'cjescapes' ),
        ),
        'cjescapes_home_group_travel_image_id' => array(
            'label'       => __( 'CJ Travel Escapes Group Travel Card Image', 'cjescapes' ),
            'description' => __( 'Image used for the group travel service card.', 'cjescapes' ),
        ),
    );
}

function cjescapes_register_theme_image_settings() {
    foreach ( cjescapes_theme_image_options() as $option_name => $field ) {
        register_setting(
            'cjescapes_theme_images',
            $option_name,
            array(
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
                'default'           => 0,
            )
        );
    }
}
add_action( 'admin_init', 'cjescapes_register_theme_image_settings' );

function cjescapes_theme_images_admin_page() {
    add_theme_page(
        __( 'Results Theme Images', 'cjescapes' ),
        __( 'Results Theme Images', 'cjescapes' ),
        'manage_options',
        'cjescapes-theme-images',
        'cjescapes_render_theme_images_admin_page'
    );
}
add_action( 'admin_menu', 'cjescapes_theme_images_admin_page' );

function cjescapes_admin_assets( $hook ) {
    if ( 'appearance_page_cjescapes-theme-images' !== $hook ) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script( 'cjescapes-theme-images-admin', get_template_directory_uri() . '/theme-images-admin.js', array( 'jquery' ), '1.0.0', true );
}
add_action( 'admin_enqueue_scripts', 'cjescapes_admin_assets' );

function cjescapes_render_theme_images_admin_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Results Theme Images', 'cjescapes' ); ?></h1>
        <p><?php esc_html_e( 'Use these media fields to manage one-off images used by converted page templates.', 'cjescapes' ); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields( 'cjescapes_theme_images' ); ?>
            <table class="form-table" role="presentation">
                <tbody>
                    <?php foreach ( cjescapes_theme_image_options() as $option_name => $field ) : ?>
                        <?php
                        $attachment_id = absint( get_option( $option_name ) );
                        $preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
                        ?>
                        <tr>
                            <th scope="row"><label for="<?php echo esc_attr( $option_name ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
                            <td>
                                <input type="hidden" class="cjescapes-image-id" id="<?php echo esc_attr( $option_name ); ?>" name="<?php echo esc_attr( $option_name ); ?>" value="<?php echo esc_attr( $attachment_id ); ?>">
                                <div class="cjescapes-image-preview" style="margin-bottom:10px;">
                                    <?php if ( $preview_url ) : ?>
                                        <img src="<?php echo esc_url( $preview_url ); ?>" alt="" style="max-width:220px;height:auto;">
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="button cjescapes-select-image"><?php esc_html_e( 'Select Image', 'cjescapes' ); ?></button>
                                <button type="button" class="button cjescapes-remove-image"><?php esc_html_e( 'Remove Image', 'cjescapes' ); ?></button>
                                <p class="description"><?php echo esc_html( $field['description'] ); ?></p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

function cjescapes_register_service_post_type() {
    register_post_type(
        'cj_service_card',
        array(
            'labels' => array(
                'name'          => __( 'CJ Service Cards', 'cjescapes' ),
                'singular_name' => __( 'CJ Service Card', 'cjescapes' ),
                'add_new_item'  => __( 'Add New CJ Service Card', 'cjescapes' ),
                'edit_item'     => __( 'Edit CJ Service Card', 'cjescapes' ),
            ),
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'menu_label'   => __( 'CJ Service Cards', 'cjescapes' ),
            'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
        )
    );
}
add_action( 'init', 'cjescapes_register_service_post_type' );

function cjescapes_service_card_meta_boxes() {
    add_meta_box(
        'cjescapes_service_card_details',
        __( 'Service Card Details', 'cjescapes' ),
        'cjescapes_render_service_card_meta_box',
        'cj_service_card',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'cjescapes_service_card_meta_boxes' );

function cjescapes_render_service_card_meta_box( $post ) {
    wp_nonce_field( 'cjescapes_save_service_card_details', 'cjescapes_service_card_nonce' );
    $short_description = get_post_meta( $post->ID, '_cjescapes_service_short_description', true );
    $button_text       = get_post_meta( $post->ID, '_cjescapes_service_button_text', true );
    $button_url        = get_post_meta( $post->ID, '_cjescapes_service_button_url', true );
    ?>
    <p><?php esc_html_e( 'Use Featured Image for the card image. Use Page Attributes → Order to control display order. Use the main editor for the full text/body.', 'cjescapes' ); ?></p>
    <p>
        <label for="cjescapes_service_short_description"><strong><?php esc_html_e( 'Short Description', 'cjescapes' ); ?></strong></label><br>
        <textarea id="cjescapes_service_short_description" name="cjescapes_service_short_description" rows="3" style="width:100%;"><?php echo esc_textarea( $short_description ); ?></textarea>
    </p>
    <p>
        <label for="cjescapes_service_button_text"><strong><?php esc_html_e( 'Button Text', 'cjescapes' ); ?></strong></label><br>
        <input type="text" id="cjescapes_service_button_text" name="cjescapes_service_button_text" value="<?php echo esc_attr( $button_text ); ?>" style="width:100%;">
    </p>
    <p>
        <label for="cjescapes_service_button_url"><strong><?php esc_html_e( 'Button URL', 'cjescapes' ); ?></strong></label><br>
        <input type="url" id="cjescapes_service_button_url" name="cjescapes_service_button_url" value="<?php echo esc_url( $button_url ); ?>" style="width:100%;">
    </p>
    <?php
}

function cjescapes_save_service_card_details( $post_id ) {
    if ( ! isset( $_POST['cjescapes_service_card_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cjescapes_service_card_nonce'] ) ), 'cjescapes_save_service_card_details' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(
        '_cjescapes_service_short_description' => 'cjescapes_service_short_description',
        '_cjescapes_service_button_text'       => 'cjescapes_service_button_text',
        '_cjescapes_service_button_url'        => 'cjescapes_service_button_url',
    );

    foreach ( $fields as $meta_key => $post_key ) {
        $value = isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '';
        update_post_meta( $post_id, $meta_key, $value );
    }
}
add_action( 'save_post_cj_service_card', 'cjescapes_save_service_card_details' );
