<?php echo form_open(base_url('admin/academics/add_edit_faculty'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name" class="form-control" id="name" placeholder="" required value="<?=$row['name'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Qualification<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="qualification" class="form-control" id="qualification" placeholder="" required value="<?=$row['qualification'];?>">
        </div>
    </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Designation<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="designation" class="form-control" id="designation" placeholder="" required value="<?=$row['designation'];?>">
        </div>
    </div>
    </div>
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Type<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="type" class="form-control" required>
                <option value="">Select Type</option>
                  <option value="Teaching Staff" <?=$row['type']=="Teaching Staff"?"selected":"";?>>Teaching Staff</option>
                  <option value="Non-Teaching Staff" <?=$row['type']=="Non-Teaching Staff"?"selected":"";?>>Non-Teaching Staff</option>
              </select>
        </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Date of Joining<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="doj" class="form-control" id="doj" placeholder="" required value="<?=$row['doj'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Date of Relieve<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="dor" class="form-control" id="dor" placeholder="" required value="<?=$row['dor'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Specialization<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="specialization" class="form-control" id="specialization" placeholder="" required value="<?=$row['specialization'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">years of experience<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="experience" class="form-control" id="experience" placeholder="" required value="<?=$row['experience'];?>">
        </div>
    </div>
    </div>
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Department</label>

        <div class="col-md-12 ">
          <select name="department" class="form-control">
                <option value="">Select Department</option>
                  <option value="Arts" <?=$row['department']=="Arts"?"selected":"";?>>Arts</option>
                  <option value="Commerce" <?=$row['department']=="Commerce"?"selected":"";?>>Commerce</option>
                  <option value="Science" <?=$row['department']=="Science"?"selected":"";?>>Science</option>
              </select>
        </div>
    </div>
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Subject</label>

        <div class="col-md-12 ">
          <select name="subject" class="form-control">
                <option value="">Select Subject</option>
                  <option value="Anthropology" <?=$row['subject']=="Anthropology"?"selected":"";?>>Anthropology</option>
                  <option value="Botany" <?=$row['subject']=="Botany"?"selected":"";?>>Botany</option>
                  <option value="Chemistry" <?=$row['subject']=="Chemistry"?"selected":"";?>>Chemistry</option>
                  <option value="Commerce" <?=$row['subject']=="Commerce"?"selected":"";?>>Commerce</option>
                  <option value="Economics" <?=$row['subject']=="Economics"?"selected":"";?>>Economics</option>
                  <option value="Education" <?=$row['subject']=="Education"?"selected":"";?>>Education</option>
                  <option value="English" <?=$row['subject']=="English"?"selected":"";?>>English</option>
                  <option value="History" <?=$row['subject']=="History"?"selected":"";?>>History</option>
                  <option value="Mathematics" <?=$row['subject']=="Mathematics"?"selected":"";?>>Mathematics</option>
                  <option value="Odia" <?=$row['subject']=="Odia"?"selected":"";?>>Odia</option>
                  <option value="Physics" <?=$row['subject']=="Physics"?"selected":"";?>>Physics</option>
                  <option value="Pol. Science" <?=$row['subject']=="Pol. Science"?"selected":"";?>>Pol. Science</option>
                  <option value="Psychology" <?=$row['subject']=="Psychology"?"selected":"";?>>Psychology</option>
                  <option value="Sociology" <?=$row['subject']=="Sociology"?"selected":"";?>>Sociology</option>
                  <option value="Zoology" <?=$row['subject']=="Zoology"?"selected":"";?>>Zoology</option>

              </select>
        </div>
    </div>
    
    <!-- <div class="col-md-12">
        <label  for="exampleInputName1">Photo<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="photo" style="padding:0px;" onclick="Filevalidation()" <?=$id?'':'required';?> accept=".jpg,.jpeg,.png">
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div> -->
    
    <!-- <div class="col-md-12">
        <label  for="exampleInputName1">Document</label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="document" style="padding:0px;" accept=".pdf" >
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div> -->
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
