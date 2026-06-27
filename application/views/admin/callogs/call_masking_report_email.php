<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
	<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
		<meta name="format-detection" content="telephone=no" /> <!-- disable auto telephone linking in iOS -->
		<title>Invesq Call masking Report</title>
		<style type="text/css">
			/* RESET STYLES */
			html { background-color:#FFF; margin:0; padding:0; }
			body, #bodyTable, #bodyCell, #bodyCell{height:100% !important; margin:0; padding:0; width:100% !important;font-family:Helvetica, Arial, "Lucida Grande", sans-serif;}
			table{border-collapse:collapse;}
			table[id=bodyTable] {width:100%!important;margin:auto;max-width:500px!important;color:#7A7A7A;font-weight:normal;}
			img, a img{border:0; outline:none; text-decoration:none;height:auto; line-height:100%;}
			a {text-decoration:none !important;border-bottom: 1px solid;}
			h1, h2, h3, h4, h5, h6{color:#5F5F5F; font-weight:normal; font-family:Helvetica; font-size:16px; line-height:125%; text-align:Left; letter-spacing:normal;margin-top:0;margin-right:0;margin-bottom:10px;margin-left:0;padding-top:0;padding-bottom:0;padding-left:0;padding-right:0;}

			/* 2 Equal-Width Columns V2 Layout Pattern CSS */
	@media only screen and (max-width: 599px) {
        td[class="pattern"] table { width: 100%; }
        td[class="pattern"] .hero_image img {
            width: 100%;
            height: auto !important;
        }
	}
    @media only screen and (max-width: 450px) {
        td[class="pattern"] .spacer { display: none; }
        td[class="pattern"] .col{
            width: 100%;
            display: block;
        }
        td[class="pattern"] .hero_image img { width: 100%; }
    }
		</style>
		
	</head>
	<body bgcolor="#FFF" leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0">
		
		<center style="background-color:#FFF;">

        <table cellpadding="0" cellspacing="0" align="center">
            <tr>
                <td class="pattern" width="600" align="center">
                    <table cellpadding="0" cellspacing="0" style="color:#FFFFFF;" bgcolor="#F8F8F8">
                        <tr>
                        	<td colspan="2" width="600" valign="top" class="col" align="center">
                          		<table cellpadding="0" cellspacing="0" width="100%">
                              	    <tr>
                                	    <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                  	    	<?php echo $subject; ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td width="600" valign="top" class="col" align="center">
                          		<table border="1" cellpadding="0" cellspacing="0" width="100%">
                              	    <thead>
                              	        <tr>
                              	            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Team
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Total calls
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Confirmation Of Interest
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Meetings
                          	                </td>
                              	        </tr>
                              	    </thead>
                              	    <tbody>
                                        <?php 
                                            $tt_c = 0; $tt_coi = 0; $tt_m = 0;
                                            foreach ($team_result as $team) {?>
                                        <tr>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $team['team_name'];  ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $team['team_calls']; $tt_c +=$team['team_calls'];  ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $team['co_count']; $tt_coi +=$team['co_count']; ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $team['me_count']; $tt_m +=$team['me_count']; ?>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        <tr>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b>Total</b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $tt_c; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $tt_coi; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $tt_m; ?></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </table>
                    <br>
                    <table cellpadding="0" cellspacing="0" style="color:#FFFFFF;" bgcolor="#F8F8F8">
                        <tr>
                        	<td colspan="2" width="600" valign="top" class="col" align="center">
                          		<table cellpadding="0" cellspacing="0" width="100%">
                              	    <tr>
                                	    <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                  	    	<?php echo $subject;?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td width="600" valign="top" class="col" align="center">
                          		<table border="1" cellpadding="0" cellspacing="0" width="100%">
                              	    <thead>
                              	        <tr>
                              	            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Name
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Total calls
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Confirmation Of Interest
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Meeting
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Reminder
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Answered
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                No Answered
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Busy
                          	                </td>
                          	                <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                              	                Failed
                          	                </td>
                              	        </tr>
                              	    </thead>
                              	    <tbody>
                                        <?php $tc = 0; $coi = 0; $me = 0; $re = 0; $an = 0; $na = 0; $bu = 0; $fa = 0; 
                                        foreach ($call_report_data as $call_report) { if(array_key_exists($call_report['ext_num'],$staff_name)) {?>
                                        <tr>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php 
                                                    if(array_key_exists($call_report['ext_num'],$staff_name))
                                                    {
                                                        echo $staff_name[$call_report['ext_num']].' ('.$call_report['ext_num'].')';
                                                    }
                                                    else
                                                    {
                                                        echo $call_report['ext_num'];
                                                    }
                                                ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $call_report['answered_calls']+$call_report['no_answer_calls']+$call_report['busy_calls']+$call_report['failed_calls']; $tc += $call_report['answered_calls']+$call_report['no_answer_calls']+$call_report['busy_calls']+$call_report['failed_calls'];   ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php
                                                    if(array_key_exists($call_report['ext_num'],$staff_id))
                                                    {
                                                        $this->db->reset_query(); $this->db->cache_off();
                                                        $this->db->where(array('status'=>3,'source'=>'3','assigned'=>$staff_id[$call_report['ext_num']]));
                                                        $this->db->where('lastcontact >=',$start_date);
                                                        $this->db->where('lastcontact <=',$end_date);
                                                        $t_count = $this->db->get(db_prefix().'leads')->num_rows();
                                                        echo $t_count;
                                                        $coi += $t_count;
                                                    }
                                                    else
                                                    {
                                                        echo 0;
                                                    }
                                                ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php
                                                    if(array_key_exists($call_report['ext_num'],$staff_id))
                                                    {
                                                        $this->db->reset_query(); $this->db->cache_off();
                                                        $this->db->where(array('status'=>4,'source'=>'3','assigned'=>$staff_id[$call_report['ext_num']]));
                                                        $this->db->where('lastcontact >=',$start_date);
                                                        $this->db->where('lastcontact <=',$end_date);
                                                        $t_count = $this->db->get(db_prefix().'leads')->num_rows();
                                                        echo $t_count;
                                                        $me += $t_count;
                                                    }
                                                    else
                                                    {
                                                        echo 0;
                                                    }
                                                ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php
                                                    if(array_key_exists($call_report['ext_num'],$staff_id))
                                                    {
                                                        $this->db->reset_query(); $this->db->cache_off();
                                                        $this->db->where(array('status'=>13,'source'=>'3','assigned'=>$staff_id[$call_report['ext_num']]));
                                                        $this->db->where('lastcontact >=',$start_date);
                                                        $this->db->where('lastcontact <=',$end_date);
                                                        $t_count = $this->db->get(db_prefix().'leads')->num_rows();
                                                        echo $t_count;
                                                        $re += $t_count;
                                                    }
                                                    else
                                                    {
                                                        echo 0;
                                                    }
                                                ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $call_report['answered_calls']; $an += $call_report['answered_calls'];  ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $call_report['no_answer_calls']; $na += $call_report['no_answer_calls']; ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $call_report['busy_calls']; $bu += $call_report['busy_calls'];  ?>
                                            </td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;">
                                                <?php echo $call_report['failed_calls']; $fa += $call_report['failed_calls']; ?>
                                            </td>
                                        </tr>
                                        <?php } } ?>
                                        <tr>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b>Total</b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $tc; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $coi; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $me; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $re; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $an; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $na; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $bu; ?></b></td>
                                            <td class="headline" align="center" style="font-family: arial,sans-serif; font-size:16px; color: #333; padding:5px;"><b><?php echo $fa; ?></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </table>
                   
                   <table bgcolor="#E1E1E1" border="0" cellpadding="0" cellspacing="0" width="600" id="emailFooter">
        
        							<!-- FOOTER ROW // -->
        							
        							<tr>
        								<td align="center" valign="top">
        									<!-- CENTERING TABLE // -->
        									<table border="0" cellpadding="0" cellspacing="0" width="100%">
        										<tr>
        											<td align="center" valign="top">
        												<!-- FLEXIBLE CONTAINER // -->
        												<table border="0" cellpadding="0" cellspacing="0" width="500" class="flexibleContainer">
        													<tr>
        														<td align="center" valign="top" width="500" class="flexibleContainerCell">
        															<table border="0" cellpadding="10" cellspacing="0" width="100%">
        																<tr>
        																	<td valign="top" bgcolor="#E1E1E1">
        
        																		<div style="font-family:Helvetica,Arial,sans-serif;font-size:13px;color:#0164ad;text-align:center;line-height:120%;">
                                              <div><strong>Note: Please do not reply in this email, as this is system generated email</strong></div>
        																		</div>
        
        																	</td>
        																</tr>
        															</table>
        														</td>
        													</tr>
        												</table>
        												<!-- // FLEXIBLE CONTAINER -->
        											</td>
        										</tr>
        									</table>
        									<!-- // CENTERING TABLE -->
        								</td>
        							</tr>
        
        						</table>
                    
                </td>
            </tr>
        </table>
      
    
			
		</center>
	</body>
</html>