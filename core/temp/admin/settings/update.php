
 
    
<div class="col-md-8">
    
	   <?php if( $success ): ?>
          <div class="alert alert-success "><?php echo $successText; ?></div>
        <?php endif; ?>
           <?php if( $error ): ?>
          <div class="alert alert-danger "><?php echo $errorText; ?></div>
        <?php endif; ?>
    
     
    
    
  <div class="panel panel-default">
    <div class="panel-body">

<div class="form-group">
<div class="alert alert-info"><center>Your current version is <b><?php echo $settings['version'] ?></b></center></div>
</div>
		
		<?php if( round($settings['version'],2) != round($last_version,2) ) { ?>
<form method="post" action="/admin/settings/update">

	<center><h3>There is a new version <b style="color:red"><?php echo $last_version  ?></b> </h3></center>
	<center><h4><?php echo $update_log  ?> </h4></center>

  <div class="form-group">
    <center><button class="btn btn-primary" name="update" value="1" type="submit">Update</button></center>
  </div>
</form>

		<?php } else { ?>
		<center><h3>You are already on the latest update </h3></center>
		<?php } ?>



</div>
