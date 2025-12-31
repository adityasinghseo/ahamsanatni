<?php
/**
 * Custom Metaboxes for Yagya Post Type
 */

function yagya_add_custom_box() {
    add_meta_box(
        'yagya_details_box',           // Unique ID
        'Yagya Details & Seva Options', // Box Title
        'yagya_custom_box_html',       // Content Callback
        'yagya'                        // Post Type
    );
}
add_action( 'add_meta_boxes', 'yagya_add_custom_box' );

function yagya_custom_box_html( $post ) {
    // Nonce for verification
    wp_nonce_field( 'yagya_save_meta_box_data', 'yagya_meta_box_nonce' );

    // Fetch existing values
    $subtitle   = get_post_meta( $post->ID, 'yagya_subtitle', true );
    $date       = get_post_meta( $post->ID, 'yagya_date', true );
    $time       = get_post_meta( $post->ID, 'yagya_time', true );
    $location   = get_post_meta( $post->ID, 'yagya_location', true );
    $helpline   = get_post_meta( $post->ID, 'yagya_helpline', true );
    $desc_short = get_post_meta( $post->ID, 'yagya_description', true );

    // Seva 1
    $s1_title = get_post_meta( $post->ID, 'seva_1_title', true );
    $s1_price = get_post_meta( $post->ID, 'seva_1_price', true );
    $s1_desc  = get_post_meta( $post->ID, 'seva_1_desc', true );
    $s1_inc   = get_post_meta( $post->ID, 'seva_1_includes', true );

    // Seva 2
    $s2_title = get_post_meta( $post->ID, 'seva_2_title', true );
    $s2_price = get_post_meta( $post->ID, 'seva_2_price', true );
    $s2_desc  = get_post_meta( $post->ID, 'seva_2_desc', true );
    $s2_inc   = get_post_meta( $post->ID, 'seva_2_includes', true );

    // Seva 3
    $s3_title = get_post_meta( $post->ID, 'seva_3_title', true );
    $s3_price = get_post_meta( $post->ID, 'seva_3_price', true );
    $s3_desc  = get_post_meta( $post->ID, 'seva_3_desc', true );
    $s3_inc   = get_post_meta( $post->ID, 'seva_3_includes', true );
    ?>
    <style>
        .yagya-row { display: flex; gap: 20px; margin-bottom: 15px; }
        .yagya-col { flex: 1; }
        .yagya-col label { display: block; font-weight: bold; margin-bottom: 5px; }
        .yagya-col input, .yagya-col textarea { width: 100%; }
        .seva-section { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; background: #f9f9f9; }
        .seva-section h4 { margin-top: 0; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
    </style>

    <h3>Basic Information</h3>
    <div class="yagya-row">
        <div class="yagya-col">
            <label>Subtitle / Tagline</label>
            <input type="text" name="yagya_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" placeholder="e.g. Those who perform Yagya attain peace">
        </div>
    </div>
    <div class="yagya-row">
        <div class="yagya-col">
            <label>Date</label>
            <input type="text" name="yagya_date" value="<?php echo esc_attr( $date ); ?>" placeholder="e.g. 12 Jan 2026">
        </div>
        <div class="yagya-col">
            <label>Time</label>
            <input type="text" name="yagya_time" value="<?php echo esc_attr( $time ); ?>" placeholder="e.g. 10:00 AM">
        </div>
    </div>
    <div class="yagya-row">
        <div class="yagya-col">
            <label>Location</label>
            <input type="text" name="yagya_location" value="<?php echo esc_attr( $location ); ?>" placeholder="e.g. Temple Name, City">
        </div>
        <div class="yagya-col">
            <label>Helpline</label>
            <input type="text" name="yagya_helpline" value="<?php echo esc_attr( $helpline ); ?>" placeholder="e.g. +91 98765 43210">
        </div>
    </div>
    <div class="yagya-row">
         <div class="yagya-col">
            <label>Short Description (Hero/Intro)</label>
            <textarea name="yagya_description" rows="3"><?php echo esc_textarea( $desc_short ); ?></textarea>
        </div>
    </div>

    <h3>Seva Options (Booking Cards)</h3>
    <p><i>Leave blank to hide a card. Separate 'Includes' with commas.</i></p>

    <div class="seva-section">
        <h4>Seva Option 1 (Basic)</h4>
        <div class="yagya-row">
            <div class="yagya-col"><label>Title</label><input type="text" name="seva_1_title" value="<?php echo esc_attr($s1_title); ?>"></div>
            <div class="yagya-col"><label>Price</label><input type="text" name="seva_1_price" value="<?php echo esc_attr($s1_price); ?>"></div>
        </div>
        <div class="yagya-row">
            <div class="yagya-col"><label>Description</label><input type="text" name="seva_1_desc" value="<?php echo esc_attr($s1_desc); ?>"></div>
        </div>
        <div class="yagya-row">
            <div class="yagya-col"><label>Includes (comma separated)</label><input type="text" name="seva_1_includes" value="<?php echo esc_attr($s1_inc); ?>" placeholder="e.g. Sankalpa, Prasad"></div>
        </div>
    </div>

    <div class="seva-section">
        <h4>Seva Option 2 (Standard)</h4>
        <div class="yagya-row">
            <div class="yagya-col"><label>Title</label><input type="text" name="seva_2_title" value="<?php echo esc_attr($s2_title); ?>"></div>
            <div class="yagya-col"><label>Price</label><input type="text" name="seva_2_price" value="<?php echo esc_attr($s2_price); ?>"></div>
        </div>
        <div class="yagya-row">
            <div class="yagya-col"><label>Description</label><input type="text" name="seva_2_desc" value="<?php echo esc_attr($s2_desc); ?>"></div>
        </div>
        <div class="yagya-row">
            <div class="yagya-col"><label>Includes (comma separated)</label><input type="text" name="seva_2_includes" value="<?php echo esc_attr($s2_inc); ?>"></div>
        </div>
    </div>

    <div class="seva-section">
        <h4>Seva Option 3 (Premium)</h4>
        <div class="yagya-row">
            <div class="yagya-col"><label>Title</label><input type="text" name="seva_3_title" value="<?php echo esc_attr($s3_title); ?>"></div>
            <div class="yagya-col"><label>Price</label><input type="text" name="seva_3_price" value="<?php echo esc_attr($s3_price); ?>"></div>
        </div>
        <div class="yagya-row">
            <div class="yagya-col"><label>Description</label><input type="text" name="seva_3_desc" value="<?php echo esc_attr($s3_desc); ?>"></div>
        </div>
        <div class="yagya-row">
            <div class="yagya-col"><label>Includes (comma separated)</label><input type="text" name="seva_3_includes" value="<?php echo esc_attr($s3_inc); ?>"></div>
        </div>
    </div>

    <?php
}

function yagya_save_meta_box_data( $post_id ) {
    if ( ! isset( $_POST['yagya_meta_box_nonce'] ) || ! wp_verify_nonce( $_POST['yagya_meta_box_nonce'], 'yagya_save_meta_box_data' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = [
        'yagya_subtitle', 'yagya_date', 'yagya_time', 'yagya_location', 'yagya_helpline', 'yagya_description',
        'seva_1_title', 'seva_1_price', 'seva_1_desc', 'seva_1_includes',
        'seva_2_title', 'seva_2_price', 'seva_2_desc', 'seva_2_includes',
        'seva_3_title', 'seva_3_price', 'seva_3_desc', 'seva_3_includes'
    ];

    foreach ( $fields as $field ) {
        if ( isset( $_POST[$field] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( $_POST[$field] ) );
        }
    }
}
add_action( 'save_post', 'yagya_save_meta_box_data' );
