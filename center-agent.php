<?php 
$page_id = 5;
$export_title = " Center Farmers Details";
$export_column = "0,1,2";
$datatable_url = "agent/agent_data.php";
include("controller_db/controller_db.php");
include 'check_token.php';

?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php'; ?>


        <!-- Page content-->
        <br>
        <div class="container">
                <div class="text-center"  id="pre_load" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header">
                  
                    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong>
                    
                  
                   </div>
       
  <div class="card-body  " id="select-center">
    <div class="text-center"  id="pre_load1" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
    
  </div>
  <div class="card-body " id="data_result">
    
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">Farmer ID</th>
                <th  scope="col">Farmer Code</th>
                <th scope="col">Farmer Name</th>
                <th scope="col">BANK Name</th>
                <th scope="col">IFSC Code</th>
                <th scope="col">Account Number</th>
                <th scope="col">Spl. Inc (CM)</th>
                <th scope="col">Spl. Inc (BM)</th>
                
                <th scope="col" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
    </table>
  </div>
</div>
        </div>
 
<br>


         <!-- Footer-->
       <?php 
       include 'agent/agent_modal.php';
       include 'footer.php';
       ?>

         <script src="js/jquery.min.js"></script>

        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        <!-- <script src="js/jquery-3.5.1.js"></script> -->
        <script src="js/jquery.dataTables.min.js"></script>

        <script src="js/dataTables.bootstrap5.min.js"></script>
<script src="js/dataTables.buttons.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>

<script type="text/javascript">
            window.onload = function() {

                 <?php include 'onpageload_script.php';?>
                  $('#pre_load').hide();
                   $('#pre_load1').hide();
                   $('#data_result').hide();
    $('#card-pre').show();
          get_center_farmer();

            }


function get_center_farmer(){

  var url = "https://saas.nanodairy.com/api/center_producers?client_cc_id="+<?php 
  if($_SESSION["mp_nano_id"]==0)
    {
        echo 1;
    }
    else
        {
            echo $_SESSION["mp_nano_id"];
        }
        ?>;
  

var xhr = new XMLHttpRequest();
xhr.open("GET", url);

xhr.setRequestHeader("Authorization", "Basic QzExNDg6dWpnY2RpaDZ5cGF6eHZ0cQ==");

xhr.onreadystatechange = function () {
   if (xhr.readyState === 4) {
      console.log(xhr.status);
      var data = (xhr.responseText);
      formdatatable(data);

   }};

xhr.send();

}


function formdatatable(data){
// alert(data);
var datas = JSON.parse(data);
// alert(data);
var datas1 = (datas.routes);
// alert(JSON.stringify(datas1));
var table = $('#datatable1').dataTable({
                "bAutoWidth" : false,
                "order": [[ 5, 'asc' ],[ 1, 'asc' ] ],
                "ordering":true,
      "paging":  true,
      "pageLength":50,
      "sDom":"Bfrtp",
       "processing": true,
                "aaData" : datas1,
                columnDefs: [{
      orderable: false,
      targets: "no-sort"
    }],
                "columns" : [ {
                    "data" : "producer_id"
             },{
                    "data" : "producer_number"
             },{
                    "data" : "producer_name"
                },{
                    "data" : "producer_bank_name"
                },{
                    "data" : "producer_bank_ifsc"
                },{
                    "data" : "producer_bank_account_number"
                },{
                    "data" : "client_center_name"
                },{
                    "data" : "producer_mobile"
                },{
                    "data" : "producer_pay_mode"
                } ],

            });
        $('#card-pre').show();
        $('#pre_load').hide();
        $('#data_result').show();
}


<?php include 'datatable_script.php';?>

            </script>
     
    </body>
</html>
