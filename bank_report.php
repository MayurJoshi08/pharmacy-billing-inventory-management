<?php
session_start(); 

if ($_SESSION['dcname']==''){header("Location:login.php");}else{
$username=$_SESSION['dcname'];
$type=$_SESSION['dctype'];
include('header.php');
	include('sidemenu.php');
	include('config.php');
}

//error_reporting(E_ALL);
//ini_set('display_errors', 1);
?>
<script type="text/javascript">
  function ExportToExcel(){
    var htmltable= document.getElementById('tbl1');
    var html = htmltable.outerHTML;
    var a = document.createElement('a');
//getting data from our div that contains the HTML table
var data_type = 'data:application/vnd.ms-excel';
a.href = data_type + ', ' + encodeURIComponent(html) ;
//setting the file name

a.download = 'BANK REPORT.xls';
//triggering the function
a.click();
//just in case, prevent default behaviour
//e.preventDefault();
return (a);
}
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Bank Report</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
            <li class="breadcrumb-item">Bank Report</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">

    <div class="col-md-12">
      <div class="card">
        <div class="card-header" style="background-color:#007cbc;color:white;margin-bottom:10px">
          <h3 class="card-title"><b>Bank Report</b></h3>
          <div class="card-tools">
            <div class="input-group input-group-sm">
             <a href="bank_mst.php"><button  name="add" id="add"  class="btn btn-default" style="color:#007cbc;font-weight:bold">+ ADD NEW</button></a>
             <button type="button" name="dwnld" id="dwnld" onclick="ExportToExcel()" class="btn btn-default" style="margin-left:7px;color:#007cbc;font-weight:bold">DOWNLOAD</button>

           </div>
         </div>
       </div>
       <!-- /.card-header -->
       <div class="card-body table-responsive p-0" style="">
        <?php 
$code = '';
$ptype = '';
$opnbal = '';

if (isset($_POST['search']) && $_POST['search'] == "search") {
    $code   = isset($_POST['code']) ? $_POST['code'] : '';
    $ptype  = isset($_POST['type']) ? $_POST['type'] : '';
    $opnbal = isset($_POST['opnbal']) ? $_POST['opnbal'] : '';
}
?>
        <form action="" method="post">
          <div class="row form-group">
            <div class="col col-md-2">
              <label for="hf-password" class=" form-control-label" style="margin-left:25px;margin-right:0px">Code</label>

              <input type="text" class="form-control" name="code" style="margin-left:25px" value="<?php echo $code; ?>">
            </div>
            <div class="col col-md-4">
              <label for="hf-password" class=" form-control-label" style="margin-left:25px;margin-right:0px">type</label>

              <input type="text" class="form-control" name="type" style="margin-left:25px" value="<?php echo $ptype; ?>">
            </div>
            
            <div class="col col-md-4">
              <label for="hf-password" class=" form-control-label" style="margin-left:25px;margin-right:0px">Open Balance</label>

              <input type="text" class="form-control" name="opnbal" style="margin-left:25px" value="<?php echo $opnbal; ?>">
            </div>
       
     

     
      <div style="margin-top:30px">
       <button type="submit" name="search" id="search" class="btn btn-primary" style="color:white;background-color:#007cbc;font-weight:bold;margin-left:40px">Search</button></div>
     </div>  

   </form>

  <table class="table table-bordered text-nowrap table-striped" id="tbl1" border="1">
    <thead>
      <tr>
        <th style="width:10px">Sr No</th>
        <th>Code</th>
        <th>Date</th>
        <th>Type</th>
       
        <th>Open Balance</th>
       
        <th style="width:100px">Options</th>
      </tr>
    </thead>

    <?php  include('config.php');
             
    $sql="SELECT * from bank_mst where 1=1";
		if($code<>""){
      		$sql=$sql." and code='$code'";
     	}
   		if($ptype<>""){
      		$sql=$sql." and type ='$ptype'";
    	}
      	if($opnbal<>""){
      		$sql=$sql." and opnbal='$opnbal'";
    	}

    	$sql=$sql." order by code";
    // echo $sql;
    mysqli_query($con,$sql);
      $data = mysqli_query($con,$sql);
      ?>


      <tbody>


        <?php
        $srno='0';
        while ($row = mysqli_fetch_array($data))
        { 
              //$ewbno=$row['ewaybillno'];
          ?>
          <tr style="color:black">
            <td><?php echo $srno=$srno+1; ?></td>

            
            <td><?php echo $row['code']; ?></td>
               <td><?php $dt=$row['dt']; 
                          $date=date("d-m-Y",strtotime($dt));
                          echo $date;
                          ?></td>
            <td><?php echo $row['type']; ?></td>
            <td><?php echo $row['opnbal']; ?></td>
           

            


            <td style="color:black">
             <a href ="bank_mst.php?edit=<?php echo $row['code'];?>"><button class="btn btn-default btn-sm" type="button" data-toggle="tooltip" data-placement="top" title="Edit" style="margin-right:5px">
                                                            <i class="far fa-edit"></i>
                  </button></a><a href="bank_input.php?delete=<?php echo $row['code'];?>"><button class="btn btn-default btn-sm" type="button" data-toggle="tooltip" data-placement="top" title="Delete" onclick="return confirm('Are you sure you want to delete this entry ?')" <?php if($type!='admin'){echo "Disabled";}?>>
                                                            <i class="far fa-trash-alt"></i>
                  </button></a>
              
              

            </td>

          </tr>
        <?php  }?>    
     


        </tbody>
      </table>
      <a id="back-to-top" href="#" class="btn  back-to-top" style="background-color:#007cbc" role="button" aria-label="Scroll to top">
        <i class="fas fa-chevron-up"></i>
      </a>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
<footer class="main-footer">
  <div class="float-right d-none d-sm-block">
    <!--<b>Version</b> 3.1.0-rc-->
  </div>
  <strong>Copyright &copy; 2026 <a href="https://www.fiverr.com/s/Eg7VP8Y" style="color:#007cbc">Mayur Joshi</a>.</strong> All rights reserved.
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- Page specific script -->
<script>
  $(function () {
    bsCustomFileInput.init();
  });
</script>
<script>
       // $("#billto").select2().on('select2-focus',function(){ $(this).select2('open'); });
       var tabPressed = false;

       $(document).keydown(function (e) {
        // Listening tab button.
        if (e.which == 9) {
          tabPressed = true;
        }
      });

       $(document).on('focus', '.select2', function() {
        if (tabPressed) {
          tabPressed = false;
          $(this).siblings('select').select2('open');
        }
      });
    </script>

    <script src="../admintemplate/plugins/select2/js/select2.full.min.js"></script>
    <script>
      $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
  })
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })  

  </script>
  <script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
      //"buttons": ["excel"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>

<script>
$( document ).ready(function() {
$("#masters").addClass("menu-open");
$("#mastera").addClass("active");
$("#mastera").css("background-color","#006699");
$("#bankmst").addClass("active");

});
</script>

</body>
</html>
