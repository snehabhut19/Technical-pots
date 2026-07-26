<?php
/* Template Name: Home */
get_header();
?>

  <main>
    <!-- ==========================================================================
         2. Hero Slider (ACF: home_banner)
         ========================================================================== -->
    <?php
      $home_banner = get_field('home_banner');
      $slides      = $home_banner['slides'] ?? false;
    ?>
    <section class="hero-slider-section" id="home">
      <div class="hero-carousel">
        <?php if ( $slides ) : ?>
          <?php foreach ( $slides as $index => $slide ) :
            $image       = $slide['images'] ?? '';
            $title       = $slide['title'] ?? '';
            $description = $slide['description'] ?? '';
            $is_active   = ( $index === 0 ) ? '' : 'style="display: none;"';
            $bg_url      = is_array( $image ) ? ( $image['url'] ?? '' ) : $image;
            if ( ! $bg_url ) {
              $bg_url = get_template_directory_uri() . '/images/hero-1.jpg';
            }
          ?>
            <div class="hero-slide-item" <?php echo $is_active; ?>>
              <img src="<?php echo esc_url( $bg_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="hero-slide-bg" loading="<?php echo ($index === 0) ? 'eager' : 'lazy'; ?>">
              <div class="hero-overlay"></div>
              <div class="hero-content">
                <?php if ( $title ) : ?>
                  <h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>
                <?php endif; ?>
                <?php if ( $description ) : ?>
                  <p class="hero-subtitle"><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
                <?php if ( count( $slides ) > 1 ) : ?>
                  <div class="slider-dots-container">
                    <?php foreach ( $slides as $dot_index => $dot ) : ?>
                      <span class="slider-dot <?php echo ( $dot_index === $index ) ? 'active' : ''; ?>"></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>

          <?php if ( count( $slides ) > 1 ) : ?>
            <button class="carousel-btn carousel-btn-prev" aria-label="Previous Slide">
              <i class="bi bi-chevron-left"></i>
            </button>
            <button class="carousel-btn carousel-btn-next" aria-label="Next Slide">
              <i class="bi bi-chevron-right"></i>
            </button>
          <?php endif; ?>

        <?php else : ?>
          <!-- Fallback Slide 1 -->
          <div class="hero-slide-item">
            <img src="<?php echo get_template_directory_uri(); ?>/images/hero-1.jpg" alt="Mumbai Campus Skyline" class="hero-slide-bg" loading="eager">
            <div class="hero-overlay"></div>
            <div class="hero-content">
              <h1 class="hero-title">Join the University of Aberdeen in India</h1>
              <p class="hero-subtitle">
                The University of Aberdeen is launching its Mumbai campus in September 2026. Offers undergraduate and postgraduate programmes in Business, Computing, and Engineering.
              </p>
              <div class="slider-dots-container">
                <span class="slider-dot active"></span>
                <span class="slider-dot"></span>
              </div>
            </div>
          </div>

          <!-- Fallback Slide 2 -->
          <div class="hero-slide-item" style="display: none;">
            <img src="<?php echo get_template_directory_uri(); ?>/images/hero-2.jpg" alt="500 Years of Academic Excellence" class="hero-slide-bg" loading="lazy">
            <div class="hero-overlay"></div>
            <div class="hero-content">
              <h1 class="hero-title">500+ Years of Academic Excellence</h1>
              <p class="hero-subtitle">
                Experience world-class Scottish higher education in India's commercial hub with international degree mobility and global career opportunities.
              </p>
              <div class="slider-dots-container">
                <span class="slider-dot"></span>
                <span class="slider-dot active"></span>
              </div>
            </div>
          </div>

          <!-- Navigation Buttons -->
          <button class="carousel-btn carousel-btn-prev" aria-label="Previous Slide">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button class="carousel-btn carousel-btn-next" aria-label="Next Slide">
            <i class="bi bi-chevron-right"></i>
          </button>
        <?php endif; ?>
      </div>
    </section>

    <!-- ==========================================================================
         3. Statistics Cards (ACF: stat_cards > cards repeater)
         ========================================================================== -->
    <?php
      $stat_cards = get_field('stat_cards');
      $cards      = $stat_cards['cards'] ?? false;
    ?>
    <section class="stats-section">
      <div class="container">
        <div class="row g-4">
          <?php if ( $cards ) : ?>
            <?php foreach ( $cards as $idx => $card ) :
              $card_image       = $card['image'] ?? '';
              $card_title       = $card['title'] ?? '';
              $card_description = $card['description'] ?? '';
              $card_img_url     = is_array( $card_image ) ? ( $card_image['url'] ?? '' ) : $card_image;
              $card_img_alt     = is_array( $card_image ) ? ( $card_image['alt'] ?? $card_title ) : $card_title;
            ?>
              <div class="col-lg-4 col-md-4">
                <div class="stat-card">
                  <?php if ( $card_img_url ) : ?>
                    <img src="<?php echo esc_url( $card_img_url ); ?>" alt="<?php echo esc_attr( $card_img_alt ); ?>" class="stat-card-img" loading="lazy">
                  <?php endif; ?>
                  <div class="stat-card-body">
                    
                    <?php if ( $card_title ) : ?>
                      <h3 class="stat-title"><?php echo esc_html( $card_title ); ?></h3>
                    <?php endif; ?>
                    <?php if ( $card_description ) : ?>
                      <p class="stat-desc"><?php echo esc_html( $card_description ); ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else : ?>
            <!-- Fallback Stat Cards -->
            <div class="col-lg-4 col-md-4">
              <div class="stat-card">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stat-1.jpg" alt="Aberdeen Campus Architecture" class="stat-card-img" loading="lazy">
                <div class="stat-card-body">
                  <span class="stat-number">#1</span>
                  <h3 class="stat-title">500+</h3>
                  <p class="stat-desc">years of history and academic excellence</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4">
              <div class="stat-card">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stat-2.jpg" alt="Guardian University Guide Top 15" class="stat-card-img" loading="lazy">
                <div class="stat-card-body">
                  <span class="stat-number">#2</span>
                  <h3 class="stat-title">Top 15</h3>
                  <p class="stat-desc">UK University (Guardian University Guide 2024)</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4">
              <div class="stat-card">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stat-3.jpg" alt="Student Satisfaction NSS" class="stat-card-img" loading="lazy">
                <div class="stat-card-body">
                  <span class="stat-number">#3</span>
                  <h3 class="stat-title">#2</h3>
                  <p class="stat-desc">in the UK for Student Satisfaction (NSS 2023)</p>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ==========================================================================
         4. Why Choose Aberdeen (ACF: why_choose > why_choose_box repeater)
         ========================================================================== -->
    <?php
      $why_choose  = get_field('why_choose');
      $why_title   = $why_choose['why_choose_main_title'] ?? '';
      $why_desc    = $why_choose['why_choose_description'] ?? '';
      $why_boxes   = $why_choose['why_choose_box'] ?? false;
    ?>
    <?php if ( $why_choose ) : ?>
      <section class="why-choose-section" id="about">
        <div class="container">
          <?php if ( $why_title ) : ?>
            <h2 class="section-title"><?php echo esc_html( $why_title ); ?></h2>
            <div class="yellow-bar"></div>
          <?php endif; ?>
          <?php if ( $why_desc ) : ?>
            <p class="text-center mb-5" style="max-width: 700px; margin: 0 auto; color: var(--text-muted);">
              <?php echo esc_html( $why_desc ); ?>
            </p>
          <?php endif; ?>

          <?php if ( $why_boxes ) : ?>
            <div class="row g-4">
              <?php foreach ( $why_boxes as $box ) :
                $box_image       = $box['box_image'] ?? '';
                $box_title       = $box['box_title'] ?? '';
                $box_description = $box['box_description'] ?? '';
                $box_img_url      = is_array( $box_image ) ? ( $box_image['url'] ?? '' ) : $box_image;
                $box_img_alt      = is_array( $box_image ) ? ( $box_image['alt'] ?? $box_title ) : $box_title;
              ?>
                <div class="col-lg-4 col-md-6">
                  <div class="choose-card">
                    <?php if ( $box_img_url ) : ?>
                      <img src="<?php echo esc_url( $box_img_url ); ?>" alt="<?php echo esc_attr( $box_img_alt ); ?>" class="choose-card-img" loading="lazy">
                    <?php endif; ?>
                    <div class="choose-card-body">
                      <?php if ( $box_title ) : ?>
                        <h3 class="choose-card-title"><?php echo esc_html( $box_title ); ?></h3>
                      <?php endif; ?>
                      <?php if ( $box_description ) : ?>
                        <p class="choose-card-desc"><?php echo esc_html( $box_description ); ?></p>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         5. Discover Aberdeen Mumbai (ACF: discover_section)
         ========================================================================== -->
    <?php
      $discover        = get_field('discover_section');
      $discover_title  = $discover['discover_title'] ?? '';
      $discover_detail = $discover['discover_detail'] ?? '';
      $discover_video  = $discover['discover_video_url'] ?? '';

      $youtube_id = '';
      if ( $discover_video ) {
        if ( preg_match( '/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{11})/', $discover_video, $matches ) ) {
          $youtube_id = $matches[1];
        }
      }

      $thumbnail_url = $youtube_id
        ? 'https://img.youtube.com/vi/' . $youtube_id . '/maxresdefault.jpg'
        : get_template_directory_uri() . '/images/video-thumb.jpg';

      $embed_url = $youtube_id
        ? 'https://www.youtube.com/embed/' . $youtube_id . '?autoplay=1&rel=0'
        : $discover_video;
    ?>
    <?php if ( $discover ) : ?>
      <section class="discover-mumbai-section">
        <div class="container">
          <?php if ( $discover_title ) : ?>
            <h2 class="section-title"><?php echo esc_html( $discover_title ); ?></h2>
            <div class="yellow-bar"></div>
          <?php endif; ?>
          <?php if ( $discover_detail ) : ?>
            <p class="discover-text"><?php echo esc_html( $discover_detail ); ?></p>
          <?php endif; ?>

          <?php if ( $discover_video ) : ?>
            <div class="video-container" id="discoverVideoBtn" title="Play Video" data-video-embed="<?php echo esc_url( $embed_url ); ?>">
              <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $discover_title ); ?> Video Thumbnail" class="video-thumbnail" loading="lazy">
              <div class="play-btn-overlay"></div>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         6. Our Programmes (ACF: our_programs > programs repeater)
         ========================================================================== -->
    <?php
      $our_programs            = get_field('our_programs');
      $our_programs_main_title = $our_programs['our_programs_main_title'] ?? '';
      $programs                = $our_programs['programs'] ?? false;
    ?>
    <?php if ( $programs ) : ?>
      <section class="programmes-section" id="programmes">
        <div class="container">
          <?php if ( $our_programs_main_title ) : ?>
            <h2 class="section-title light-text"><?php echo esc_html( $our_programs_main_title ); ?></h2>
            <div class="yellow-bar"></div>
          <?php endif; ?>

          <div class="row g-4 mt-2">
            <?php foreach ( $programs as $program ) :
              $prog_image       = $program['images'] ?? '';
              $prog_title       = $program['title'] ?? '';
              $prog_description = $program['description'] ?? '';
              $prog_link        = $program['link'] ?? '';

              $prog_img_url = is_array( $prog_image ) ? ( $prog_image['url'] ?? '' ) : $prog_image;
              $prog_img_alt = is_array( $prog_image ) ? ( $prog_image['alt'] ?? $prog_title ) : $prog_title;

              $link_url    = is_array( $prog_link ) ? ( $prog_link['url'] ?? '' ) : $prog_link;
              $link_title  = is_array( $prog_link ) ? ( $prog_link['title'] ?? 'Read More' ) : 'Read More';
              $link_target = is_array( $prog_link ) ? ( $prog_link['target'] ?? '_self' ) : '_self';
            ?>
              <div class="col-lg-6 col-md-6">
                <div class="programme-card">
                  <?php if ( $prog_img_url ) : ?>
                    <img src="<?php echo esc_url( $prog_img_url ); ?>" alt="<?php echo esc_attr( $prog_img_alt ); ?>" class="programme-card-img" loading="lazy">
                  <?php endif; ?>
                  <div class="programme-card-body">
                    <?php if ( $prog_title ) : ?>
                      <h3 class="programme-card-title"><?php echo esc_html( $prog_title ); ?></h3>
                      <div class="programme-title-underline"></div>
                    <?php endif; ?>
                    <?php if ( $prog_description ) : ?>
                      <p class="programme-card-desc"><?php echo esc_html( $prog_description ); ?></p>
                    <?php endif; ?>
                    <?php if ( $link_url ) : ?>
                      <div class="programme-link-row">
                        <a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>" class="programme-link">
                          <span><?php echo esc_html( $link_title ? $link_title : 'See More' ); ?></span>
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         7. Careers & Employability (ACF: careers)
         ========================================================================== -->
    <?php
      $careers         = get_field('careers');
      $careers_title   = $careers['careers_main_title'] ?? '';
      $careers_image   = $careers['careers_image'] ?? '';
      $careers_details = $careers['careers_details'] ?? '';
      $careers_button  = $careers['careers_button'] ?? '';

      $careers_img_url = is_array( $careers_image ) ? ( $careers_image['url'] ?? '' ) : $careers_image;
      $careers_img_alt = is_array( $careers_image ) ? ( $careers_image['alt'] ?? $careers_title ) : $careers_title;

      $careers_link_url    = is_array( $careers_button ) ? ( $careers_button['url'] ?? '' ) : $careers_button;
      $careers_link_title  = is_array( $careers_button ) ? ( $careers_button['title'] ?? 'Read More' ) : 'Read More';
      $careers_link_target = is_array( $careers_button ) ? ( $careers_button['target'] ?? '_self' ) : '_self';
    ?>
    <?php if ( $careers ) : ?>
      <section class="careers-section">
        <div class="container">
          <?php if ( $careers_title ) : ?>
            <h2 class="section-title"><?php echo esc_html( $careers_title ); ?></h2>
            <div class="yellow-bar"></div>
          <?php endif; ?>

          <div class="row align-items-center mt-4">
            <div class="col-lg-6">
              <?php if ( $careers_img_url ) : ?>
                <img src="<?php echo esc_url( $careers_img_url ); ?>" alt="<?php echo esc_attr( $careers_img_alt ); ?>" class="careers-img" loading="lazy">
              <?php endif; ?>
            </div>
            <div class="col-lg-6">
              <div class="careers-content">
                <?php if ( $careers_details ) : ?>
                  <div class="careers-text"><?php echo wp_kses_post( $careers_details ); ?></div>
                <?php endif; ?>

                <?php if ( $careers_link_url ) : ?>
                  <a href="<?php echo esc_url( $careers_link_url ); ?>" target="<?php echo esc_attr( $careers_link_target ); ?>" class="btn btn-yellow mt-2">
                    <?php echo esc_html( $careers_link_title ); ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         8. CTA Banner (ACF: cta)
         ========================================================================== -->
    <?php
      $cta             = get_field('cta');
      $cta_image       = $cta['cta_image'] ?? '';
      $cta_title       = $cta['cta_title'] ?? '';
      $cta_description = $cta['cta_description'] ?? '';
      $cta_button      = $cta['cta_button'] ?? '';

      $cta_img_url = is_array( $cta_image ) ? ( $cta_image['url'] ?? '' ) : $cta_image;
      $cta_img_alt = is_array( $cta_image ) ? ( $cta_image['alt'] ?? $cta_title ) : $cta_title;

      $cta_link_url    = is_array( $cta_button ) ? ( $cta_button['url'] ?? '' ) : $cta_button;
      $cta_link_title  = is_array( $cta_button ) ? ( $cta_button['title'] ?? 'Apply Now' ) : 'Apply Now';
      $cta_link_target = is_array( $cta_button ) ? ( $cta_button['target'] ?? '_self' ) : '_self';
    ?>
    <?php if ( $cta || true ) :
      $default_cta_title = "Ready to Move Forward?";
      $default_cta_desc  = "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.";
      $default_cta_img   = get_template_directory_uri() . '/images/cta-student.jpg';
      
      $display_title = !empty($cta_title) ? $cta_title : $default_cta_title;
      $display_desc  = !empty($cta_description) ? $cta_description : $default_cta_desc;
      $display_img   = !empty($cta_img_url) ? $cta_img_url : $default_cta_img;
      $display_btn   = !empty($cta_link_title) ? $cta_link_title : 'Enquire Now';
      $display_url   = !empty($cta_link_url) ? $cta_link_url : '#admission';
    ?>
      <section class="cta-banner-section">
        <div class="container">
          <div class="cta-container">
            <div class="cta-img-wrapper">
              <img src="<?php echo esc_url( $display_img ); ?>" alt="<?php echo esc_attr( $display_title ); ?>" class="cta-img" loading="lazy">
            </div>
            <div class="cta-content">
              <h3 class="cta-title"><?php echo esc_html( $display_title ); ?></h3>
              <div class="cta-title-underline"></div>
              <p class="cta-desc"><?php echo esc_html( $display_desc ); ?></p>
              <div class="cta-btn-wrapper">
                <a href="<?php echo esc_url( $display_url ); ?>" target="<?php echo esc_attr( $cta_link_target ); ?>" class="btn btn-yellow">
                  <?php echo esc_html( $display_btn ); ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         9. Student Life (ACF: students_life > students_details_box repeater)
         ========================================================================== -->
    <?php
      $students_life       = get_field('students_life');
      $students_life_title = $students_life['students_life_title'] ?? '';
      $students_life_desc  = $students_life['students_life_description'] ?? '';
      $student_boxes       = $students_life['students_details_box'] ?? false;
    ?>
    <?php if ( $students_life ) : ?>
      <section class="student-life-section">
        <div class="container">
          <?php if ( $students_life_title ) : ?>
            <h2 class="section-title"><?php echo esc_html( $students_life_title ); ?></h2>
            <div class="yellow-bar"></div>
          <?php endif; ?>
          <?php if ( $students_life_desc ) : ?>
            <p class="text-center mb-4" style="max-width: 700px; margin: 0 auto; color: var(--text-muted);"><?php echo esc_html( $students_life_desc ); ?></p>
          <?php endif; ?>

          <?php if ( $student_boxes ) : ?>
            <div class="row g-4 mt-2">
              <?php foreach ( $student_boxes as $box ) :
                $student_image       = $box['student_image'] ?? '';
                $student_title       = $box['student_title'] ?? '';
                $student_description = $box['student_description'] ?? '';

                $student_img_url = is_array( $student_image ) ? ( $student_image['url'] ?? '' ) : $student_image;
                $student_img_alt = is_array( $student_image ) ? ( $student_image['alt'] ?? $student_title ) : $student_title;
              ?>
                <div class="col-lg-6 col-md-6">
                  <div class="life-card">
                    <?php if ( $student_img_url ) : ?>
                      <img src="<?php echo esc_url( $student_img_url ); ?>" alt="<?php echo esc_attr( $student_img_alt ); ?>" class="life-card-img" loading="lazy">
                    <?php endif; ?>
                    <div class="life-card-body">
                      <?php if ( $student_title ) : ?>
                        <h3 class="life-card-title"><?php echo esc_html( $student_title ); ?></h3>
                        <div class="life-title-underline"></div>
                      <?php endif; ?>
                      <?php if ( $student_description ) : ?>
                        <p class="life-card-desc"><?php echo esc_html( $student_description ); ?></p>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         10. Alumni Section (ACF: discover_section_two)
         ========================================================================== -->
    <?php
      $careers_two         = get_field('discover_section_two');
      $careers_title_two   = $careers_two['careers_main_title'] ?? '';
      $careers_image_two   = $careers_two['careers_image'] ?? '';
      $careers_details_two = $careers_two['careers_details'] ?? '';
      $careers_button_two  = $careers_two['careers_button'] ?? '';

      $careers_img_url_two = is_array( $careers_image_two ) ? ( $careers_image_two['url'] ?? '' ) : $careers_image_two;
      $careers_img_alt_two = is_array( $careers_image_two ) ? ( $careers_image_two['alt'] ?? $careers_title_two ) : $careers_title_two;

      $careers_link_url_two    = is_array( $careers_button_two ) ? ( $careers_button_two['url'] ?? '' ) : $careers_button_two;
      $careers_link_title_two  = is_array( $careers_button_two ) ? ( $careers_button_two['title'] ?? 'Read More' ) : 'Read More';
      $careers_link_target_two = is_array( $careers_button_two ) ? ( $careers_button_two['target'] ?? '_self' ) : '_self';
    ?>
    <?php if ( $careers_two ) : ?>
      <section class="alumni-section">
        <div class="container">
          <?php if ( $careers_title_two ) : ?>
            <h2 class="section-title"><?php echo esc_html( $careers_title_two ); ?></h2>
            <div class="yellow-bar"></div>
          <?php endif; ?>

          <div class="row align-items-center mt-4">
            <div class="col-lg-6">
              <?php if ( $careers_img_url_two ) : ?>
                <img src="<?php echo esc_url( $careers_img_url_two ); ?>" alt="<?php echo esc_attr( $careers_img_alt_two ); ?>" class="alumni-img" loading="lazy">
              <?php endif; ?>
            </div>
            <div class="col-lg-6">
              <div class="alumni-content mt-4 mt-lg-0">
                <?php if ( $careers_details_two ) : ?>
                  <div class="alumni-text"><?php echo wp_kses_post( $careers_details_two ); ?></div>
                <?php endif; ?>

                <?php if ( $careers_link_url_two ) : ?>
                  <a href="<?php echo esc_url( $careers_link_url_two ); ?>" target="<?php echo esc_attr( $careers_link_target_two ); ?>" class="btn btn-yellow">
                    <?php echo esc_html( $careers_link_title_two ); ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================================================
         11. Latest News (WP_Query for posts)
         ========================================================================== -->
    <?php
      $news_query = new WP_Query( array(
        'post_type'           => 'post',
        'posts_per_page'      => 5,
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
      ) );
    ?>
    <?php if ( $news_query->have_posts() ) : ?>
      <section class="latest-news-section">
        <div class="container">
          <h2 class="section-title">Latest News</h2>
          <div class="yellow-bar"></div>

          <div class="row g-4 mt-2">
            <?php
              $post_index    = 0;
              $featured_html = '';
              $list_html     = '';

              while ( $news_query->have_posts() ) :
                $news_query->the_post();

                $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
                $title     = get_the_title();
                $permalink = get_permalink();
                $excerpt   = get_the_excerpt();
                $date      = get_the_date('F d, Y');

                if ( $post_index === 0 ) {
                  ob_start(); ?>
                  <div class="col-lg-6">
                    <div class="news-featured-card">
                      <?php if ( $thumb_url ) : ?>
                        <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="news-featured-img" loading="lazy">
                      <?php endif; ?>
                      <div class="news-featured-body">
                        <h3 class="news-featured-title"><?php echo esc_html( $title ); ?></h3>
                        <div class="news-title-underline"></div>
                        <p class="news-featured-desc"><?php echo esc_html( wp_trim_words( $excerpt, 28 ) ); ?></p>
                        <a href="<?php echo esc_url( $permalink ); ?>" class="news-link">
                          <span>Read more about the <?php echo esc_html( $title ); ?></span>
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                  <?php $featured_html = ob_get_clean();
                } else {
                  ob_start(); ?>
                  <div class="news-list-item">
                    <?php if ( $thumb_url ) : ?>
                      <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="news-list-img" loading="lazy">
                    <?php endif; ?>
                    <div class="news-list-content">
                      <a href="<?php echo esc_url( $permalink ); ?>">
                        <h4 class="news-list-title"><?php echo esc_html( $excerpt ); ?></h4>
                      </a>
                      <span class="news-list-date"><?php echo esc_html( $date ); ?></span>
                    </div>
                  </div>
                  <?php $list_html .= ob_get_clean();
                }

                $post_index++;
              endwhile;
              wp_reset_postdata();

              echo $featured_html;
            ?>

            <?php if ( $list_html ) : ?>
              <div class="col-lg-6">
                <div class="news-list-container">
                  <?php echo $list_html; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php
      $cta             = get_field('cta_two');
      $cta_image       = $cta['cta_image'] ?? '';
      $cta_title       = $cta['cta_title'] ?? '';
      $cta_description = $cta['cta_description'] ?? '';
      $cta_button      = $cta['cta_button'] ?? '';

      $cta_img_url = is_array( $cta_image ) ? ( $cta_image['url'] ?? '' ) : $cta_image;
      $cta_img_alt = is_array( $cta_image ) ? ( $cta_image['alt'] ?? $cta_title ) : $cta_title;

      $cta_link_url    = is_array( $cta_button ) ? ( $cta_button['url'] ?? '' ) : $cta_button;
      $cta_link_title  = is_array( $cta_button ) ? ( $cta_button['title'] ?? 'Apply Now' ) : 'Apply Now';
      $cta_link_target = is_array( $cta_button ) ? ( $cta_button['target'] ?? '_self' ) : '_self';
    ?>
     <?php if ( $cta || true ) :
      $default_cta_title = "Ready to Move Forward?";
      $default_cta_desc  = "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.";
      $default_cta_img   = get_template_directory_uri() . '/images/cta-student.jpg';
      
      $display_title = !empty($cta_title) ? $cta_title : $default_cta_title;
      $display_desc  = !empty($cta_description) ? $cta_description : $default_cta_desc;
      $display_img   = !empty($cta_img_url) ? $cta_img_url : $default_cta_img;
      $display_btn   = !empty($cta_link_title) ? $cta_link_title : 'Enquire Now';
      $display_url   = !empty($cta_link_url) ? $cta_link_url : '#admission';
    ?>
      <section class="cta-banner-section">
        <div class="container">
          <div class="cta-container">
            <div class="cta-img-wrapper">
              <img src="<?php echo esc_url( $display_img ); ?>" alt="<?php echo esc_attr( $display_title ); ?>" class="cta-img" loading="lazy">
            </div>
            <div class="cta-content">
              <h3 class="cta-title"><?php echo esc_html( $display_title ); ?></h3>
              <div class="cta-title-underline"></div>
              <p class="cta-desc"><?php echo esc_html( $display_desc ); ?></p>
              <div class="cta-btn-wrapper">
                <a href="<?php echo esc_url( $display_url ); ?>" target="<?php echo esc_attr( $cta_link_target ); ?>" class="btn btn-yellow">
                  <?php echo esc_html( $display_btn ); ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>
  </main>

<?php
get_footer();
?>