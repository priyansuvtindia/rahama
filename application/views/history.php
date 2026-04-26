<style>
        /*banner*/
        #bt_bb_section61307b36b8d26 {
        background-image: url('<?=base_url('uploads/')?>img/bg/about.png');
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
        /* background-image: url('assets/img/bg/breadcrumb_bg.jpg'); */
            background-color: rgb(255, 255, 255);
            background-position: 50% 0px;
            height: 560px;
            background-repeat: no-repeat;

            /* margin-top: 31px; */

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

       .examination {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        padding: 20px;
        max-width: 1364px;
        margin: -80px auto;
      } 

      .header-r {
        color: #708660;
        margin-bottom: 30px;
        font-size: 17px;
      }

      .containerr {
        display: flex;
        gap: 30px;
        margin-bottom: 30px;
      }

      .contentt {
        flex: 1;
      }

      .image-containerr {
        flex: 0 0 400px;
      }

      .image-containerr img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-top: -52px;
      }

      table {
        width: 148%;
        border-collapse: collapse;
        margin-top: 20px;
      }

      th,
      td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
      }

      th {
        background-color: #708660;
        color: #FFFFFF;
      }

      @media (max-width: 768px) {
        .containerr {
          flex-direction: column-reverse;
        }

        .image-containerr {
          flex: none;
          margin-bottom: 20px;
        }

        table {
          font-size: 14px;
          width:90%;
        }

       th, td {
                font-size: 10px;
                /*padding: 6px; edited*/
                padding: 0px;
            }
        .header-r {
        color: #ff0000;
        margin-bottom: 77px;
      }
      

      }
      </style>
       <!--banner-->

        <section
          id="bt_bb_section61307b36b8d26"
          data-parallax="0.85">
         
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
                             
                            </div>
                          </div>
                         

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
          <div class="bt_bb_section_bottom_section_coverage_image">
            <img src="<?= base_url('uploads/')?>img/blog/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
             <h1>History</h1>

          </div>
          

        </section>
      <!-- </div> -->
       <!----body container-->
       <div class="r" style="background-color: #f6f6f6;">
       <div class="examination">
        <h1 class="header-r"><?= $data['title']?></h1>

       <div class="containerr">
        <div class="contentt">
          <p style="text-align: justify;"><?= $data['description']?>
            <!-- As prescribed by the academic council of the Utkal University &
            Council of Higher Secondary Education, Orissa there shall be test
            Examination for the +2 IInd Year classes, +3 Degree Course of each
            year. +3 Degree students have to appear at the University Examination
            in every year. +2 1st year students have to appear the Annual
            Examination at the end of the year. Every student is required to
            appear at all these examinations during a session. A student who
            absent himself from any of the examinations shall be fined and
            re-examined unless he applies to the Principal with satisfactory
            explanations. -->
          </p>
          <p style="text-align: justify;margin-top:90px;"><?= $data['description1']?></p>
          <br><br><br><br>
  
          <!-- <h2 style="font-size: 18px;">B. Examination of University/Council:</h2>
          <h3 style="font-size: 18px;">1. Annual results of +2 students for the year 2009 Examination.</h3>
  
          <table>
            <thead>
              <tr>
                <th>Stream</th>
                <th>Total nos of students appeared</th>
                <th>no of students Passed</th>
                <th>Passed with Distinction</th>
                <th>1st Div.</th>
                <th>2nd Div.</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Arts</td>
                <td>226</td>
                <td>92</td>
                <td>02</td>
                <td>14</td>
                <td>76</td>
              </tr>
              <tr>
                <td>Science</td>
                <td>236</td>
                <td>88</td>
                <td>NIL</td>
                <td>23</td>
                <td>65</td>
              </tr>
              <tr>
                <td>Commerce</td>
                <td>120</td>
                <td>63</td>
                <td>04</td>
                <td>14</td>
                <td>45</td>
              </tr>
              <tr>
                <td>Total</td>
                <td>582</td>
                <td>243</td>
                <td>06</td>
                <td>51</td>
                <td>186</td>
              </tr>
            </tbody>
          </table>
          <br><br> -->



          













        </div>
  
        <div class="image-containerr">
          <img src="<?= base_url('uploads/')?>images/pages/<?php echo $data['photo'];?>" alt="Students taking examination" />
        </div>
      </div>
      </div>
      </div>

    

