<style>
   /*banner*/
   #bt_bb_section61307b36b8d26 {
      background-image: url('<?=base_url('uploads/')?>img/bg/publication.jpg');
          background-color: rgb(255, 255, 255);
          background-position: 50% 0px;
          /*height: 560px;*/
          margin-top: -36px;

    }
    .bt_bb_section_bottom_section_coverage_image img {
      width: 1513px;
      /* margin-top: -70px; */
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
      /* background-image: url('assets/img/bg/vision.png'); */
          background-color: rgb(255, 255, 255);
          background-position: 50% 0px;
          height: 560px;
          /* margin-top: 123px; */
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
        font-family: "Arial", sans-serif;
      }

      .publications-container {
        max-width: 436px;
        margin: -80px auto;
        padding: 20px;
      }

      .section-header {
        text-align: center;
        padding: 40px 0;
        /* background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%); */
        background-color: #f6f6f6;
      }

      .section-title {
        font-size: 2.5em;
        color: #2c3e50;
        margin-bottom: 20px;
      }

      .section-subtitle {
        color: #666;
        font-size: 1.2em;
      }

      .search-container {
        margin: 20px 0;
        text-align: center;
      }

      .search-input {
        width: 100%;
        max-width: 500px;
        padding: 10px 15px;
        border: 2px solid #ddd;
        border-radius: 25px;
        font-size: 1em;
        outline: none;
      }

      .publications-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        padding: 20px 0;
      }

      .publication-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
        cursor: pointer;
      }

      .publication-card:hover {
        transform: translateY(-5px);
      }

      .pub-image {
        width: 100%;
        height: 383px;
        object-fit: cover;
      }

      .pub-content {
        padding: 20px;
      }

      .pub-title {
        font-size: 1.3em;
        color: #2c3e50;
        margin-bottom: 10px;
      }

      .pub-authors {
        color: #666;
        font-size: 0.9em;
        margin-bottom: 10px;
      }

      .pub-journal {
        color: #3498db;
        font-style: italic;
        margin-bottom: 10px;
      }

      .pub-year {
        background: #3498db;
        color: white;
        padding: 5px 10px;
        border-radius: 15px;
        display: inline-block;
        font-size: 0.9em;
      }

      .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1000;
      }

      .modal-content {
        position: relative;
        background: white;
        width: 90%;
        max-width: 800px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 10px;
        max-height: 80vh;
        overflow-y: auto;
      }

      .close-modal {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 24px;
        cursor: pointer;
        color: #666;
      }

      .download-btn {
        display: inline-block;
        padding: 10px 20px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 15px;
        transition: background 0.3s ease;
      }

      .download-btn:hover {
        background: #2980b9;
      }

      @media (max-width: 768px) {
        .section-title {
          font-size: 2em;
        }

        .publications-grid {
          grid-template-columns: 1fr;
        }

        .modal-content {
          width: 95%;
          margin: 20px auto;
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
            <h1 style="color: white;margin-top: -390px;text-align: center;">Publication</h1>

          </div> -->

          <div class="bt_bb_section_bottom_section_coverage_image">
            <img src="<?= base_url('uploads/')?>img/blog/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
            <h1>Publication</h1>

          </div>
          

        </section>
      <!-- </div> -->
      <section class="publications-section" style="background-color: #f5f5f5;">
        <div class="publications-container">
        <?php foreach($data as $row) { ?>
          <div class="publications-grid" id="publicationsGrid">
            <!-- Publication Cards -->
            <div class="publication-card" onclick="showPublicationDetails(this)">
              <img
                src="<?= base_url('uploads/')?>images/publication/<?php echo $row['photo']?>"
                alt="Educational Research"
                class="pub-image"
              />
              <div class="pub-content">
                <h3 class="pub-title"><?= $row['title']?>
                  <!-- The Sarala Shree is an annual publication of the college which is published every year . -->
                </h3>
                <p class="pub-authors"><?= $row['subtitle']?>
                  The Sarala Shree

                </p>
                <p class="pub-journal"><?= $row['description']?>
                  <!-- It will contain all the articles of the staff and students. -->
                </p>
                <span class="pub-year">2024</span>
              </div>
            </div>
          </div>
          <?php }?>
        </div>
      </section>
  
      <!-- Modal for Publication Details -->
      <div class="modal" id="publicationModal">
        <div class="modal-content">
          <span class="close-modal" onclick="closeModal()">&times;</span>
          <div id="modalContent"></div>
        </div>
      </div>
  
      <script>
        // Search functionality
        const searchInput = document.getElementById("searchInput");
        const publications = document.querySelectorAll(".publication-card");
  
        searchInput.addEventListener("input", function (e) {
          const searchTerm = e.target.value.toLowerCase();
  
          publications.forEach((pub) => {
            const title = pub
              .querySelector(".pub-title")
              .textContent.toLowerCase();
            const authors = pub
              .querySelector(".pub-authors")
              .textContent.toLowerCase();
            const journal = pub
              .querySelector(".pub-journal")
              .textContent.toLowerCase();
  
            if (
              title.includes(searchTerm) ||
              authors.includes(searchTerm) ||
              journal.includes(searchTerm)
            ) {
              pub.style.display = "block";
            } else {
              pub.style.display = "none";
            }
          });
        });
  
        // Modal Functions
        function showPublicationDetails(card) {
          const modal = document.getElementById("publicationModal");
          const modalContent = document.getElementById("modalContent");
  
          const title = card.querySelector(".pub-title").textContent;
          const authors = card.querySelector(".pub-authors").textContent;
          const journal = card.querySelector(".pub-journal").textContent;
          const year = card.querySelector(".pub-year").textContent;
          const imgSrc = card.querySelector(".pub-image").src;
  
          modalContent.innerHTML = `
                  <img src="${imgSrc}" alt="${title}" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                  <h2 style="color: #2c3e50; margin-bottom: 20px;">${title}</h2>
                  <p style="color: #666; margin-bottom: 15px;"><strong>Authors:</strong> ${authors}</p>
                  <p style="color: #666; margin-bottom: 15px;"><strong>Journal:</strong> ${journal}</p>
                  <p style="color: #666; margin-bottom: 15px;"><strong>Year:</strong> ${year}</p>
                  <p style="color: #666; margin-bottom: 15px;"><strong>Abstract:</strong> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                  <p style="color: #666; margin-bottom: 20px;"><strong>Keywords:</strong> Education, Research, Technology, Innovation</p>
                  <a href="#" class="download-btn">Download PDF</a>
              `;
  
          modal.style.display = "block";
          document.body.style.overflow = "hidden";
        }
  
        function closeModal() {
          const modal = document.getElementById("publicationModal");
          modal.style.display = "none";
          document.body.style.overflow = "auto";
        }
  
        // Close modal when clicking outside
        window.onclick = function (event) {
          const modal = document.getElementById("publicationModal");
          if (event.target === modal) {
            closeModal();
          }
        };
  
        // Close modal on escape key
        document.addEventListener("keydown", function (event) {
          if (event.key === "Escape") {
            closeModal();
          }
        });
      </script>