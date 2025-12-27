<?php include('includes/top.php'); ?>
<body class="innerPage errorpage">
<?php include('includes/header.php'); 

?>
<div id="dummyheader"></div>
  <section class="erropage-section">
    <div class="container">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
			
			<div class="black-title text-pink m-b-20 ">
			<?php //print_r($getTransactionDetails); exit;?>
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
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="<?php echo $logocolor; ?>">
                        <tbody>
                          <tr>
                            <td valign="top" >
                              <table cellspacing="0" cellpadding="5" border="0">
                                <tbody>
                                  <tr>
                                    <td valign="top"><table cellspacing="0" cellpadding="0" border="0" width="100%">
                                      <tbody>
                                      <tr>
                                        <td valign="top"><table cellspacing="0" cellpadding="0" border="0" >
                                          <tbody>
                                            <tr>
                                              <td valign="top"><table cellspacing="0" cellpadding="0" border="0" align="center">
                                                <tbody>
                                                  <tr>
                                                    <td><p><span><span>tThank you for choosing Neuberg Diagnostics as your preferred healthcare partner. <br/>
                                                      Your booking details are as below:</span></span></p></td>
                                                  </tr>
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  <tr>
                                                    <td><table cellspacing="0" cellpadding="0" border="0">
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