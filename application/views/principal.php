<style>
  /*banner*/
  #bt_bb_section61307b36b8d26 {
        background-image: url('<?=base_url('uploads/')?>img/bg/principal.png');
            background-color: rgb(255, 255, 255);
            background-position: 50% 0px;
            /*height: 560px;*/
            margin-top: -36px;

      }
      .bt_bb_section_bottom_section_coverage_image img {
        width: 1513px;
        margin-top: 36px;
      }
      .bt_bb_section_bottom_section_coverage_image h1{
        color: white;
        margin-top: -390px;
        text-align: center;
        font-size: 40px;
      }
      @media (max-width: 768.98px) {
        .bt_bb_section_bottom_section_coverage_image img {
          /* width: 500px; */
          /* margin-top: 302px; */
          display: none;
        }
        #bt_bb_section61307b36b8d26 {
        /* background-image: url('assets/img/bg/library.png'); */
            background-color: rgb(255, 255, 255);
            background-position: 50% 0px;
            height: 560px;
            /* margin-top: 32px; */
            background-repeat: no-repeat;


      }
      .bt_bb_section_bottom_section_coverage_image h1{
        color: white;
        margin-top: 0px;
        text-align: center;
        font-size: 40px;
        padding: 90px;
      }
      }
      @media (max-width: 1200px) {
        .bt_bb_section_bottom_section_coverage_image  {
        background-repeat: no-repeat;
      }

      }
      /*body container*/
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      .body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        background-color: #f5f5f5;
        padding: 20px;
        margin: -80px auto;
      }

      .container2 {
        max-width: 1200px;
        margin: 0 auto;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
      }

      .history-section {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 30px;
      }

      .image-container2 {
        flex: 0 0 400px;
        opacity: 0;
        transform: translateX(-20px);
        animation: slideIn 0.8s ease forwards;
      }

      .image-container2 img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
      }

      .content {
        flex: 1;
        opacity: 0;
        transform: translateX(20px);
        animation: slideIn 0.8s ease 0.3s forwards;
      }

      .title {
        color: #708660;
        font-size: 24px;
        margin-bottom: 20px;
      }

      .text {
        color: #555;
        font-size: 1.1rem;
        text-align: justify;
      }

      @keyframes slideIn {
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }

      /* Float animation for the image */
      @keyframes float {
        0%,
        100% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-10px);
        }
      }

      .image-container2 img {
        animation: float 3s ease-in-out infinite;
      }

      /* Responsive Design */
      @media screen and (max-width: 768px) {
        .history-section {
          flex-direction: column;
          padding: 20px;
        }

        .image-container2 {
          flex: 0 0 auto;
          width: 100%;
          max-width: 400px;
          margin: 0 auto;
        }

        .title {
          font-size: 1.5rem;
          text-align: center;
        }

        .text {
          font-size: 1rem;
        }
      }
    </style>
       <!--banner-->

        <section
          id="bt_bb_section61307b36b8d26"
          data-parallax="0.85">
          <!-- data-parallax-offset="0"
          data-background_image_src="'images/abbout.jpg'"
          class="bt_bb_section bt_bb_top_spacing_large bt_bb_bottom_spacing_100 bt_bb_color_scheme_1 bt_bb_layout_boxed_1200 bt_bb_vertical_align_top bt_bb_parallax btLazyLoadBackground bt_bb_background_image bt_bb_background_overlay_custom_css_background: linear-gradient(to top, rgba(0,0,0,.3) 0%, transparent 60%), linear-gradient(to top, rgba(0,0,0,.3) 20%, transparent 75%), linear-gradient(to bottom, rgba(255,255,255,.98) 10%, transparent 40%); bt_bb_section_with_bottom_coverage_image btLazyLoaded"
          
        > -->

       
          <!-- <span
            class="bt_bb_overlay"
            style="
              background: linear-gradient(
                  to top,
                  rgba(0, 0, 0, 0.3) 0%,
                  transparent 60%
                ),
                linear-gradient(to top, rgba(0, 0, 0, 0.3) 20%, transparent 75%),
                linear-gradient(
                  to bottom,
                  rgba(255, 255, 255, 0.98) 10%,
                  transparent 40%
                );
            "
          ></span> -->
          <div class="bt_bb_port">
            <div class="bt_bb_cell">
              <div class="bt_bb_cell_inner">
                <div class="bt_bb_row_wrapper">
                  <div
                    class="bt_bb_row bt_bb_animation_fade_in bt_bb_animation_zoom_out animate animated"
                    data-structure="12"
                  >
                    <div
                      class="bt_bb_column col-xl-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 bt_bb_vertical_align_bottom bt_bb_padding_40 bt_bb_align_center"
                      style="position: relative"
                      data-width="12"
                      data-bt-override-class='{"bt_bb_align_":{"current_class":"bt_bb_align_center","xl":"center","md":"center","sm":"center","xs":"center"}}'
                    >
                      <div class="bt_bb_column_content">
                        <div class="bt_bb_column_content_inner">
                          <div
                            class="bt_bb_floating_image bt_bb_floating_image_horizontal_position_right bt_bb_floating_image_vertical_position_middle bt_bb_floating_image_animation_delay_default bt_bb_floating_image_animation_duration_default bt_bb_floating_image_animation_style_ease_out"
                            style="
                              max-width: 75px;
                              filter: blur(10px);
                              margin-top: 2em;
                              margin-right: -3em;
                            "
                            data-speed="1.2"
                          >
                            <div
                              class="bt_bb_floating_image_image"
                              data-speed="1.2"
                              style="transform: translateY(33.282px)"
                            >
                              <!-- <div class="bt_bb_image">
                                <span
                                  ><img
                                    src="../wp-content/uploads/sites/5/2021/06/img-floater-3.png"
                                    data-full_image_src="https://ad-astra.bold-themes.com/anguis/wp-content/uploads/sites/5/2021/06/img-floater-3.png"
                                    alt="https://ad-astra.bold-themes.com/anguis/wp-content/uploads/sites/5/2021/06/img-floater-3.png"
                                /></span>
                              </div> -->
                            </div>
                          </div>
                          <!-- <div
                            class="bt_bb_floating_image bt_bb_floating_image_horizontal_position_right bt_bb_floating_image_vertical_position_top bt_bb_floating_image_animation_delay_default bt_bb_floating_image_animation_duration_default bt_bb_floating_image_animation_style_ease_out"
                            style="
                              max-width: 88px;
                              filter: blur(15px);
                              margin-top: 11em;
                              margin-right: 9em;
                            "
                            data-speed="0.6"
                          >
                            <div
                              class="bt_bb_floating_image_image"
                              data-speed="0.6"
                              style="transform: translateY(12.312px)"
                            >
                              <div class="bt_bb_image"></div>
                            </div>
                          </div> -->
  
                          <!-- <div class="bt_bb_row_inner" data-structure="2-8-2">
                            <div
                              class="bt_bb_column_inner col-xl-8 col-xs-12 col-sm-12 col-md-12 col-lg-8 bt_bb_vertical_align_top bt_bb_padding_normal bt_bb_align_center"
                              data-width="8"
                              data-bt-override-class='{"bt_bb_align_":{"current_class":"bt_bb_align_center","xl":"center"}}'
                            >
                              <div class="bt_bb_column_inner_content">
                                <header
                                  class="bt_bb_headline bt_bb_font_weight_800 bt_bb_dash_bottom bt_bb_dash_type_line bt_bb_dash_color_accent bt_bb_subheadline bt_bb_size_huge bt_bb_align_inherit"
                                  data-bt-override-class='{"bt_bb_size_":{"current_class":"bt_bb_size_huge","xl":"huge","md":"extralarge","sm":"extralarge","xs":"extralarge"},"bt_bb_align_":{"current_class":"bt_bb_align_inherit","xl":"inherit"}}'
                                >
                                  <h1
                                    class="bt_bb_headline_tag bt_bb_line_height_1"
                                  ></h1>
                                  <div class="bt_bb_headline_subheadline"></div>
                                </header>
                              </div>
                            </div>
                          </div> -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
          <!-- <div class="us">
            <h1 style="text-align: center; font-size: 80px; color: #6b605a">
              About Us
            </h1>
          </div> -->
          <!-- <h1 style="color: white;">History</h1> -->
          <!-- <div class="bt_bb_section_bottom_section_coverage_image">
            <img
              src="assets/img/blog/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
            <h1 style="color: white;margin-top: -390px;text-align: center;">Principal Message</h1>

          </div> -->

          <div class="bt_bb_section_bottom_section_coverage_image">
            <img src="<?= base_url('uploads/')?>img/blog/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
            <h1>Principal Message</h1>

          </div>
          

        </section>
      <!-- </div> -->
       <!----body container-->
       <div class="body">
        <div class="container2">
          <div class="history-section">
            <div class="image-container2">
              <!-- <img src="<?=base_url('uploads/')?>img/program/saralaprincipal.jpg" alt="College Building" /> -->
              <img src="<?= base_url('uploads/')?>images/pages/<?php echo $data['photo'];?>" alt="Students taking examination" />
            </div>
            <div class="content">
              <h1 class="title"><?= $data['title']?></h1>
              <p class="text"><?= $data['description']?>
                <!-- Initially, affiliation was granted by Utkal University to open
                Intermediate classes in Humanities with five subjects from the
                academic session 1977-78. Subsequently, the college adopted the +2
                & +3 Degree classes from the academic session 1984-85, and it
                obtained necessary recognition and affiliation from the Govt. of
                Orissa and Utkal University respectively to impart teaching in +3
                Arts, Science and Commerce classes with sanctioned strength of
                256, 112 and 64 respectively. Affiliation has also been granted by
                Utkal University to impart Higher teaching facilities in
                Economics, Political Science, History, Sociology, Oriya,
                Anthropology, Psychology, Physics, Chemistry, Botany, Zoology and
                Accountancy. At present the actual affiliated strength in +3
                Degree classes is 1296 and in +2 classes is 1280. The total
                affiliated strength of the college has become 2576. -->
              </p>
              <p class="text"><?= $data['description1']?></p>
            </div>
          </div>
        </div>
  
        <script>
          // Intersection Observer for scroll-based animations
          const observer = new IntersectionObserver(
            (entries) => {
              entries.forEach((entry) => {
                if (entry.isIntersecting) {
                  entry.target.style.animation = "none";
                  entry.target.offsetHeight; // Trigger reflow
                  entry.target.style.animation = null;
                }
              });
            },
            {
              threshold: 0.1,
            }
          );
  
          // Observe both containers
          const imageContainer2 = document.querySelector(".image-container2");
          const content = document.querySelector(".content");
  
          if (imageContainer2) observer.observe(imageContainer2);
          if (content) observer.observe(content);
  
          // Add smooth scroll behavior
          document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener("click", function (e) {
              e.preventDefault();
              document.querySelector(this.getAttribute("href")).scrollIntoView({
                behavior: "smooth",
              });
            });
          });
        </script>
      </div>