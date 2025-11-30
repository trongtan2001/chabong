<?php
add_action('wp_body_open', 'preloader_spinner_with_logo');
add_action('wp_footer', 'page_transition_effect');
function preloader_spinner_with_logo() {
    ?>
    <div id="page-preloader" class="preloader-active">
        <div class="preloader-wrapper">
            <div class="spinner-logo">
                <?php 
                // Thay đổi URL logo của bạn ở đây
                // $logo_url = get_stylesheet_directory_uri() . 'http://localhost/chabong/wp-content/uploads/2025/11/img_home_feature_1.png';
                $logo_url = 'http://localhost/chabong/wp-content/uploads/2025/11/img_home_feature_1.png';
                // Hoặc dùng logo của site
                $custom_logo_id = get_theme_mod('custom_logo');
                if ($custom_logo_id) {
                    $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
                }
                ?>
                <img src="<?php echo esc_url($logo_url); ?>" alt="Loading" class="preloader-logo">
                <div class="spinner-ring"></div>
            </div>
            <p class="loading-text">Đang tải...</p>
        </div>
    </div>

    <style>
    #page-preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #ffffff;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    #page-preloader.preloader-hidden {
        opacity: 0;
        visibility: hidden;
    }

    .preloader-wrapper {
        text-align: center;
    }

    .spinner-logo {
        position: relative;
        width: 100px;
        height: 100px;
        margin: 0 auto 20px;
    }

    .preloader-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation: logoFade 2s ease-in-out infinite;
    }

    .spinner-ring {
        width: 100px;
        height: 100px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #e74c3c;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes logoFade {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .loading-text {
        color: #333;
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        animation: textPulse 1.5s ease-in-out infinite;
    }

    @keyframes textPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    </style>

    <script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            const preloader = document.getElementById('page-preloader');
            if (preloader) {
                preloader.classList.add('preloader-hidden');
                setTimeout(function() {
                    preloader.remove();
                }, 500);
            }
        }, 300);
    });
    </script>
    <?php
}