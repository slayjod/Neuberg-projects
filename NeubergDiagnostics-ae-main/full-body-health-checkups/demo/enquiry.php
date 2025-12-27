<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Minerva-Neuberg | Enquiries</title>
<meta name="robots" content="noindex" />
   <link
      rel="shortcut icon"
      type="image/x-icon"
      href="static/images/favicon.png"
    /> 

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="static/css/main.css" />


<style>
body {font-family: "Red Hat Display", sans-serif;font-weight:300; font-size:15px; }
.page-content-wrapper {width:1300px; margin:0 auto;}
th {border-top: 1px solid #4d4d4d; background:#4d4d4d; color:#fff; font-weight:300; text-align:left}
h1 {color:#02254D; font-size: 25px; text-align: center;}
button.dt-butto { background:#02254D !important; font-size:13px !important; font-weight:500 !important; color:#fff !important }
.logo {  text-align:center; margin:20px auto 15px}


 
/* Login Modal */
#loginModal {
    display: none; 
    position: fixed; 
    z-index: 9999; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.7); 
}

#loginModalContent {
    background-color: #fefefe;
    margin: 15% auto;
    padding: 30px;
    border: 1px solid #888;
    width: 300px;
    text-align: center;
    border-radius: 10px;
}

#loginModal input[type="text"], #loginModal input[type="password"] {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
}

#loginModal button {
    padding: 10px 20px;
    background-color: #02254D;
    border: none;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
}
 




</style>

</head>

<body>


    
    
<div id="loginModal">
  <div id="loginModalContent">
    <h2>Login</h2>
    <input type="text" id="username" placeholder="Username" /><br/>
    <input type="password" id="password" placeholder="Password" /><br/>
    <button onclick="checkLogin()">Login</button>
    <p id="errorMsg" style="color:red; margin-top:10px;"></p>
  </div>
</div>
    
    

<div class="page-container">
  <div class="page-content-wrapper">
    <div class="page-content"> 
      <div class="page-head"> 
        <div class="logo">
          <img src="static/images/logo.png" border="0" />
        </div>
        <!-- <div class="page-title">
          <h1>The Rivera Enquiry</h1>
        </div> -->
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="box box-info">
            <form id="frmReguserlist" name="frmReguserlist" role="form" action="#" method="post">
              <div class="box-body">
                <div class="col-md-3"></div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="portlet box grey-cascade">
            <div class="portlet-title">
              <div class="actions"></div>
            </div>
            <div class="portlet-body">
              <div class="table-toolbar">
                <input type="hidden" name="disptblname" id="disptblname" value="blogenquiry" />
              </div>
              <table id="tblresult" class="display" style="width:100%; border:1px solid #d5d5d5;">
  <thead>
    <tr>
      <th>Date</th>
      <th>Name</th> 
      <th>Mobile</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $servername = "neuberg.c5e4iio4gu3g.ap-south-1.rds.amazonaws.com";
  $username   = "admin";
  $password   = "Neuberg2025";
  $dbname     = "neubergdiagae_minarva_new";


  $conn = new mysqli($servername, $username, $password, $dbname);
  if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
  }

  $sql = "SELECT id, name, mobile, date FROM users ORDER BY id DESC";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo "<tr id='row_".$row['id']."'>
              <td>".($row['date'] != "0000-00-00" ? date("d-m-Y", strtotime($row['date'])) : "")."</td>
              <td>".$row['name']."</td>
              <td><a href='tel:".$row['mobile']."'>".$row['mobile']."</a></td>
          </tr>";
      }
  } else {
      echo "<tr><td colspan='3'>No records found</td></tr>";
  }

  $conn->close();
  ?>
  </tbody>
</table>



            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Scripts -->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>


<script>
$(document).ready(function() { 
    $('#tblresult').DataTable({
        pageLength: 50,
        order: [[0, 'desc']],
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5', 
                text: 'Download',
                title: 'Enquiries'
            },
        ]
    });
});
</script>

<script>

$(document).ready(function() {

    $(document).on('click', '.delete-btn', function() {
        var id = $(this).data('id');
        if (confirm('Are you sure you want to delete this entry?')) {
            $.ajax({
                url: 'delete_entry.php', 
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    if (response == 'success') {
                        $('#row_' + id).remove(); 
                    } else {
                        alert('Failed to delete.');
                    }
                }
            });
        }
    });

});


</script>








</body>
</html>
