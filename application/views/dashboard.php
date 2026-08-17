<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    
 <?php  $role_id=$this->session->userdata('role'); 
  if($role_id==1 || $role_id==5){
 
 ?>
 <section class="content-header">
      <h1>
        <i class="fa fa-tachometer" aria-hidden="true"></i> SUBMITTED ABSTRACTS
        <small>Counts</small>
      </h1>
    </section>
 
    <section class="content">
        <div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3><?php echo $today['lastid']; ?></h3>
                  <p>ToDay</p>
                </div>
                <div class="icon">
                  <i class="ion ion-bag"></i>
                </div>
                <a href="<?php echo base_url(); ?>todayabstractreg" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
           
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo $thisyear['lastid']; ?></h3>
                  <p>This Year</p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <a href="<?php echo base_url(); ?>thisyearabstractreg" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
             <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo $lastyear['lastid']; ?><sup style="font-size: 20px"></sup></h3>
                  <p>Last Year </p>
                </div>
                <div class="icon">
                  <i class="ion ion-stats-bars"></i>
                </div>
                <a href="<?php echo base_url(); ?>lastyearabstractreg" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo $all['lastid']; ?></h3>
                  <p>ALL Registrations </p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <a href="<?php echo base_url(); ?>allabstractsRegistered" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
          </div>
		  <?php
  }
	    if($role_id==1){
	?>
		   <section class="content-header">
		    
      <h1>
        <i class="fa fa-tachometer" aria-hidden="true"></i> MEMBER SHIP (REGISTERED)
        <small>Counts</small>
		 
      </h1>
    </section>
    
		  <div class="row">
		    
		   <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo $allmembers['lastid']; ?></h3>
                  <p>All Memebers Registered</p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <a href="<?php echo base_url(); ?>allmembers" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
           
			 <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo $pglm['lastid']; ?></h3>
                  <p>Applied for member in waiting</p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <a href="<?php echo base_url(); ?>PGcompletemembers" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            
            
             <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3><?php echo $waitinglm['lastid']; ?></h3>
                  <p>Member in Waiting</p>
                </div>
                <div class="icon">
                  <i class="ion ion-bag"></i>
                </div>
                <a href="<?php echo base_url(); ?>PGnowmembers" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            
            
			</div>
	<?php
		}
		   if($role_id==1){
	?>
		   <section class="content-header">
		    
      <h1>
        <i class="fa fa-tachometer" aria-hidden="true"></i> FINAL MEMBER SHIP
        <small>Counts</small>
		 
      </h1>
    </section>
    
		  <div class="row">
		    
		   <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo $allmemberspaid['lastid']; ?></h3>
                  <p>All Memebers Registered</p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <a href="<?php echo base_url(); ?>allmembers" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
             <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo $lmpaid['lastid']; ?></h3>
                  <p>Applied for Life Member</p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <a href="<?php echo base_url(); ?>allmembers" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
			 <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo $lmwpaid['lastid']; ?></h3>
                  <p>Applied for Member in waiting</p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <a href="<?php echo base_url(); ?>PGcompletemembers" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            
            
             
            
            
			</div>
	<?php
		}
	    if($role_id==1 ||$role_id==4 ){
	?>
		 <section class="content-header">
		    
      <h1>
        <i class="fa fa-tachometer" aria-hidden="true"></i>Annual Conference 
        <small>Counts</small>
		 
      </h1>
    </section>
		  <div class="row">
		   <?php 
		   $total=0;
			$category = array(1=>'Member of TOS','National Faculty','NON Member of TOS','Post Graduates','TOS Member Above 70 Years','Trade Delegate');
			$bg_color=array(2=>'bg-aqua','bg-purple','bg-fuchsia','bg-purple','bg-fuchsia','bg-aqua');
			$icon=array(2=>'ion-bag','ion-pie-graph','ion-person-add','ion-stats-bars','ion-person-add','ion-pie-graph');
			$i=2;
				foreach($conf_category as $count){  $total=$total+$count->catg_count;
				$key_catg = array_search($count->catg,$category);
				?>
					
					
			
		   <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box <?php echo $bg_color[$i]; ?>">
                <div class="inner">
                  <h3><?php echo $count->catg_count; ?></h3>
                  <p><?php echo $count->catg;?></p>
                </div>
                <div class="icon">
                  <i class="ion <?php echo $icon[$i]; ?>"></i>
                </div>
                <a href="<?php echo base_url(); ?>conf_category/<?php echo $key_catg; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
				<?php $i++;} ?>
				 <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo $total; ?></h3>
                  <p>Total Registrations </p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <a href="<?php echo base_url(); ?>conf_category" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div>
           
			</div>
	  <?php } ?>
    </section>
    
</div>