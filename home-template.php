<?php
/*
Template Name: Home Slider
*/
get_header();

$slider_images = get_post_meta(get_the_ID(), '_slider_images', true);
$image_ids = $slider_images ? explode(',', $slider_images) : array();
?>

<div id="fullpage-slider-wrapper">
    <div id="fullpage-slider">
        <?php if (!empty($image_ids)): ?>
            <div id="slider-track">
                <?php 
                $total = count($image_ids);
                for ($i = 0; $i < 2; $i++):
                    $clone_id = $image_ids[$total - 2 + $i];
                    $clone_url = wp_get_attachment_image_url($clone_id, 'full');
                    if ($clone_url):
                ?>
                    <div class="slider-item slider-clone" style="background-image: url('<?php echo esc_url($clone_url); ?>');">
                    </div>
                <?php 
                    endif;
                endfor;
                ?>
                
                <?php foreach ($image_ids as $image_id): ?>
                    <?php $image_url = wp_get_attachment_image_url($image_id, 'full'); ?>
                    <?php if ($image_url): ?>
                        <div class="slider-item" style="background-image: url('<?php echo esc_url($image_url); ?>');">
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                
                <?php 
                for ($i = 0; $i < 2; $i++):
                    $clone_id = $image_ids[$i];
                    $clone_url = wp_get_attachment_image_url($clone_id, 'full');
                    if ($clone_url):
                ?>
                    <div class="slider-item slider-clone" style="background-image: url('<?php echo esc_url($clone_url); ?>');">
                    </div>
                <?php 
                    endif;
                endfor;
                ?>
            </div>

            <div class="container mx-auto absolute z-3 inset-0">
                <button id="prev-slide" class="slider-arrow">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/media/images/freccia-sinistra.png"
                        alt="Previous">
                </button>
    
                <button id="next-slide" class="slider-arrow right-0">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/media/images/freccia-destra.png" alt="Next">
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const track = document.getElementById('slider-track');
        const items = document.querySelectorAll('.slider-item:not(.slider-clone)');
        const nextBtn = document.getElementById('next-slide');
        const prevBtn = document.getElementById('prev-slide');

        if (!track || items.length === 0 || !nextBtn || !prevBtn) {
            return;
        }

        const total = items.length;
        let current = 2;
        let isTransitioning = false;
        
        track.style.transition = 'none';
        track.style.transform = 'translateX(-200%)';

        function showSlide(index) {
            track.style.transition = 'transform 0.5s ease-in-out';
            track.style.transform = 'translateX(-' + (index * 100) + '%)';
        }

        function resetPosition() {
            if (current <= 1) {
                setTimeout(() => {
                    track.style.transition = 'none';
                    current = current + total;
                    track.style.transform = 'translateX(-' + (current * 100) + '%)';
                    setTimeout(() => { isTransitioning = false; }, 50);
                }, 500);
            } else if (current >= total + 2) {
                setTimeout(() => {
                    track.style.transition = 'none';
                    current = current - total;
                    track.style.transform = 'translateX(-' + (current * 100) + '%)';
                    setTimeout(() => { isTransitioning = false; }, 50);
                }, 500);
            } else {
                setTimeout(() => { isTransitioning = false; }, 500);
            }
        }

        nextBtn.addEventListener('click', function () {
            if (isTransitioning) return;
            isTransitioning = true;
            current++;
            showSlide(current);
            resetPosition();
        });

        prevBtn.addEventListener('click', function () {
            if (isTransitioning) return;
            isTransitioning = true;
            current--;
            showSlide(current);
            resetPosition();
        });

        document.addEventListener('keydown', function (e) {
            if (isTransitioning) return;
            
            if (e.key === 'ArrowRight') {
                isTransitioning = true;
                current++;
                showSlide(current);
                resetPosition();
            } else if (e.key === 'ArrowLeft') {
                isTransitioning = true;
                current--;
                showSlide(current);
                resetPosition();
            }
        });
    });
</script>

<?php get_footer(); ?>