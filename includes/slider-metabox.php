<?php

function add_slider_images_metabox() {
    add_meta_box(
        'slider_images',
        'Carosello Home',
        'render_slider_images_metabox',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_slider_images_metabox');

function render_slider_images_metabox($post) {
    wp_nonce_field('slider_images_nonce', 'slider_images_nonce_field');
    $images = get_post_meta($post->ID, '_slider_images', true);
    $image_ids = $images ? explode(',', $images) : array();
    ?>
    <div id="slider-images-container">
        <ul id="slider-images-list">
            <?php foreach ($image_ids as $image_id): ?>
                <?php if ($image_id): ?>
                    <li data-id="<?php echo esc_attr($image_id); ?>">
                        <img src="<?php echo wp_get_attachment_image_url($image_id, 'thumbnail'); ?>">
                        <button type="button" class="remove-image">Rimuovi</button>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <button type="button" id="add-slider-image" class="button">Aggiungi foto al carosello</button>
        <input type="hidden" name="slider_images" id="slider_images_field" value="<?php echo esc_attr($images); ?>">
    </div>
    
    <style>
        #slider-images-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        #slider-images-list li {
            position: relative;
            border: 2px solid #ddd;
            padding: 5px;
            cursor: move;
            background: #f9f9f9;
        }
        #slider-images-list li img {
            display: block;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
        #slider-images-list li .remove-image {
            position: absolute;
            top: 10px;
            right: 10px;
            background: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
    
    <script>
        jQuery(document).ready(function($) {
            var frame;
            
            $('#add-slider-image').on('click', function(e) {
                e.preventDefault();
                
                if (frame) {
                    frame.open();
                    return;
                }
                
                frame = wp.media({
                    title: 'Select Slider Images',
                    button: { text: 'Add to Slider' },
                    multiple: true
                });
                
                frame.on('select', function() {
                    var attachments = frame.state().get('selection').toJSON();
                    attachments.forEach(function(attachment) {
                        var li = $('<li data-id="' + attachment.id + '">');
                        li.append('<img src="' + attachment.sizes.thumbnail.url + '">');
                        li.append('<button type="button" class="remove-image">Remove</button>');
                        $('#slider-images-list').append(li);
                    });
                    updateHiddenField();
                });
                
                frame.open();
            });
            
            $(document).on('click', '.remove-image', function() {
                $(this).closest('li').remove();
                updateHiddenField();
            });
            
            $('#slider-images-list').sortable({
                update: function() {
                    updateHiddenField();
                }
            });
            
            function updateHiddenField() {
                var ids = [];
                $('#slider-images-list li').each(function() {
                    ids.push($(this).data('id'));
                });
                $('#slider_images_field').val(ids.join(','));
            }
        });
    </script>
    <?php
}

function save_slider_images_metabox($post_id) {
    if (!isset($_POST['slider_images_nonce_field']) || !wp_verify_nonce($_POST['slider_images_nonce_field'], 'slider_images_nonce')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (isset($_POST['slider_images'])) {
        update_post_meta($post_id, '_slider_images', sanitize_text_field($_POST['slider_images']));
    }
}
add_action('save_post', 'save_slider_images_metabox');

function enqueue_admin_scripts($hook) {
    if ('post.php' !== $hook && 'post-new.php' !== $hook) {
        return;
    }
    
    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');
}
add_action('admin_enqueue_scripts', 'enqueue_admin_scripts');

function remove_home_editor() {
    if (isset($_GET['post'])) {
        $post_id = $_GET['post'];
        $template_file = get_post_meta($post_id, '_wp_page_template', true);
        
        if ('home-template.php' === $template_file) {
            remove_post_type_support('page', 'editor');
        }
    }
}
add_action('admin_init', 'remove_home_editor');