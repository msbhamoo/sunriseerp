<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<link href="<?php echo base_url(); ?>backend/multiselect/css/jquery.multiselect.css" rel="stylesheet">
<script src="<?php echo base_url(); ?>backend/multiselect/js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>backend/multiselect/js/jquery.multiselect.js"></script>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('admission'); ?></h1>
    </section>
    
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title titlefix"><i class="fa fa-pencil text-muted" style="margin-right: 6px;"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('admission'); ?></h3>
                        <div class="box-tools pull-right">
                            <?php if ($this->rbac->hasPrivilege('import_student', 'can_view')) { ?>
                                <a href="<?php echo site_url('admin/customstudentimport') ?>" class="btn btn-sm btn-default">
                                    <i class="fa fa-upload text-info"></i> Custom Import
                                </a>
                                <a href="<?php echo site_url('admin/bulkstudentimage') ?>" class="btn btn-sm btn-default">
                                    <i class="fa fa-file-image-o text-success"></i> Bulk Image Upload
                                </a>
                                <a href="<?php echo site_url('student/import') ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-upload"></i> <?php echo $this->lang->line('import_student'); ?>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                    <form id="form1" action="<?php echo site_url('student/create') ?>" id="employeeform"
                        name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                        <input type="hidden" name="enquiry_id" value="<?php echo isset($enquiry_data) ? $enquiry_data['id'] : ''; ?>">
                        <div class="">
                            <div class="bozero">
                                <div class="around10">

                                <?php 
                                $errors = [];
                                if (form_error('validate_resource')) {
                                    $errors[] = form_error('validate_resource');
                                }
                                if (form_error('validate_storage')) {
                                    $errors[] = form_error('validate_storage');
                                }

                                if (!empty($errors)): ?>
                                    <div class="alert alert-danger">
                                        <ul>
                                            <?php foreach ($errors as $error): ?>
                                            <li><?php echo $error; ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php endif;
                                
								?>

                                    <?php if ($this->session->flashdata('msg')) {
                                            ?>
                                    <?php
                                        echo $this->session->flashdata('msg');
                                            $this->session->unset_userdata('msg');
                                            ?>
                                    <?php }?>

                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <input type="hidden" name="sibling_name"
                                        value="<?php echo set_value('sibling_name'); ?>" id="sibling_name_next">
                                    <input type="hidden" name="sibling_id"
                                        value="<?php echo set_value('sibling_id', ''); ?>" id="sibling_id">
                                    <div class="row">
                                        <?php if (!$adm_auto_insert) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('admission_no'); ?></label>
                                                <small class="req"> *</small>
                                                <input autofocus="" id="admission_no" name="admission_no" placeholder=""
                                                    type="text" class="form-control"
                                                    value="<?php echo set_value('admission_no', isset($next_admission_no) ? $next_admission_no : ''); ?>" />
                                                <span
                                                    class="text-danger"><?php echo form_error('admission_no'); ?></span>
                                            </div>
                                        </div>
                                        <?php }?>
                                        <?php if ($sch_setting->roll_no) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('roll_number'); ?></label>
                                                <input id="roll_no" name="roll_no" placeholder="" type="text"
                                                    class="form-control" value="<?php echo set_value('roll_no'); ?>" />
                                                <span class="text-danger"><?php echo form_error('roll_no'); ?></span>
                                            </div>
                                        </div>
                                        <?php }?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small
                                                    class="req"> *</small>
                                                <select id="class_id" name="class_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
foreach ($classlist as $class) {
    ?>
                                                    <option value="<?php echo $class['id'] ?>" <?php
if (set_value('class_id') == $class['id']) {
        echo "selected=selected";
    }
    ?>><?php echo $class['class'] ?></option>
                                                    <?php
}
?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small
                                                    class="req"> *</small>
                                                <select id="section_id" name="section_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('first_name'); ?></label><small
                                                    class="req"> *</small>
                                                <input id="firstname" name="firstname" placeholder="" type="text"
                                                    class="form-control"
                                                    value="<?php echo set_value('firstname', isset($enquiry_data) ? $enquiry_data['name'] : ''); ?>" />
                                                <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                                            </div>
                                        </div>
                                        <?php if ($sch_setting->middlename) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('middle_name'); ?></label>
                                                <input id="middlename" name="middlename" placeholder="" type="text"
                                                    class="form-control"
                                                    value="<?php echo set_value('middlename'); ?>" />
                                                <span class="text-danger"><?php echo form_error('middlename'); ?></span>
                                            </div>
                                        </div>
                                        <?php }?>
                                        <?php if ($sch_setting->lastname) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('last_name'); ?></label>
                                                <input id="lastname" name="lastname" placeholder="" type="text"
                                                    class="form-control" value="<?php echo set_value('lastname'); ?>" />
                                                <span class="text-danger"><?php echo form_error('lastname'); ?></span>
                                            </div>
                                        </div>
                                        <?php }?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputFile">
                                                    <?php echo $this->lang->line('gender'); ?></label><small
                                                    class="req"> *</small>
                                                <select class="form-control" name="gender">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
foreach ($genderList as $key => $value) {
    ?>
                                                    <option value="<?php echo $key; ?>" <?php
if (set_value('gender') == $key) {
        echo "selected";
    }
    ?>><?php echo $value; ?></option>
                                                    <?php
}
?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('gender'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('date_of_birth'); ?></label><small
                                                    class="req"> *</small>
                                                <input id="dob" name="dob" placeholder="" type="text"
                                                    class="form-control date" value="<?php echo set_value('dob', (isset($enquiry_data) && !empty($enquiry_data['dob'])) ? date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($enquiry_data['dob'])) : ''); ?>" />
                                                <span class="text-danger"><?php echo form_error('dob'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <?php if ($sch_setting->category) {
    ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('category'); ?></label>
                                                <select id="category_id" name="category_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php foreach ($categorylist as $category) {?>
                                                    <option value="<?php echo $category['id'] ?>" <?php
if (set_value('category_id') == $category['id']) {
        echo "selected=selected";
    }
        ?>><?php echo $category['category'] ?></option>
                                                    <?php $count++;
    }
    ?>
                                                </select>
                                                <span
                                                    class="text-danger"><?php echo form_error('category_id'); ?></span>
                                            </div>
                                        </div>
                                        <?php }if ($sch_setting->religion) {?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('religion'); ?></label>
                                                <select class="form-control" name="religion" id="religion">
    <option value=""><?php echo $this->lang->line("select"); ?></option>
    <?php if (isset($religion_list)) { foreach ($religion_list as $religion_item) { ?>
        <option value="<?php echo $religion_item["religion"]; ?>" <?php if (set_value("religion", (isset($student["religion"]) ? $student["religion"] : (isset($religion) ? $religion : ""))) == $religion_item["religion"]) echo "selected"; ?>><?php echo $religion_item["religion"]; ?></option>
    <?php } } ?>
</select>
                                                <span class="text-danger"><?php echo form_error('religion'); ?></span>
                                            </div>
                                        </div>
                                        <?php }if ($sch_setting->cast) {?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('caste'); ?></label>
                                                <select class="form-control" name="cast" id="cast">
    <option value=""><?php echo $this->lang->line("select"); ?></option>
    <?php if (isset($cast_list)) { foreach ($cast_list as $cast_item) { ?>
        <option value="<?php echo $cast_item["cast"]; ?>" <?php if (set_value("cast", (isset($student["cast"]) ? $student["cast"] : (isset($cast) ? $cast : ""))) == $cast_item["cast"]) echo "selected"; ?>><?php echo $cast_item["cast"]; ?></option>
    <?php } } ?>
</select>
                                                <span class="text-danger"><?php echo form_error('cast'); ?></span>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="apaar_id">APAAR ID</label>
                                                <input id="apaar_id" name="apaar_id" placeholder="" type="text" class="form-control" value="<?php echo set_value('apaar_id'); ?>" />
                                                <span class="text-danger"><?php echo form_error('apaar_id'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="pen">PEN</label>
                                                <input id="pen" name="pen" placeholder="" type="text" class="form-control" value="<?php echo set_value('pen'); ?>" />
                                                <span class="text-danger"><?php echo form_error('pen'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="aadhaar_id">Aadhaar ID</label>
                                                <input id="aadhaar_id" name="aadhaar_id" placeholder="" type="text" class="form-control" value="<?php echo set_value('aadhaar_id'); ?>" />
                                                <span class="text-danger"><?php echo form_error('aadhaar_id'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="admission_type">Admission Type</label>
                                                <select class="form-control" name="admission_type">
                                                    <option value="New" <?php echo set_value('admission_type', 'New') == 'New' ? "selected" : ""; ?>>New</option>
                                                    <option value="Old" <?php echo set_value('admission_type') == 'Old' ? "selected" : ""; ?>>Old</option>
                                                    <option value="Added" <?php echo set_value('admission_type') == 'Added' ? "selected" : ""; ?>>Added</option>
                                                    <option value="Promotion" <?php echo set_value('admission_type') == 'Promotion' ? "selected" : ""; ?>>Promotion</option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('admission_type'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="display: flex; flex-wrap: wrap;">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="shrestha">Shrestha</label>
                                                <select class="form-control" name="shrestha">
                                                    <option value="No" <?php echo set_value('shrestha', 'No') == 'No' ? "selected" : ""; ?>>No</option>
                                                    <option value="Yes" <?php echo set_value('shrestha') == 'Yes' ? "selected" : ""; ?>>Yes</option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('shrestha'); ?></span>
                                            </div>
                                        </div>

                                        <?php if ($sch_setting->rte) { ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('rte'); ?></label>
                                                <div class="radio" style="margin-top: 2px;">
                                                    <label><input class="radio-inline" type="radio" name="rte" value="Yes" <?php echo set_value('rte') == "yes" ? "checked" : ""; ?>><?php echo $this->lang->line('yes'); ?></label>
                                                    <label><input class="radio-inline" checked="checked" type="radio" name="rte" value="No" <?php echo set_value('rte') == "no" ? "checked" : ""; ?>><?php echo $this->lang->line('no'); ?></label>
                                                </div>
                                                <span class="text-danger"><?php echo form_error('rte'); ?></span>
                                            </div>
                                        </div>
                                        <?php } ?>
                                        <?php if ($sch_setting->mobile_no) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('mobile_number'); ?></label>
                                                <input id="mobileno" name="mobileno" placeholder="" type="text"
                                                    class="form-control" value="<?php echo set_value('mobileno', isset($enquiry_data) ? $enquiry_data['contact'] : ''); ?>" />
                                                <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                                            </div>
                                        </div>
                                        <?php }if ($sch_setting->student_email) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('email'); ?></label>
                                                <input id="email" name="email" placeholder="" type="text"
                                                    class="form-control" value="<?php echo set_value('email', isset($enquiry_data) ? $enquiry_data['email'] : ''); ?>" />
                                                <span class="text-danger"><?php echo form_error('email'); ?></span>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                    <div class="row">
                                        <?php if ($sch_setting->admission_date) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('admission_date'); ?></label>
                                                <input id="admission_date" name="admission_date" placeholder=""
                                                    type="text" class="form-control date"
                                                    value="<?php echo set_value('admission_date', date($this->customlib->getSchoolDateFormat())); ?>"
                                                    readonly="readonly" />
                                                <span
                                                    class="text-danger"><?php echo form_error('admission_date'); ?></span>
                                            </div>
                                        </div>
                                        <?php }if ($sch_setting->student_photo) {?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputFile"><?php echo $this->lang->line('student_photo'); ?>
                                                    (100px X 100px)</label>
                                                <div><input class="filestyle form-control" type='file' name='image'
                                                        id="image" size='20' />
                                                </div>
                                                <span class="text-danger"><?php echo form_error('file'); ?></span>
                                            </div>
                                        </div>
                                        <?php
}
if ($sch_setting->is_blood_group) {
    ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('blood_group'); ?></label>
                                                <?php
?>
                                                <select class="form-control" rows="3" placeholder="" name="blood_group">
                                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                                    <?php foreach ($bloodgroup as $bgkey => $bgvalue) {
        ?>
                                                    <option value="<?php echo $bgvalue ?>"><?php echo $bgvalue ?>
                                                    </option>

                                                    <?php }?>
                                                </select>
                                                <span
                                                    class="text-danger"><?php echo form_error('blood_group'); ?></span>
                                            </div>
                                        </div>
                                        <?php
}
if ($sch_setting->is_student_house) {
    ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('house') ?></label>
                                                <select class="form-control" rows="3" placeholder="" name="house">
                                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                                    <?php foreach ($houses as $hkey => $hvalue) {
        ?>
                                                    <option value="<?php echo $hvalue["id"] ?>">
                                                        <?php echo $hvalue["house_name"] ?></option>

                                                    <?php }?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('house'); ?></span>
                                            </div>
                                        </div>

<?php
}
?>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="is_staff_kid">Is Staff Kid?</label>
                                                <select class="form-control" name="is_staff_kid" id="is_staff_kid" onchange="if(this.value == '1') { $('#staff_dropdown_container').show(); } else { $('#staff_dropdown_container').hide(); $('#staff_id').val(''); }">
                                                    <option value="0" <?php echo set_select('is_staff_kid', '0', true); ?>>No</option>
                                                    <option value="1" <?php echo set_select('is_staff_kid', '1'); ?>>Yes</option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('is_staff_kid'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3" id="staff_dropdown_container" style="display: <?php echo set_value('is_staff_kid') == '1' ? 'block' : 'none'; ?>;">
                                            <div class="form-group">
                                                <label for="staff_id">Staff Name</label>
                                                <select class="form-control" name="staff_id" id="staff_id">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php foreach ($staffList as $staff) { ?>
                                                        <option value="<?php echo $staff['id']; ?>" <?php echo set_select('staff_id', $staff['id']); ?>><?php echo $staff['name'] . ' ' . $staff['surname'] . ' (' . $staff['employee_id'] . ')'; ?></option>
                                                    <?php } ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('staff_id'); ?></span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <?php if ($sch_setting->student_height) {?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('height'); ?></label>
                                                <?php ?>
                                                <input type="text" name="height" class="form-control"
                                                    value="<?php echo set_value('height'); ?>">
                                                <span class="text-danger"><?php echo form_error('height'); ?></span>
                                            </div>
                                        </div>
                                        <?php }if ($sch_setting->student_weight) {?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('weight'); ?></label>
                                                <?php ?>
                                                <input type="text" name="weight" class="form-control"
                                                    value="<?php echo set_value('weight'); ?>">
                                                <span class="text-danger"><?php echo form_error('weight'); ?></span>
                                            </div>
                                        </div>
                                        <?php }if ($sch_setting->measurement_date) {?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('measurement_date'); ?></label>
                                                <?php ?>
                                                <input type="text" id="measure_date"
                                                    value="<?php echo set_value('measure_date', date($this->customlib->getSchoolDateFormat())); ?>"
                                                    name="measure_date" class="form-control date">
                                                <span
                                                    class="text-danger"><?php echo form_error('measure_date'); ?></span>
                                            </div>
                                        </div>
                                        <?php }?>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group">
                                                <label
                                                    for="exampleInputEmail1"><?php echo $this->lang->line('fees_discount'); ?></label>
                                                <input id="fees_discount" name="fees_discount" placeholder=""
                                                    type="text" class="form-control"
                                                    value="<?php echo set_value('fees_discount', 0); ?>" />
                                                <span
                                                    class="text-danger"><?php echo form_error('fees_discount'); ?></span>
                                            </div>
                                        </div>

                                        <div class="col-md-3 pt25">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <button type="button" style="margin-bottom: 5px;" class="btn btn-sm btn-primary mysiblings anchorbtn"><i
                                                            class="fa fa-plus"></i>
                                                        <?php echo $this->lang->line('add_sibling'); ?></button>
                                                </div>
                                                <div class="col-md-12">
                                                    <div id='sibling_name_container'>
                                                        <?php 
                                                        $sibling_names_val = set_value('sibling_name');
                                                        $sibling_ids_val = set_value('sibling_id');
                                                        if (!empty($sibling_ids_val) && !empty($sibling_names_val)) {
                                                            $s_ids = explode(',', $sibling_ids_val);
                                                            $s_names = explode(',', $sibling_names_val);
                                                            foreach ($s_ids as $k => $sid) {
                                                                if (isset($s_names[$k]) && $sid != 0) {
                                                                    echo '<span class="label label-success sibling-badge" style="margin-right:5px; display:inline-block; margin-bottom:5px;" data-id="'.$sid.'" data-name="'.$s_names[$k].'">' . $s_names[$k] . ' <i class="fa fa-times remove-sibling-badge" style="cursor:pointer; margin-left:3px;"></i></span>';
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <?php
echo display_custom_fields('students');
?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                      <?php   if ($sch_setting->student_form_multi_class=='enabled') { ?>
                        <div class="bozero">
                            <div class="relative">
                                <h4 class="pagetitleh2">
                                    <?php echo $this->lang->line('multi_class_student'); ?>
                                </h4>
                                <div class="pull-right box-tools impbtntitle">
                                    <button class="btn btn-primary pull-right add_class" type="button"> <i
                                            class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?></button>
                                </div>
                            </div>

                            <div class="row around10">

                                <div class="col-md-12">
                                    <div class="row_list">

                                        <?php
                                            $mul_classes = $this->input->post('multi_class_row') ?: 0;
                                            if (!is_array($mul_classes) && $mul_classes == 0) {
                                            ?>
                                        <div class="row">
                                            <input type="hidden" name="multi_class_row[]" value="1" />
                                            <div class="col-md-3 col-lg-3 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">
                                                        <?php echo $this->lang->line('class'); ?></label>
                                                    <select class="form-control class_multi" id="multiclass[1][class]"
                                                        name="multiclass[1][class]">

                                                        <option value=""><?php echo $this->lang->line('select'); ?>
                                                        </option>
                                                        <?php
                                                                foreach ($classlist as $class) {
                                                                ?>
                                                        <option value="<?php echo $class['id'] ?>" <?php
                                                                                                                if (set_value('class_id') == $class['id']) {
                                                                                                                    echo "selected=selected";
                                                                                                                }
                                                                                                                ?>>
                                                            <?php echo $class['class'] ?></option>
                                                        <?php
                                                                }
                                                                ?>
                                                    </select>
                                                    <span
                                                        class="text-danger"><?php echo form_error('multiclass_class_1'); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3 col-sm-5 section_div">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">
                                                        <?php echo $this->lang->line('section'); ?></label>
                                                    <select id="multiclass_section_1" name="multiclass[1][section]"
                                                        class="form-control section_multi">
                                                        <option value=""><?php echo $this->lang->line('select'); ?>
                                                        </option>
                                                    </select>

                                                    <span
                                                        class="text-danger"><?php echo form_error('multiclass_section_1'); ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-1 col-lg-1 col-sm-2">
                                                <label class="displayblock opacity d-sm-none">&nbsp;</label>
                                                <button class="btn btn-danger btn-sm remove rmv_row delete-w-40"
                                                    type="button"><i class="fa fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <?php

                                            } else {
                                                foreach ($mul_classes as $mul_class_key => $mul_class_value) {

                                                ?>
                                        <div class="row">
                                            <input type="hidden" name="multi_class_row[]"
                                                value="<?php echo $mul_class_value; ?>" />
                                            <div class="col-md-3 col-lg-3 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">
                                                        <?php echo $this->lang->line('class'); ?></label>
                                                    <select class="form-control class_multi"
                                                        id="multiclass_class_<?php echo $mul_class_value; ?>"
                                                        name="multiclass[<?php echo $mul_class_value; ?>][class]">

                                                        <option value=""><?php echo $this->lang->line('select'); ?>
                                                        </option>
                                                        <?php
                                                                    foreach ($classlist as $class) {
                                                                    ?>

                                                        <option value="<?php echo $class['id'] ?>" <?php
                                                                                                                    if (set_value("multiclass[" . $mul_class_value . "][class]") == $class['id']) {
                                                                                                                        echo "selected=selected";
                                                                                                                    }
                                                                                                                    ?>>
                                                            <?php echo $class['class'] ?></option>
                                                        <?php
                                                                    }
                                                                    ?>
                                                    </select>
                                                    <span
                                                        class="text-danger"><?php echo form_error("multiclass[" . $mul_class_value . "][class]"); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3 col-sm-5 section_div">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">
                                                        <?php echo $this->lang->line('section'); ?></label>
                                                    <select id="multiclass_section_<?php echo $mul_class_value; ?>"
                                                        name="multiclass[<?php echo $mul_class_value; ?>][section]"
                                                        class="form-control section_multi">
                                                        <option value=""><?php echo $this->lang->line('select'); ?>
                                                        </option>
                                                    </select>

                                                    <span
                                                        class="text-danger"><?php echo form_error("multiclass[".$mul_class_value."][section]"); ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-1 col-lg-1 col-sm-2">
                                                <label class="displayblock opacity d-sm-none">&nbsp;</label>
                                                <button class="btn btn-danger btn-sm remove rmv_row delete-w-40"
                                                    type="button"><i class="fa fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <?php
                                                }
                                                ?>

                                        <?php
                                            }

                                            ?>

                                    </div>
                                </div>
                            </div>

                        </div>


                    <?php } ?>
                         

                        <?php
                        if ($this->module_lib->hasActive('transport')) {
                        ?>

                        <?php if ($sch_setting->route_list) {
    ?>
                        <?php
if ($this->module_lib->hasActive('transport')) {
        ?>
                        <div class="bozero">
                            <h4 class="pagetitleh2">
                                <?php echo $this->lang->line('transport_details'); ?>
                            </h4>

                            <div class="row around10">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('route_list'); ?></label>
                                        <select class="form-control" onchange="get_pickup_point(this.value,'')" id="vehroute_id" name="vehroute_id">

                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
foreach ($vehroutelist as $vehroute) {
            ?>
                                            <optgroup label=" <?php echo $vehroute['route_title']; ?>">
                                                <?php
$vehicles = $vehroute['vehicles'];
            if (!empty($vehicles)) {
                foreach ($vehicles as $key => $value) {
                    ?>

                                                <option value="<?php echo $value->vec_route_id ?>"
                                                    <?php echo set_select('vehroute_id', $value->vec_route_id); ?>
                                                    data-fee="">
                                                    <?php echo $value->vehicle_no ?>
                                                </option>
                                                <?php
}
            }
            ?>
                                            </optgroup>
                                            <?php
}
        ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('vehroute_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('pickup_point'); ?></label>
                                        <select class="form-control" id="pickup_point" name="route_pickup_point_id" onchange="show_transport_fee()">

                                        </select>
                                        <span id="pickup_point_fee_display" style="color: green; font-weight: bold; display: block; margin-top: 5px;"></span>
                                        <span
                                            class="text-danger"><?php echo form_error('route_pickup_point_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Transport Fee Type</label>
                                        <select class="form-control" id="transport_fee_type" name="transport_fee_type" onchange="toggleTransportMonth(); show_transport_fee();">
                                            <option value="Yearly" <?php echo set_select('transport_fee_type', 'Yearly', TRUE); ?>>Yearly</option>
                                            <option value="Monthly" <?php echo set_select('transport_fee_type', 'Monthly'); ?>>Monthly</option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('transport_fee_type'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3" id="transport_fees_month_div">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('fees_month'); ?></label>

                                        <select class="form-control" id="transport_feemaster_id"
                                            name="transport_feemaster_id[]" multiple="multiple">

                                            <?php
foreach ($transport_fees as $key => $value) {
            ?>
                                            <option <?php echo set_select('transport_feemaster_id[]', $value['id']); ?>
                                                value="<?php echo $value['id']; ?>">
                                                <?php echo $this->lang->line(strtolower($value['month'])); ?></option>
                                            <?php
}
        ?>

                                        </select>

                                        <span
                                            class="text-danger"><?php echo form_error('transport_feemaster_id[]'); ?></span>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                        
                        <?php
if ($this->module_lib->hasActive('hostel')) {
        ?>
                        <?php if ($sch_setting->hostel_id) {
            ?>
                        <div class="bozero">
                            <h4 class="pagetitleh2">
                                <?php echo $this->lang->line('hostel_details'); ?></label></label>
                            </h4>

                            <div class="row around10">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('hostel'); ?></label>

                                        <select class="form-control" id="hostel_id" name="hostel_id">

                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
foreach ($hostelList as $hostel_key => $hostel_value) {
                ?>

                                            <option value="<?php echo $hostel_value['id'] ?>"
                                                <?php echo set_select('hostel_id', $hostel_value['id']); ?>>
                                                <?php echo $hostel_value['hostel_name']; ?>
                                            </option>
                                            <?php
}
            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('hostel_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('room_no'); ?></label>
                                        <select id="hostel_room_id" name="hostel_room_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('hostel_room_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php }?> <?php }
}
?>
                        <div class="mainstudent">
                            <div id="fade"></div>
                            <div id="modal">

                                <i class="fa fa-spinner fa-spin fa-1x fa-fw"></i><span class="sr-only">Loading...</span>
                                <img id="loader" src="<?php //echo base_url('backend/images/chatloading.gif'); ?>">
                            </div>

                            <h4 class="pagetitleh2">
                                <?php echo $this->lang->line('fees_details'); ?>
                                <span class="float-right bmedium total_fees_alloted">
                                    <span id="total_fees_amount">0.00</span>
                                    <input type="hidden" name="total_post_fees" id="total_post_fees" value="0.00">
                                </span>
                            </h4>
                            <div class="row around10">
                                <div class="col-md-12" id="fee_groups_container">
                                </div>
                                </div>
                            </div>
                        </div>

                        <!-- fees discount group -->
                        <div class="mainstudent discount_div" style="display:none;">
                            <div id="fade"></div>
                            <div id="modal">
                                <i class="fa fa-spinner fa-spin fa-1x fa-fw"></i><span class="sr-only">Loading...</span>
                                <img id="loader" src="<?php //echo base_url('backend/images/chatloading.gif'); ?>">
                            </div>
                            <h4 class="pagetitleh2"><?php echo $this->lang->line('fees_discount_details'); ?>

                                <span class="float-right bmedium total_discount_alloted">
                                </span>
                            </h4>
                            <div class="row around10">
                                <div class="col-md-12">
                                    <?php
    if (!empty($feediscountList)) {  ?>
                                    <div class="table-responsive border0">
                                        <table class="table mb0">
                                            <tbody>
                                                <?php
            foreach($feediscountList as $key=>$feediscount){  ?>
                                                <tr>
                                                    <td colspan="3" class="mailbox-name white-space-nowrap border0">
                                                        <div class="panel-group1 mb0">
                                                            <div class="panel panel-default1">
                                                                <div class="panel-heading pt5 pb5">
                                                                    <h6
                                                                        class="panel-title panel-title1 overflow-hidden">
                                                                        <input
                                                                            class="discount_group_chk vertical-middle"
                                                                            type="checkbox" name="discount_id[]"
                                                                            value="<?php echo $feediscount['id']; ?>"
                                                                            <?php echo set_checkbox('discount_id[]', $feediscount['id']); ?>>
                                                                        <a class="display-inline collapsed box-plus-panel"
                                                                            data-toggle="collapse"
                                                                            href="#collapse_fees_<?php echo $feediscount['id'] ?>">
                                                                            <span
                                                                                class="font14"><?php  echo $feediscount['name']." - ".$feediscount['code']; ?></span></a>
                                                                        <span
                                                                            class="float-right bmedium pt3 discount_group_total"
                                                                            data-discount="<?php echo $feediscount['amount']; ?>"><?php  ?></span>
                                                                    </h6>
                                                                </div>
                                                                <div id="collapse_fees_<?php echo $feediscount['id']; ?>"
                                                                    class="panel-collapse collapse">
                                                                    <ul class="list-group student_fee_list ui-sortable student-list-sm">
                                                                        <li class="list-group-item">
                                                                            <div class="due_date bmedium pl-65">
                                                                                <?php echo $this->lang->line('name'); ?>
                                                                            </div>
                                                                            <div class="due_date bmedium pl-65">
                                                                                <?php echo $this->lang->line('discount_code'); ?>
                                                                            </div>
                                                                            <div class="due_date bmedium pl-65">
                                                                                <?php echo $this->lang->line('type'); ?>
                                                                            </div>
                                                                            <div class="tools bmedium">
                                                                                <?php echo $this->lang->line('amount'); ?>
                                                                                (<?php echo $currency_symbol; ?>)</div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="due_date pl-65">
                                                                                <?php echo $feediscount['name']; ?>
                                                                            </div>
                                                                            <div class="due_date pl-65">
                                                                                <?php echo $feediscount['code']; ?>
                                                                            </div>
                                                                            <div class="due_date pl-65">
                                                                                <?php echo $this->lang->line($feediscount['type']); ?>
                                                                            </div>
                                                                            <div class="tools">
                                                                                <?php
                    if(isset($feediscount['type']) && $feediscount['type']=="percentage"){
                        echo $feediscount['percentage']."%";
                    }else if(isset($feediscount['amount'])){
                        $amount   =  $feediscount['amount'];   
                        if($amount > 0.00){
                            echo amountFormat($amount)." (".$currency_symbol.")";
                        } 
                    } 
                ?>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!-- fees discount group -->

                        <?php if (($sch_setting->father_name) || ($sch_setting->father_phone) || ($sch_setting->father_occupation) || ($sch_setting->father_pic) || ($sch_setting->mother_name) || ($sch_setting->mother_phone) || ($sch_setting->mother_occupation) || ($sch_setting->mother_pic) || ($sch_setting->guardian_name) || ($sch_setting->guardian_occupation) || ($sch_setting->guardian_relation) || ($sch_setting->guardian_phone) || ($sch_setting->guardian_email) || ($sch_setting->guardian_pic) || ($sch_setting->guardian_address)) { ?>
                        <div class="bozero">
                            <h4 class="pagetitleh2"><?php echo $this->lang->line('parent_guardian_detail'); ?></h4>
                            <div class="around10">
                                <div class="row">
                                    <?php if ($sch_setting->father_name) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('father_name'); ?></label>
                                            <input id="father_name" name="father_name" placeholder="" type="text"
                                                class="form-control" value="<?php echo set_value('father_name', isset($enquiry_data) ? $enquiry_data['father_name'] : ''); ?>" />
                                            <span class="text-danger"><?php echo form_error('father_name'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->father_phone) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('father_phone'); ?></label>
                                            <input id="father_phone" name="father_phone" placeholder="" type="text"
                                                class="form-control" value="<?php echo set_value('father_phone'); ?>" />
                                            <span class="text-danger"><?php echo form_error('father_phone'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->father_occupation) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('father_occupation'); ?></label>
                                            <input id="father_occupation" name="father_occupation" placeholder=""
                                                type="text" class="form-control"
                                                value="<?php echo set_value('father_occupation'); ?>" />
                                            <span
                                                class="text-danger"><?php echo form_error('father_occupation'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->father_pic) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputFile"><?php echo $this->lang->line('father_photo'); ?>
                                                (100px X 100px)</label>
                                            <div><input class="filestyle form-control" type='file' name='father_pic'
                                                    id="file" size='20' />
                                            </div>
                                            <span class="text-danger"><?php echo form_error('file'); ?></span>
                                        </div>
                                    </div>
                                    <?php }?>
                                </div>
                                <div class="row">
                                    <?php if ($sch_setting->mother_name) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('mother_name'); ?></label>
                                            <input id="mother_name" name="mother_name" placeholder="" type="text"
                                                class="form-control" value="<?php echo set_value('mother_name', isset($enquiry_data) ? $enquiry_data['mother_name'] : ''); ?>" />
                                            <span class="text-danger"><?php echo form_error('mother_name'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->mother_phone) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('mother_phone'); ?></label>
                                            <input id="mother_phone" name="mother_phone" placeholder="" type="text"
                                                class="form-control" value="<?php echo set_value('mother_phone'); ?>" />
                                            <span class="text-danger"><?php echo form_error('mother_phone'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->mother_occupation) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('mother_occupation'); ?></label>
                                            <input id="mother_occupation" name="mother_occupation" placeholder=""
                                                type="text" class="form-control"
                                                value="<?php echo set_value('mother_occupation'); ?>" />
                                            <span
                                                class="text-danger"><?php echo form_error('mother_occupation'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->mother_pic) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputFile"><?php echo $this->lang->line('mother_photo'); ?>
                                                (100px X 100px)</label>
                                            <div><input class="filestyle form-control" type='file' name='mother_pic'
                                                    id="file" size='20' />
                                            </div>
                                            <span class="text-danger"><?php echo form_error('file'); ?></span>
                                        </div>
                                    </div>
                                    <?php }?>
                                </div>
                                <?php
if ($sch_setting->guardian_name) {
        ?>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label><?php echo $this->lang->line('if_guardian_is'); ?><small class="req">
                                                *</small>&nbsp;&nbsp;&nbsp;</label>
                                        <label class="radio-inline">
                                            <input type="radio" name="guardian_is" <?php
echo set_value('guardian_is', 'father') == "father" ? "checked" : "";
        ?> value="father"> <?php echo $this->lang->line('father'); ?>
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="guardian_is" <?php
echo set_value('guardian_is') == "mother" ? "checked" : "";
        ?> value="mother"> <?php echo $this->lang->line('mother'); ?>
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="guardian_is" <?php
echo set_value('guardian_is') == "other" ? "checked" : "";
        ?> value="other"> <?php echo $this->lang->line('other'); ?>
                                        </label>
                                        <span class="text-danger"><?php echo form_error('guardian_is'); ?></span>
                                    </div>
                                </div>
                                <?php
}
    ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <?php
if ($sch_setting->guardian_name) {
        ?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('guardian_name'); ?></label><small
                                                        class="req"> *</small>
                                                    <input id="guardian_name" name="guardian_name" placeholder=""
                                                        type="text" class="form-control"
                                                        value="<?php echo set_value('guardian_name'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('guardian_name'); ?></span>
                                                </div>
                                            </div>
                                            <?php }if ($sch_setting->guardian_relation) {?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('guardian_relation'); ?></label>
                                                    <input id="guardian_relation" name="guardian_relation"
                                                        placeholder="" type="text" class="form-control"
                                                        value="<?php echo set_value('guardian_relation'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('guardian_relation'); ?></span>
                                                </div>
                                            </div>
                                            <?php }?>
                                        </div>
                                        <div class="row">
                                            <?php
if ($sch_setting->guardian_phone) {
        ?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('guardian_phone'); ?></label><small
                                                        class="req"> *</small>
                                                    <input id="guardian_phone" name="guardian_phone" placeholder=""
                                                        type="text" class="form-control"
                                                        value="<?php echo set_value('guardian_phone'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('guardian_phone'); ?></span>
                                                </div>
                                            </div>
                                            <?php }
    if ($sch_setting->guardian_occupation) {
        ?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('guardian_occupation'); ?></label>
                                                    <input id="guardian_occupation" name="guardian_occupation"
                                                        placeholder="" type="text" class="form-control"
                                                        value="<?php echo set_value('guardian_occupation'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('guardian_occupation'); ?></span>
                                                </div>
                                            </div>
                                            <?php }?>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->guardian_email) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputEmail1"><?php echo $this->lang->line('guardian_email'); ?></label>
                                            <input id="guardian_email" name="guardian_email" placeholder="" type="text"
                                                class="form-control"
                                                value="<?php echo set_value('guardian_email'); ?>" />
                                            <span class="text-danger"><?php echo form_error('guardian_email'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->guardian_pic) {?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label
                                                for="exampleInputFile"><?php echo $this->lang->line('guardian_photo'); ?>
                                                (100px X 100px)</label>
                                            <div><input class="filestyle form-control" type='file' name='guardian_pic'
                                                    id="file" size='20' />
                                            </div>
                                            <span class="text-danger"><?php echo form_error('file'); ?></span>
                                        </div>
                                    </div>
                                    <?php }if ($sch_setting->guardian_address) {?>
                                    <div class="col-md-6">
                                        <label
                                            for="exampleInputEmail1"><?php echo $this->lang->line('guardian_address'); ?></label>
                                        <textarea id="guardian_address" name="guardian_address" placeholder=""
                                            class="form-control"
                                            rows="2"><?php echo set_value('guardian_address'); ?></textarea>
                                        <span class="text-danger"><?php echo form_error('guardian_address'); ?></span>
                                    </div>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                        <?php }?>
                        <div class="box-group collapsed-box">
                            <div class="panel box collapsed-box border0 mb0">
                                <div class="addmoredetail-title">
                                    <a data-widget="collapse" data-original-title="Collapse"
                                        class="collapsed btn boxplus">
                                        <i
                                            class="fa fa-fw fa-plus"></i><?php echo $this->lang->line('add_more_details'); ?>
                                    </a>
                                </div>
                                <div class="box-body">
                                    <div class="mb25 bozero">
                                        <h4 class="pagetitleh2">
                                            <?php echo $this->lang->line('student_address_details'); ?></h4>

                                        <div class="row around10">
                                            <?php if ($sch_setting->current_address) {?>
                                            <div class="col-md-6">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="autofill_current_address"
                                                            onclick="return auto_fill_guardian_address();">
                                                        <?php echo $this->lang->line('if_guardian_address_is_current_address'); ?>
                                                    </label>
                                                </div>
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('current_address'); ?></label>
                                                    <textarea id="current_address" name="current_address" placeholder=""
                                                        class="form-control"><?php echo set_value('current_address'); ?></textarea>
                                                    <span
                                                        class="text-danger"><?php echo form_error('current_address'); ?></span>
                                                </div>
                                            </div>
                                            <?php }if ($sch_setting->permanent_address) {?>
                                            <div class="col-md-6">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="autofill_address"
                                                            onclick="return auto_fill_address();">
                                                        <?php echo $this->lang->line('if_permanent_address_is_current_address'); ?>
                                                    </label>
                                                </div>
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('permanent_address'); ?></label>
                                                    <textarea id="permanent_address" name="permanent_address"
                                                        placeholder=""
                                                        class="form-control"><?php echo set_value('permanent_address'); ?></textarea>
                                                    <span
                                                        class="text-danger"><?php echo form_error('permanent_address'); ?></span>
                                                </div>
                                            </div>
                                            <?php }?>
                                        </div>
                                    </div>

                                    <div class="tshadow mb25 bozero">
                                        <h4 class="pagetitleh2">
                                            <?php echo $this->lang->line('miscellaneous_details'); ?>
                                        </h4>
                                        <div class="row around10">
                                            <?php if ($sch_setting->bank_account_no) {?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('bank_account_number'); ?></label>
                                                    <input id="bank_account_no" name="bank_account_no" placeholder=""
                                                        type="text" class="form-control"
                                                        value="<?php echo set_value('bank_account_no'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('bank_account_no'); ?></span>
                                                </div>
                                            </div><?php }if ($sch_setting->bank_name) {?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('bank_name'); ?></label>
                                                    <input id="bank_name" name="bank_name" placeholder="" type="text"
                                                        class="form-control"
                                                        value="<?php echo set_value('bank_name'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('bank_name'); ?></span>
                                                </div>
                                            </div><?php }if ($sch_setting->ifsc_code) {?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('ifsc_code'); ?></label>
                                                    <input id="ifsc_code" name="ifsc_code" placeholder="" type="text"
                                                        class="form-control"
                                                        value="<?php echo set_value('ifsc_code'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('ifsc_code'); ?></span>
                                                </div>
                                            </div>
                                            <?php }?>
                                        </div>
                                        <div class="row around10">
                                            <?php if ($sch_setting->national_identification_no) {?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">
                                                        <?php echo $this->lang->line('national_identification_number'); ?>
                                                    </label>
                                                    <input id="adhar_no" name="adhar_no" placeholder="" type="text"
                                                        class="form-control"
                                                        value="<?php echo set_value('adhar_no'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('adhar_no'); ?></span>
                                                </div>
                                            </div>
                                            <?php }if ($sch_setting->local_identification_no) {?>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">
                                                        <?php echo $this->lang->line('local_identification_number'); ?>
                                                    </label>
                                                    <input id="samagra_id" name="samagra_id" placeholder="" type="text"
                                                        class="form-control"
                                                        value="<?php echo set_value('samagra_id'); ?>" />
                                                    <span
                                                        class="text-danger"><?php echo form_error('samagra_id'); ?></span>
                                                </div>
                                            </div>
                                            <?php }if ($sch_setting->previous_school_details) {?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('previous_school_details'); ?></label>
                                                    <textarea class="form-control" rows="3" placeholder=""
                                                        name="previous_school"></textarea>
                                                    <span
                                                        class="text-danger"><?php echo form_error('previous_school'); ?></span>
                                                </div>
                                            </div>
                                            <?php }if ($sch_setting->student_note) {?>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="exampleInputEmail1"><?php echo $this->lang->line('note'); ?></label>
                                                    <textarea class="form-control" rows="3" placeholder=""
                                                        name="note"></textarea>
                                                    <span class="text-danger"><?php echo form_error('note'); ?></span>
                                                </div>
                                            </div>
                                            <?php }?>
                                        </div>
                                    </div>
                                    <div id='upload_documents_hide_show'>
                                        <?php if ($sch_setting->upload_documents) {?>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="tshadow bozero">
                                                    <h4 class="pagetitleh2">
                                                        <?php echo $this->lang->line('upload_documents'); ?></h4>
                                                    <div class="row around10">
                                                        <div class="col-md-6">
                                                            <table class="table">
                                                                <tbody>
                                                                    <tr>
                                                                        <th style="width: 10px">#</th>
                                                                        <th><?php echo $this->lang->line('title'); ?>
                                                                        </th>
                                                                        <th><?php echo $this->lang->line('documents'); ?>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>1.</td>
                                                                        <td><input type="text" name='first_title'
                                                                                class="form-control" placeholder="">
                                                                        </td>
                                                                        <td>
                                                                            <input class="filestyle form-control"
                                                                                type='file' name='first_doc' id="doc1">
                                                                            <span
                                                                                class="text-danger"><?php echo form_error('first_doc'); ?></span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>2.</td>
                                                                        <td><input type="text" name='second_title'
                                                                                class="form-control" placeholder="">
                                                                        </td>
                                                                        <td>
                                                                            <input class="filestyle form-control"
                                                                                type='file' name='second_doc' id="doc1">
                                                                            <span
                                                                                class="text-danger"><?php echo form_error('second_doc'); ?></span>
                                                                        </td>
                                                                    </tr>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <table class="table">
                                                                <tbody>
                                                                    <tr>
                                                                        <th style="width: 10px">#</th>
                                                                        <th><?php echo $this->lang->line('title'); ?>
                                                                        </th>
                                                                        <th><?php echo $this->lang->line('documents'); ?>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>3.</td>
                                                                        <td><input type="text" name='fourth_title'
                                                                                class="form-control" placeholder="">
                                                                        </td>
                                                                        <td>
                                                                            <input class="filestyle form-control"
                                                                                type='file' name='fourth_doc' id="doc1">
                                                                            <span
                                                                                class="text-danger"><?php echo form_error('fourth_doc'); ?></span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>4.</td>
                                                                        <td><input type="text" name='fifth_title'
                                                                                class="form-control" placeholder="">
                                                                        </td>
                                                                        <td>
                                                                            <input class="filestyle form-control"
                                                                                type='file' name='fifth_doc' id="doc1">
                                                                            <span
                                                                                class="text-danger"><?php echo form_error('fifth_doc'); ?></span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-info pull-right"
                                id="addloader"><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>
</section>
</div>

<div class="modal fade" id="mySiblingModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title modal_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal">
                    <div class="box-body pt0 pb0">
                        <input type="hidden" class="form-control" id="transport_student_session_id" value="0"
                            readonly="readonly" />
                        <div class="form-group">
                            <div class="sibling_msg">
                            </div>
                            <!-- Search Sibling Option -->
                            <div class="col-sm-12" style="margin-bottom: 15px; position: relative;">
                                <label>Search Student <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" id="search_sibling_input" class="form-control" placeholder="Search by Name, Admission No..." autocomplete="off">
                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                </div>
                                <div id="search_sibling_results" style="position: absolute; width: calc(100% - 30px); background: #fff; border: 1px solid #ccc; border-top: none; z-index: 1000; max-height: 250px; overflow-y: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: none;"></div>
                            </div>
                            
                            <div class="col-sm-12" id="sibling_details_card" style="display: none; background: #f8f9fa; border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin-bottom: 15px;">
                                <table class="table table-condensed table-striped" style="margin-bottom: 0;">
                                    <tr>
                                        <th style="width: 120px; color: #555;">Name</th>
                                        <td id="sib_dtl_name"></td>
                                    </tr>
                                    <tr>
                                        <th style="width: 120px; color: #555;">Admission No</th>
                                        <td id="sib_dtl_adm_no"></td>
                                    </tr>
                                    <tr>
                                        <th style="width: 120px; color: #555;">Class</th>
                                        <td id="sib_dtl_class"></td>
                                    </tr>
                                    <tr>
                                        <th style="width: 120px; color: #555;">Guardian</th>
                                        <td id="sib_dtl_guardian"></td>
                                    </tr>
                                    <tr>
                                        <th style="width: 120px; color: #555;">Mobile</th>
                                        <td id="sib_dtl_mobile"></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-sm-12" style="text-align: center; margin-bottom: 10px; font-weight: bold; color: #777;">
                                - OR -
                            </div>
                            <!-- End Search Sibling Option -->
                            <label for="inputEmail3"
                                class="col-sm-2 control-label"><?php echo $this->lang->line('class'); ?></label>
                            <div class="col-sm-10">
                                <select id="sibiling_class_id" name="sibiling_class_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php
foreach ($classlist as $class) {
    ?>
                                    <option value="<?php echo $class['id'] ?>" <?php
if (set_value('sibiling_class_id') == $class['id']) {
        echo "selected=selected";
    }
    ?>><?php echo $class['class'] ?></option>
                                    <?php
$count++;
}
?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3"
                                class="col-sm-2 control-label"><?php echo $this->lang->line('section'); ?></label>
                            <div class="col-sm-10">
                                <select id="sibiling_section_id" name="sibiling_section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="transport_amount_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3"
                                class="col-sm-2 control-label"><?php echo $this->lang->line('student'); ?>
                            </label>
                            <div class="col-sm-10">
                                <select id="sibiling_student_id" name="sibiling_student_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="sibiling_student_id
"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary add_sibling" id="load"
                    data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><i
                        class="fa fa-user"></i> <?php echo $this->lang->line('add'); ?></button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$('#addloader').on('click', function() {
    $('#addloader').html(
        '<i class="fa fa-spinner fa-spin fa-1x fa-fw"></i><?php echo $this->lang->line('loading'); ?>');
});


$(document).ready(function() {
    var date_format =
        '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
    var class_id = $('#class_id').val();
    var section_id = '<?php echo set_value('section_id', 0) ?>';
    var hostel_id = $('#hostel_id').val();
    var hostel_room_id = '<?php echo set_value('hostel_room_id', 0) ?>';
    var vehroute_id = '<?php echo set_value('vehroute_id', 0) ?>';
    var route_pickup_point_id = '<?php echo set_value('route_pickup_point_id', 0) ?>';
    getHostel(hostel_id, hostel_room_id);
    getSectionByClass(class_id, section_id);
    getFeeGroupsByClass(class_id);
    get_pickup_point(vehroute_id, route_pickup_point_id);

    $(document).on('change', '#class_id', function(e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        getSectionByClass(class_id, 0);
        getFeeGroupsByClass(class_id);
    });

    $(".color").colorpicker();

    $("#btnreset").click(function() {
        $("#form1")[0].reset();
    });

    $(document).on('change', '#hostel_id', function(e) {
        var hostel_id = $(this).val();
        getHostel(hostel_id, 0);
    });

    function getFeeGroupsByClass(class_id) {
        if (class_id != "") {
            var base_url = '<?php echo base_url() ?>';
            $.ajax({
                type: "POST",
                url: base_url + "student/getFeeGroupsByClass_ajax",
                data: {'class_id': class_id},
                success: function (data) {
                    $('#fee_groups_container').html(data);
                    
                    var selected_fees = <?php echo json_encode($this->input->post('fee_groups_id') ? $this->input->post('fee_groups_id') : []); ?>;
                    if (selected_fees && selected_fees.length > 0) {
                        $.each(selected_fees, function(i, val) {
                            $('.fee_group_chk[value="' + val + '"]').prop('checked', true);
                        });
                    }

                    // Trigger change on the first fee_group_chk to update total fees
                    var total_fees = 0;
                    $('.fee_group_chk:checked').each(function() {
                        total_fees += parseFloat($(this).closest('div').find('span.fee_group_total').data('amount')) || 0;
                    });
                    total_fees_alloted = total_fees;
                    
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/currency/getAmountFormat",
                        data: {'total_fees_alloted': total_fees_alloted},
                        dataType: "json",
                        success: function(data) {
                            $('.total_fees_alloted').html(data.amount + '<input type="hidden" name="total_post_fees" id="total_post_fees" value="' + total_fees_alloted + '">');
                        }
                    });
                }
            });
        } else {
            $('#fee_groups_container').html("");
        }
    }

    function getSectionByClass(class_id, section_id) {

        if (class_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            var url = "<?php
$userdata = $this->customlib->getUserData();
if (($userdata["role_id"] == 2)) {
    echo "getClassTeacherSection";
} else {
    echo "getByClass";
}
?>";

            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {
                    'class_id': class_id
                },
                dataType: "json",
                beforeSend: function() {
                    $('#section_id').addClass('dropdownloading');
                },
                success: function(data) {
                    $.each(data, function(i, obj) {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" +
                            obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function() {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }

    $(document).on('change', '#vehroute_id', function() {

        var vehroute_id = $(this).val();
        get_pickup_point(vehroute_id, 0);
    });

    function get_pickup_point(vehroute_id, pickuppoint_id) {
        if (vehroute_id != "") {
            var class_id = $('#class_id').val();
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                url: baseurl + 'admin/pickuppoint/get_pickupdropdownlist',
                type: "POST",
                data: {
                    vehroute_id: vehroute_id,
                    class_id: class_id
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#pickup_point').html('');
                },
                success: function(res) {

                    $.each(res, function(index, value) {
                        var sel = "";
                        if (pickuppoint_id == value.route_pickup_point_id) {
                            sel = "selected";
                        }
                        
                        var fee_text = value.fees ? " (<?php echo $this->customlib->getSchoolCurrencyFormat(); ?>" + value.fees + ")" : "";
                        div_data += "<option  value=" + value.route_pickup_point_id + " " +
                            sel + ">" + value.name + fee_text + "</option>";
                    });

                    $('#pickup_point').html(div_data);
                },
                error: function(xhr) { // if error occured
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                },
                complete: function() {

                }
            });
        }

    }

    function getHostel(hostel_id, hostel_room_id) {
        if (hostel_room_id == "") {
            hostel_room_id = 0;
        }

        if (hostel_id != "") {
            $('#hostel_room_id').html("");

            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: baseurl + "admin/hostelroom/getRoom",
                data: {
                    'hostel_id': hostel_id
                },
                dataType: "json",
                beforeSend: function() {
                    $('#hostel_room_id').addClass('dropdownloading');
                },
                success: function(data) {
                    $.each(data, function(i, obj) {
                        var sel = "";
                        if (hostel_room_id == obj.id) {
                            sel = "selected";
                        }

                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj
                            .room_no + " (" + obj.room_type + ")" + "</option>";

                    });
                    $('#hostel_room_id').append(div_data);
                },
                complete: function() {
                    $('#hostel_room_id').removeClass('dropdownloading');
                }
            });
        }
    }
});

function auto_fill_guardian_address() {
    if ($("#autofill_current_address").is(':checked')) {
        $('#current_address').val($('#guardian_address').val());
    }
}

function auto_fill_address() {
    if ($("#autofill_address").is(':checked')) {
        $('#permanent_address').val($('#current_address').val());
    }
}

    function auto_fill_guardian() {
        var value = $('input:radio[name="guardian_is"]:checked').val();
        if (value == "father") {
            $('#guardian_name').val($('#father_name').val());
            $('#guardian_phone').val($('#father_phone').val());
            $('#guardian_occupation').val($('#father_occupation').val());
            $('#guardian_relation').val("<?php echo $this->lang->line('father'); ?>");
        } else if (value == "mother") {
            $('#guardian_name').val($('#mother_name').val());
            $('#guardian_phone').val($('#mother_phone').val());
            $('#guardian_occupation').val($('#mother_occupation').val());
            $('#guardian_relation').val("<?php echo $this->lang->line('mother'); ?>");
        }
    }

    $('input:radio[name="guardian_is"]').change(function () {
        if ($(this).is(':checked')) {
            var value = $(this).val();
            if (value == "other") {
                $('#guardian_name').val("");
                $('#guardian_phone').val("");
                $('#guardian_occupation').val("");
                $('#guardian_relation').val("");
            } else {
                auto_fill_guardian();
            }
        }
    });

    $('#father_name, #father_phone, #father_occupation, #mother_name, #mother_phone, #mother_occupation').on('keyup change', function() {
        auto_fill_guardian();
    });
</script>

<script type="text/javascript">
$(".mysiblings").click(function() {
    $('.sibling_msg').html("");
    $('.modal_title').html('<b>' + "<?php echo $this->lang->line('add_sibling'); ?>" + '</b>');
    $('#mySiblingModal').modal({
        backdrop: 'static',
        keyboard: false,
        show: true
    });
});
</script>

<script type="text/javascript">
$(document).on('change', '#sibiling_class_id', function(e) {
    $('#sibiling_section_id').html("");
    var class_id = $(this).val();
    var base_url = '<?php echo base_url() ?>';
    var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
    $.ajax({
        type: "GET",
        url: base_url + "sections/getByClass",
        data: {
            'class_id': class_id
        },
        dataType: "json",
        success: function(data) {
            $.each(data, function(i, obj) {
                div_data += "<option value=" + obj.section_id + ">" + obj.section +
                    "</option>";
            });
            $('#sibiling_section_id').append(div_data);
        }
    });
});

$(document).on('change', '#sibiling_section_id', function(e) {
    getStudentsByClassAndSection();
});

function getStudentsByClassAndSection() {

    $('#sibiling_student_id').html("");
    var class_id = $('#sibiling_class_id').val();
    var section_id = $('#sibiling_section_id').val();
    var student_id = '<?php echo set_value('student_id') ?>';
    var base_url = '<?php echo base_url() ?>';
    var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
    $.ajax({
        type: "GET",
        url: base_url + "student/getByClassAndSection",
        data: {
            'class_id': class_id,
            'section_id': section_id
        },
        dataType: "json",
        success: function(data) {
            $.each(data, function(i, obj) {
                var sel = "";
                if (section_id == obj.section_id) {
                    sel = "selected=selected";
                }

                if (obj.admission_no == null) {
                    div_data += "<option value=" + obj.id + ">" + obj.full_name + "</option>";
                } else {
                    div_data += "<option value=" + obj.id + ">" + obj.full_name + " (" + obj
                        .admission_no + ") " + "</option>";
                }

            });
            $('#sibiling_student_id').append(div_data);
        }
    });
}

$(document).on('click', '.add_sibling', function() {
    var student_id = $('#sibiling_student_id').val();
    var base_url = '<?php echo base_url() ?>';
    if (student_id.length > 0) {
        $.ajax({
            type: "GET",
            url: base_url + "student/getStudentRecordByID",
            data: {
                'student_id': student_id
            },
            dataType: "json",
            success: function(data) {
                var current_ids = $('#sibling_id').val() ? $('#sibling_id').val().split(',') : [];
                if (current_ids.includes(student_id.toString())) {
                    $('#mySiblingModal').modal('hide');
                    return;
                }
                
                var current_names = $('#sibling_name_next').val() ? $('#sibling_name_next').val().split(',') : [];
                
                // If it was exactly "0" originally, clear it out.
                if(current_ids.length === 1 && current_ids[0] === "0") {
                    current_ids = [];
                    current_names = [];
                }

                current_ids.push(student_id);
                var s_name = data.firstname + " " + data.lastname;
                current_names.push(s_name);

                $('#sibling_id').val(current_ids.join(','));
                $('#sibling_name_next').val(current_names.join(','));

                var badge_html = '<span class="label label-success sibling-badge" style="margin-right:5px; display:inline-block; margin-bottom:5px;" data-id="'+student_id+'" data-name="'+s_name+'">' + s_name + ' <i class="fa fa-times remove-sibling-badge" style="cursor:pointer; margin-left:3px;"></i></span>';
                $('#sibling_name_container').append(badge_html);

                // Only auto-fill parent info if this is the first sibling added
                if (current_ids.length === 1) {
                    var hasData = $('#father_name').val() !== '' || $('#mother_name').val() !== '' || $('#guardian_name').val() !== '';
                    var doFill = function() {
                        $('#father_name').val(data.father_name);
                        $('#father_phone').val(data.father_phone);
                        $('#father_occupation').val(data.father_occupation);
                        $('#mother_name').val(data.mother_name);
                        $('#mother_phone').val(data.mother_phone);
                        $('#mother_occupation').val(data.mother_occupation);
                        $('#guardian_name').val(data.guardian_name);
                        $('#guardian_relation').val(data.guardian_relation);
                        $('#guardian_address').val(data.guardian_address);
                        $('#guardian_phone').val(data.guardian_phone);
                        $('#state').val(data.state);
                        $('#city').val(data.city);
                        $('#pincode').val(data.pincode);
                        $('#current_address').val(data.current_address);
                        $('#permanent_address').val(data.permanent_address);
                        $('#guardian_occupation').val(data.guardian_occupation);
                        $("input[name=guardian_is][value='" + data.guardian_is + "']").prop("checked", true);
                    };

                    if (hasData) {
                        if ($('#siblingConfirmModal').length === 0) {
                            var modalHtml = '<div class="modal fade" id="siblingConfirmModal" tabindex="-1" role="dialog" aria-labelledby="siblingConfirmModalLabel" aria-hidden="true">' +
                                '<div class="modal-dialog modal-sm" role="document">' +
                                '<div class="modal-content">' +
                                '<div class="modal-header">' +
                                '<h4 class="modal-title" id="siblingConfirmModalLabel">Confirm Overwrite</h4>' +
                                '</div>' +
                                '<div class="modal-body">' +
                                'Parent/Guardian details are already filled. Do you want to overwrite them with the sibling\'s details?' +
                                '</div>' +
                                '<div class="modal-footer">' +
                                '<button type="button" class="btn btn-default" data-dismiss="modal">No</button>' +
                                '<button type="button" class="btn btn-primary" id="btnConfirmSiblingOverwrite">Yes</button>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>';
                            $('body').append(modalHtml);
                        }
                        
                        $('#btnConfirmSiblingOverwrite').off('click').on('click', function() {
                            doFill();
                            $('#siblingConfirmModal').modal('hide');
                        });
                        
                        $('#siblingConfirmModal').modal('show');
                    } else {
                        doFill();
                    }
                }
                
                $('#mySiblingModal').modal('hide');
            }
        });
    } else {
        $('.sibling_msg').html(
            "<div class='alert alert-danger text-center'><?php echo $this->lang->line('no_student_selected') ?></div>"
            );
    }
});

$(document).on('click', '.remove-sibling-badge', function() {
    var $badge = $(this).closest('.sibling-badge');
    var sid = $badge.data('id').toString();
    var sname = $badge.data('name').toString();
    
    var current_ids = $('#sibling_id').val() ? $('#sibling_id').val().split(',') : [];
    var current_names = $('#sibling_name_next').val() ? $('#sibling_name_next').val().split(',') : [];
    
    var index = current_ids.indexOf(sid);
    if (index !== -1) {
        current_ids.splice(index, 1);
        current_names.splice(index, 1);
    }
    
    $('#sibling_id').val(current_ids.join(','));
    $('#sibling_name_next').val(current_names.join(','));
    
    $badge.remove();
});
</script>

<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>

<script>
$('#transport_feemaster_id').multiselect({
    columns: 1,
    placeholder: '<?php echo $this->lang->line('select_month') ?>',
    search: true
});

$('#fee_session_group_id').multiselect({
    columns: 1,
    placeholder: '<?php echo $this->lang->line('select_fees') ?>',
    search: true
});
</script>
<script type="text/javascript">
var total_fees_alloted = parseFloat($("input[name='total_post_fees']").val());
$(document).ready(function() {
    $(document).on('change', '.fee_group_chk', function() {

        if ($(this).prop("checked")) {
            total_fees_alloted += parseFloat($(this).closest('div').find('span.fee_group_total').data(
                'amount'));
        } else {
            total_fees_alloted -= parseFloat($(this).closest('div').find('span.fee_group_total').data(
                'amount'));
        }
        //==============
        $.ajax({
            type: "POST",
            url: base_url + "admin/currency/getAmountFormat",
            data: {
                'total_fees_alloted': total_fees_alloted
            },
            dataType: "json",
            beforeSend: function() {
                $('#fade').css("display", "block");
                $('#modal').css("display", "block");
            },
            success: function(data) {
                console.log(data);
                $('.total_fees_alloted').html(data.amount + '<input type="hidden" name="total_post_fees" id="total_post_fees" value="' + total_fees_alloted + '">');
                $("#fade").fadeOut(1000);
                $("#modal").fadeOut(1000);
            },
            error: function(xhr) { // if error occured
                $("#fade").fadeOut(1000);
                $("#modal").fadeOut(1000);
            },
            complete: function() {
                $("#fade").fadeOut(1000);
                $("#modal").fadeOut(1000);
            }
        });
        //==============

    });
});
</script>


<script type="text/javascript">
//fee discount  
$(document).ready(function() {
    $(document).on('change', '.discount_group_chk', function() {
        $(".discount_div").find('#fade').css("display", "block");
        $(".discount_div").find('#modal').css("display", "block");
        $(".discount_div").find("#fade").fadeOut(1000);
        $(".discount_div").find("#modal").fadeOut(1000);
    });
});

//fee discount  



$(document).on('change', '.class_multi', function(e) {
    let _this = $(this);
    let class_id = $(this).val();
    getMultiSectionByClass(class_id, 0, _this);
});


function getMultiSectionByClass(class_id, section_id, current_obj) {

    if (class_id != "") {


        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        let section_multi_dropdown = current_obj.closest('div').parent('div').parent('div').find(
            'div.section_div .section_multi');

        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            beforeSend: function() {
                section_multi_dropdown.addClass('dropdownloading');
            },
            success: function(data) {
                $.each(data, function(i, obj) {
                    var sel = "";
                    if (section_id == obj.section_id) {
                        sel = "selected";
                    }
                    div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section +
                        "</option>";
                });
                section_multi_dropdown.empty().append(div_data);
            },
            complete: function() {
                section_multi_dropdown.removeClass('dropdownloading');
            }
        });
    }
}

var total_multi_class = "<?php echo count($this->input->post('multi_class_row') ?: [1]); ?>";



$(document).on('click', '.add_class', function() {
    total_multi_class++; // increment count
    var classOptions = $('#class_drp').html();
    var teacherOptions = $('#teacher_drp').html();
    var newRow = `
    <div class="row">
    <input type="hidden" name="multi_class_row[]" value="${total_multi_class}"/>
        <div class="col-md-3 col-lg-3 col-sm-5">
            <div class="form-group">
                <label><?php echo $this->lang->line('class'); ?> </label>
                <select class="form-control class_multi" id="multiclass_class_${total_multi_class}" name="multiclass[${total_multi_class}][class]" autocomplete="off">
                    ${classOptions}
                </select>
                <span class="text-danger"></span>
            </div>
        </div>
        <div class="col-md-3 col-lg-3 col-sm-5 section_div">
            <div class="form-group">
                <label><?php echo $this->lang->line('section'); ?> </label>
                <select id="multiclass_section_${total_multi_class}" name="multiclass[${total_multi_class}][section]" class="form-control section_multi">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                </select>
                <span class="text-danger"></span>
            </div>
        </div>
      
        <div class="col-md-1 col-lg-1 col-sm-2">
        <label class="displayblock opacity d-sm-none">&nbsp;</label>
            <button class="btn btn-danger btn-sm remove rmv_row delete-w-40" type="button"><i class="fa fa-trash"></i></button>
        </div>
    </div>`;

    $('.row_list').append(newRow);
    $(`#multiclass_teacher_${total_multi_class}`).multiselect({
        columns: 1,
        placeholder: '<?php echo $this->lang->line('select') ?>',
        search: true
    });

});
</script>

<script type="text/template" id="class_drp">
    <option value=""><?php echo $this->lang->line('select'); ?></option>
    <?php
    foreach ($classlist as $class) {
    ?>
         <option value="<?php echo $class['id']; ?>">
             <?php echo $class['class']; ?>
         </option>
         <?php
        }
            ?>
</script>

<script type="text/javascript">
function toggleTransportMonth() {
    var feeType = $('#transport_fee_type').val();
    if (feeType === 'Monthly') {
        $('#transport_fees_month_div').show();
    } else {
        $('#transport_fees_month_div').hide();
    }
}

// Initial toggle on load
$(document).ready(function() {
    toggleTransportMonth();
});
</script>


<script type="text/template" id="teacher_drp">
    <?php
    foreach (($teacher_staffs ?? []) as $teacher_staff) {
    ?>
        <option value="<?php echo $teacher_staff['id'] ?>"
              <?php
                if (set_value('class_id') == $teacher_staff['id']) {
                    echo "selected=selected";
                }
                ?>><?php echo $teacher_staff['name'] . " " . $teacher_staff['surname']; ?></option>
    <?php
    }
    ?> 
</script>

<script type="text/javascript">
$(document).ready(function() {
    // Populate sections via AJAX on page load if already submitted
    <?php 
    if (!empty($total_rows) && (is_array($total_rows) || is_object($total_rows))) {
        foreach ($total_rows as $index => $row){
           if (!empty($row['class'])){
             $classId = json_encode($row['class']);
            $sectionId = json_encode($row['section']);
            $selector = json_encode("#multiclass_class_$index");
            ?>
    getMultiSectionByClass(<?php echo $classId;?>, <?php echo $sectionId;?>, $(<?php echo $selector;?>));
    <?php 
           }
        }
    }
    ?>
});

$(document).on('click', '.remove', function() {
    if (confirm('<?php echo $this->lang->line('are_you_sure_want_to_delete'); ?>')) {
        $(this).closest('.row').remove();
    }
});
function show_transport_fee() {
    var pickup_point_id = $('#pickup_point').val();
    var class_id = $('#class_id').val();
    var transport_fee_type = $('#transport_fee_type').val();
    
    if (pickup_point_id) {
        $.ajax({
            url: baseurl + "student/get_transport_fee",
            type: "POST",
            data: {pickup_point_id: pickup_point_id, class_id: class_id, transport_fee_type: transport_fee_type},
            dataType: 'json',
            success: function(res) {
                if (res.status == 'success' && res.amount) {
                    $('#pickup_point_fee_display').html('Fee Amount: ' + res.amount);
                } else {
                    $('#pickup_point_fee_display').html('');
                }
            }
        });
    } else {
        $('#pickup_point_fee_display').html('');
    }
}

$(document).ready(function() {
    var searchSibTimer;
    $('#search_sibling_input').on('keyup', function() {
        var search_text = $(this).val();
        clearTimeout(searchSibTimer);
        if(search_text.length >= 2) {
            searchSibTimer = setTimeout(function() {
                $.ajax({
                    url: baseurl + 'admin/hostelregistration/search_student',
                    type: 'POST',
                    data: { search_text: search_text },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 0) {
                            return;
                        }
                        var html = '';
                        if(response.data.length > 0) {
                            $.each(response.data, function(index, student) {
                                var img = student.image ? baseurl + student.image : baseurl + 'uploads/student_images/no_image.png';
                                
                                html += '<div class="search-item" style="padding: 10px; border-bottom: 1px solid #f0f0f0; cursor: pointer; display: flex; align-items: center;" onclick=\'selectSibling(' + JSON.stringify(student) + ')\'>';
                                html += '<img src="' + img + '" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; object-fit: cover;" />';
                                html += '<div class="search-item-info" style="flex: 1;">';
                                html += '<div class="search-item-name" style="font-weight: bold; color: #333;">' + student.firstname + ' ' + (student.lastname ? student.lastname : '') + ' (' + student.admission_no + ')</div>';
                                html += '<div class="search-item-desc" style="font-size: 12px; color: #777;">Class: ' + student.class_name + ' (' + student.section_name + ')</div>';
                                html += '</div></div>';
                            });
                        } else {
                            html = '<div style="padding: 10px;">No active students found.</div>';
                        }
                        $('#search_sibling_results').html(html).show();
                    }
                });
            }, 300);
        } else {
            $('#search_sibling_results').hide();
        }
    });

    $(document).click(function(e) {
        if(!$(e.target).closest('#search_sibling_input').length && !$(e.target).closest('#search_sibling_results').length) {
            if($('#search_sibling_results').is(":visible")) {
                $('#search_sibling_results').hide();
            }
        }
    });
});

function selectSibling(student) {
    $('#search_sibling_input').val(student.firstname + ' ' + (student.lastname ? student.lastname : '') + ' (' + student.admission_no + ')');
    
    // Set values for sibling adding logic
    $('#sibiling_student_id').html('<option value="'+student.id+'" selected>'+student.firstname + ' ' + (student.lastname ? student.lastname : '')+'</option>');
    
    $('#sib_dtl_name').text(student.firstname + ' ' + (student.lastname ? student.lastname : ''));
    $('#sib_dtl_adm_no').text(student.admission_no);
    $('#sib_dtl_class').text(student.class_name + ' (' + student.section_name + ')');
    $('#sib_dtl_guardian').text(student.guardian_name);
    $('#sib_dtl_mobile').text(student.mobileno);

    $('#sibling_details_card').show();
    $('#search_sibling_results').hide();
}
</script>