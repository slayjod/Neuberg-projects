<?php include('includes/top.php'); ?>
<body class="innerPage errorpage">
<?php include('includes/header.php'); 
?>
<div id="dummyheader"></div>
  <section class="erropage-section">
    <div class="container">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
			
			<div class="black-title text-pink m-b-20 ">
			
            <table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content tblalign">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="<?php echo $logocolor; ?>">
                        <tbody>
                          <tr>
                            <td valign="top">
                              <table cellspacing="0" cellpadding="5" border="0">
                                <tbody>
                                  <tr>
                                    <td valign="top"><table cellspacing="0" cellpadding="0" border="0">
                                      <tbody>
                                      <tr>
                                        <td valign="top"><table cellspacing="0" cellpadding="0" border="0">
                                          <tbody>
                                            <tr>
                                              <td valign="top"><table cellspacing="0" cellpadding="0" border="0" align="center" class="">
                                                <tbody>
                                                  <!--<tr>
                                                    <td>
                                                      <span>
                                                        <img src="<?php echo BASE_URL; ?>static/assets/images/success.png" alt="">
                                                      </span>
                                                    </td>
                                                  </tr>-->
                                                  <?php 
												 if($payment_response['order_db_leveel']==1){?>
                                                  <tr>
                                                    <td class="paymentalertsuc"><!--<p class="cmnp"><span>Thank you for choosing Neuberg Diagnostics as your preferred healthcare partner. <br/>
                                                      Your booking details are as below:</span></p>-->
                                                      <span>
                                                        <img src="<?php echo BASE_URL; ?>static/assets/images/success.png" alt="">
                                                      </span>
                                                      <span>
                                                        <h2><?php echo $payment_response['msg'];?></h2>
                                                      </span>
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  <tr>
                                                    <td><table cellspacing="0" cellpadding="0" border="0" class="tdalign table table-bordered table-hover">
                                                      <tbody>
                                               
                                                        
                                                        <tr>
                                                          <td>Name</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['name']; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Phone</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['phone']; ?></td>
                                                        </tr>

                                                        <tr>
                                                          <td>Email</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['emailid']; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Location</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['city']; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Package</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['package']; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Booked on</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['createddate']; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Amount</td>
                                                          <td>:</td>
                                                          <td><?php echo $getTransactionDetails['amount']; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Transaction Id</td>
                                                          <td>:</td>
                                                          <td><?php echo $transaction_id; ?></td>
                                                        </tr>
                                                        <tr>
                                                          <td>Transaction Status </td>
                                                          <td>:</td>
                                                          <td><?php echo $order_status; ?></td>
                                                        </tr>
                                                      </tbody>
                                                    </table></td>
                                                  </tr>
                                                  <?php } else{ ?>
                                                  <tr>
                                                    <td class="paymentalertfail"><!--<p class="cmnp"><span>Thank you for choosing Neuberg Diagnostics as your preferred healthcare partner. <br/>
                                                      Your booking details are as below:</span></p>-->
                                                      <span>
                                                        <img src="<?php echo BASE_URL; ?>static/assets/images/failure.png" alt="">
                                                      </span>
                                                      <span>
                                                         <h2><?php echo $payment_response['msg'];?></h2>
                                                      </span>
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  <?php } ?>
                                                  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                </tbody>
                                              </table></td>
                                            </tr>
                                          </tbody>
                                        </table></td>
                                      </tr>
                                      </tbody>
                                    </table></td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
 
			</div>
			
			
			<div class="p-t-20">
            <a href="<?php echo BASE_URL; ?>" class="common-btn goto-home">Go to homepage</a>
          </div>
			
          	<!--<div class="black-title text-pink m-b-20">
            <br/><br/>
           Recent Posts
            <br/><br/>
            <iframe src="https://neubergdiagnostics.com/blog/posts.php" width="100%" height="300px" style="box-shadow: none;border: 0;"></iframe>
			</div>-->
			
    </div>
    </div>
  </section>

 <?php include('includes/footer.php'); ?>