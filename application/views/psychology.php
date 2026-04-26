<style>
  /*banner*/
  #bt_bb_section61307b36b8d26 {
        background-image: url('<?=base_url('uploads/')?>/img/bg/psychology.png');
            background-color: rgb(255, 255, 255);
            background-position: 50% 0px;
            /* height: 560px; */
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
        /* background-image: url('assets/img/bg/breadcrumb_bg.jpg'); */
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
        font-family: Arial, sans-serif;
      }

      .anthropology-section {
        background-color: #f5f5f5;
        /* padding: 20px; */
      }

      .containerr {
        max-width: 1200px;
        margin: -80px auto;
        /* background-color: white; */
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }

      .tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
      }

      .tab {
        padding: 12px 24px;
        background-color: #008cba;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
        font-size: 16px;
      }

      .tab:hover {
        background-color: #006d93;
      }

      .tab.active {
        background-color: #005676;
      }

      .content {
        display: none;
        animation: fadeIn 0.5s;
      }

      .content.active {
        display: block;
      }

      h1 {
        color: #1a237e;
        margin-bottom: 20px;
        font-size: 22px;
      }

      h2 {
        color: #1a237e;
        margin: 20px 0;
        font-size: 20px;
      }

      p {
        line-height: 1.6;
        /* color: #333; */
        margin-bottom: 15px;
        font-size: 16px;
        /* margin-left: 34px; */
      }
      /**/
      .aims-section {
        margin-bottom: 30px;
      }
      /**/
      .programme-section {
        margin-bottom: 30px;
      }
      /*table*/
      .faculty-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
      }

      .faculty-table th,
      .faculty-table td {
        border: 2px solid #ddd;
        padding: 12px;
        text-align: left;
        background-color: #ffffff;
        font-size: 14px;
      }

      .faculty-table th {
        background-color: #708660;
        color: white;
        font-size: 14px;
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
        }
        to {
          opacity: 1;
        }
      }

      @media (max-width: 768px) {
        .tabs {
          flex-direction: column;
        }

        .tab {
          width: 100%;
          text-align: center;
        }

        .containerr {
          padding: 15px;
          margin-top: 0px;
        }
        /**/
        .faculty-table {
          display: block;
          overflow-x: auto;
        }
      }
      /*semistar*/
      .table-container {
        max-width: 1200px;
        margin: 0 auto;
        overflow-x: auto;
      }

      .exam-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        background-color: #ffffff;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      }

      .exam-table th,
      .exam-table td {
        padding: 12px 15px;
        text-align: center;
        border: 1px solid #ddd;
      }

      .exam-table th {
        background-color: #708660;
        font-weight: bold;
        color: white;
        font-size: 14px;
      }

      /* .exam-table tr:nth-child(even) {
        background-color: #f8f8f8;
      } */

      .exam-table tr:hover {
        background-color: #f5f5f5;
      }

      .title {
        /* text-align: center; */
        margin-bottom: 20px;
        color: #333;
      }

      .title sup {
        font-size: 0.6em;
        vertical-align: super;
      }

      @media screen and (max-width: 768px) {
        .exam-table {
          font-size: 14px;
        }

        .exam-table th,
        .exam-table td {
          padding: 8px 10px;
        }

        .full-marks-header {
          min-width: 120px;
        }
      }

      @media screen and (max-width: 480px) {
        .exam-table {
          font-size: 12px;
        }

        .exam-table th,
        .exam-table td {
          padding: 6px 8px;
        }
      }
      /*propsect*/
      .container6 {
        max-width: 1199px;
        margin: 30px -39px;
        padding: 20px;
        font-family: Arial, sans-serif;
        line-height: 1.6;
        color: #333;
      }

      .section {
        margin-bottom: 30px;
      }

      .section-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
      }

      .section-content {
        padding-left: 25px;
      }

      .list-item {
        margin-bottom: 12px;
        text-align: justify;
      }

      .list-roman {
        list-style-type: lower-roman;
        margin: 0;
        padding-left: 30px;
      }

      .signature-block {
        /* margin-top: 40px; */
        margin: 56px;
      }

      .signature-block p {
        margin: 5px 0;
      }

      .name {
        font-weight: bold;
        margin-bottom: 5px;
      }

      .designation {
        margin-bottom: 10px;
      }

      .date {
        color: #555;
      }

      @media screen and (max-width: 768px) {
        .container6 {
          padding: 15px;
          margin: 15px;
        }

        .section-title {
          font-size: 16px;
        }

        .section-content {
          padding-left: 15px;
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
                              <div class="bt_bb_image">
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
          </div>
  
         
          <div class="bt_bb_section_bottom_section_coverage_image">
            <img src="<?= base_url('uploads/')?>img/blog/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
            <h1>Psychology</h1>

          </div>
          

        </section>
      <!-- </div> -->
       <!----body container-->
       <div class="anthropology-section">
        <div class="containerr">
        <div class="row">
          <div class="tabs">
            <button class="tab active" onclick="showContent('profile')">
              Departmental Profile (Dept. of PSYCHOLOGY)
            </button>
            <button class="tab" onclick="showContent('faculty')">Faculty</button>
            <button class="tab" onclick="showContent('activity')">
              Academic Performance
            </button>
            <button class="tab" onclick="showContent('course')">Course</button>
            <button class="tab" onclick="showContent('pos')">Prospect</button>
          </div>
  
        <div id="profile" class="content active">
            <h1><?= $row['title']?></h1>
            <p style="text-align: justify"><?= $row['description']?>
            </p>
            <p style="text-align: justify"><?= $row['description1']?>
            </p>
           
            </div>
          
  
          <div id="faculty" class="content">
            <!-- <h1>Faculty</h1>
            <p>Content for Faculty section will go here.</p> -->
  
            <table class="faculty-table">
              <!-- <h2>03.Faculty Profile</h2> -->
              
              <thead>
                <tr>
                  <th>Sl No</th>
                  <th>Name of the Faculties</th>
                  <th>Qualification</th>
                  <th>Designation</th>
                  <th>Date of Joining</th>
                  <th>Date of Relieve</th>
                  <th>Specialization</th>
                  <th>No of years of experience</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($faculty as $key => $row) { ?>
            <tr>
                <td><?= $key + 1; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['qualification']; ?></td>
                <td><?= $row['designation']; ?></td>
                <td><?= $row['doj']; ?></td>
                <td><?= $row['dor']; ?></td>
                <td><?= $row['specialization']; ?></td>
                <td><?= $row['experience']; ?></td>
            </tr>
        <?php } ?>
              </tbody>
            </table>
           
          </div>
  
          <!-- <div id="activity" class="content"> -->
            <!-- <h1>Activity</h1>
            <p>Content for Activity section will go here.</p> -->
  
            <!-- <table class="faculty-table">
              <!-- <h2>07. Academic Performance:</h2> -->
               
              <!-- <thead>
                <tr>
                  <th>Year</th>
                  <th>Number of students appeared</th>
                  
                  <th>Number of students passed with Distinction</th>
                  
                </tr>
              </thead> -->
              <!-- <tbody>
                <tr>
                  <td>2010</td>
                  <td>14</td>
                  <td>01</td>
                  
                  
                </tr>
                <tr>
                  <td>2011</td>
                  <td>16</td>
                  <td>Nil</td>
                  
                  
                </tr>
                <tr>
                  <td>2012</td>
                  <td>14</td>
                  <td>02</td>
                  
                  
                </tr>
                <tr>
                  <td>2013</td>
                  <td>16</td>
                  <td>01</td>
                  
                  
                </tr>
                <tr>
                  <td>2014</td>
                  <td>14</td>
                  <td>Nil</td>
                  
                  
                </tr>
                <tr>
                  <td>2015</td>
                  <td>15</td>
                  <td>Nil</td>
                  
                  
                </tr>
                <tr>
                  <td>2016</td>
                  <td>15</td>
                  <td>13</td>
                  
                  
                </tr>
                <tr>
                  <td>2017</td>
                  <td>17</td>
                  <td>05</td>
                  
                  
                </tr>
                <tr>
                  <td>2018</td>
                  <td>18</td>
                  <td>01</td>
                  
                  
                </tr>
                <tr>
                    <td>2019</td>
                    <td>46</td>
                    <td>29</td>
                    
                    
                  </tr>
              </tbody>
            </table> -->
  
            <!-- <table class="faculty-table">
                <thead>
                    <tr>
                        <th>Sl No</th>
                        <th>Name of the Students</th>
                        <th>University Regd. No</th>
                        <th>Examination Year</th>
                        <th>CGPA</th>
                        <th>CGPA Grade</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>01</td>
                        <td>SUHASINI SAHOO</td>
                        <td>1601011650040144</td>
                        <td>2019</td>
                        <td>8.08</td>
                        <td>A</td>
                        <td>Distinction</td>
                    </tr>
                    <tr>
                        <td>02</td>
                        <td>BHANUMATI DAS</td>
                        <td>1601011650040146</td>
                        <td>2019</td>
                        <td>8.03</td>
                        <td>A</td>
                        <td>Distinction</td>
                    </tr>
                </tbody>
            </table>
          </div> -->
  
           <!-- <div id="course" class="content">
            <div class="table-container">
              <h2 class="title">1<sup>st</sup> Semester Examination</h2>
              <table class="exam-table">
                <thead>
                  <tr>
                    <th rowspan="2">Paper</th>
                    <th colspan="2">Full Marks</th>
                    <th colspan="2">Pass Marks (%)</th>
                  </tr>
                  <tr>
                    <th>End Semester Exam</th>
                    <th>Mid Semester</th>
                    
                    <TH>Semister Exam</TH>
                    <th>Mid Semester</th>
                    
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Core-I</td>
                    <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                    
                    
                  </tr>
                  <tr>
                    <td>Core-II</td>
                    <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                    
                  </tr>
                  <tr>
                    <td>Generic Elective A<sub>1</sub></td>
                    <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                    
                  </tr>
                  <tr>
                    <td>ES</td>
                    <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                  </tr>
                  <tr>
                    <td>Total</td>
                    <td>320</td>
                    <td>80</td>
                   
                    
                    <td colspan="2">40% marks in aggregate in each paper</td>
                  </tr>
                </tbody>
              </table>
            </div>
  
            <div class="table-container">
              <h2 class="title">2<sup>nd</sup> Semester Examination</h2>
              <table class="exam-table">
                <thead>
                    <tr>
                      <th rowspan="2">Paper</th>
                      <th colspan="2">Full Marks</th>
                      <th colspan="2">Pass Marks (%)</th>
                    </tr>
                    <tr>
                      <th>End Semester Exam</th>
                      <th>Mid Semester</th>
                      
                      <TH>Semister Exam</TH>
                      <th>Mid Semester</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Core-III</td>
                      <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>Core-IV</td>
                      <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>Generic Elective B1</td>
                      <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>AECC-MIL</td>
                      <td>80</td>
                    <td>20</td>
                    
                    <td>30%</td>
                    <td>Appearance</td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td>320</td>
                        <td>80</td>
                      
                      <td colspan="2">40% marks in aggregate in each paper</td>
                    </tr>
                  </tbody>
              </table>
            </div>
  
            <div class="table-container">
              <h2 class="title">3<sup>rd</sup> Semester Examination</h2>
              <table class="exam-table">
                <thead>
                    <tr>
                      <th rowspan="2">Paper</th>
                      <th colspan="2">Full Marks</th>
                      <th colspan="2">Pass Marks (%)</th>
                    </tr>
                    <tr>
                      <th>Semester Exam</th>
                      <th>Mid Semester</th>
                     
                      <TH>Semister Exam</TH>
                      <th>Mid Semester</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Core-V</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      
                      
                    </tr>
                    <tr>
                      <td>Core-VI</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      
                    </tr>
                    <tr>
                        <td>Core-VII</td>
                        <td>80</td>
                        <td>20</td>
                        
                        <td>30%</td>
                        <td>Appearance</td>
                        
                      </tr>
                    <tr>
                      <td>Generic Elective A2</td>
                      <td>80</td>
                        <td>20</td>
                        
                        <td>30%</td>
                        <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>English-Comm</td>
                      <td>80</td>
                        <td>20</td>
                      
                      <td colspan="2">40% marks in aggregate in each paper</td>
                    </tr>
                  </tbody>
              </table>
            </div>
  
            <div class="table-container">
              <h2 class="title">4<sup>th</sup> Semester Examination</h2>
              <table class="exam-table">
                <thead>
                    <tr>
                      <th rowspan="2">Paper</th>
                      <th colspan="3">Full Marks</th>
                      <th colspan="3">Pass Marks (%)</th>
                    </tr>
                    <tr>
                      <th>Semester Exam</th>
                      <th>Mid Semester</th>
                     
                      <TH>Semister Exam</TH>
                      <th>Mid Semester</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Core-VIII</td>
                      <td>80</td>
                        <td>20</td>
                        
                        <td>30%</td>
                        <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>Core-IX</td>
                      <td>80</td>
                        <td>20</td>
                        
                        <td>30%</td>
                        <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>Core-X</td>
                      <td>80</td>
                        <td>20</td>
                        
                        <td>30%</td>
                        <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>GE-B2</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                    </tr>
                    <tr>
                        <td>MOM</td>
                        <td>80</td>
                        <td>20</td>
                     <td colspan="2">40% marks in aggregate in each paper</td>
                    </tr>
                  </tbody>
              </table>
            </div>
  
            <div class="table-container">
              <h2 class="title">5<sup>th</sup> Semester Examination</h2>
              <table class="exam-table">
                <thead>
                    <tr>
                      <th rowspan="2">Paper</th>
                      <th colspan="2">Full Marks</th>
                      <th colspan="2">Pass Marks (%)</th>
                    </tr>
                    <tr>
                      <th>Semester Exam</th>
                      <th>Mid Semester</th>
                      
                      <TH>Semister Exam</TH>
                      <th>Mid Semester</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Core-XI</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>Core-XII</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      
                    </tr>
                    
                    <tr>
                      <td>DSE-I</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                    </tr>
                    <tr>
                        <td>DSE-II</td>
                        <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      </tr>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      
                      
                      <td colspan="2">40% marks in aggregate in each paper</td>
                    </tr>
                  </tbody>
              </table>
            </div>
  
            <div class="table-container">
              <h2 class="title">6<sup>th</sup> Semester Examination</h2>
              <table class="exam-table">
                <thead>
                    <tr>
                      <th rowspan="2">Paper</th>
                      <th colspan="3">Full Marks</th>
                      <th colspan="3">Pass Marks (%)</th>
                    </tr>
                    <tr>
                      <th>Semester Exam</th>
                      <th>Mid Semester</th>
                      
                      <TH>Semister Exam</TH>
                      <th>Mid Semester</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Core-XIII</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      
                    </tr>
                    <tr>
                      <td>Core-XIV</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      
                    </tr>
                    
                    <tr>
                      <td>DSE-III</td>
                      <td>80</td>
                      <td>20</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                    </tr>
                    <tr>
                        <td>DSE-IV(Project)</td>
                        <td>100</td>
                      <td>-</td>
                      
                      <td>30%</td>
                      <td>Appearance</td>
                      </tr>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      
                      
                      <td colspan="2">40% marks in aggregate in each paper</td>
                    </tr>
                  </tbody>
              </table>
            </div>
          </div>  -->
  
          <div id="pos" class="content">
            <?= $prospect['description']?>
          </div>
        </div>
</div>
      </div>
  
      <script>
        function showContent(contentId) {
          // Hide all content sections
          document.querySelectorAll(".content").forEach((content) => {
            content.classList.remove("active");
          });
  
          // Remove active class from all tabs
          document.querySelectorAll(".tab").forEach((tab) => {
            tab.classList.remove("active");
          });
  
          // Show selected content and activate corresponding tab
          document.getElementById(contentId).classList.add("active");
          document
            .querySelector([onclick="showContent('${contentId}')"])
            .classList.add("active");
        }
      </script>