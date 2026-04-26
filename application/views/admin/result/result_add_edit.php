<?php echo form_open(base_url('admin/examination/add_edit_result'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
    </div>
    
<div class="form-group">
        <label for="sid" class="col-md-5 control-label"> Type<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="type" class="form-control" required>
                <option value="">Select Type</option>
                  <option value="UG Result" <?=$row['type']=="UG Result"?"selected":"";?>>UG Result</option>
                  <option value="PG Result" <?=$row['type']=="PG Result"?"selected":"";?>>PG Result</option>
                  <option value="BED Result" <?=$row['type']=="BED Result"?"selected":"";?>>BED Result</option>
              </select>
        </div>
    </div>
    
    <div class="col-md-12">
        <label  for="exampleInputName1">Document<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="document" style="padding:0px;"  <?=$id?'':'required';?>>
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div>
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
