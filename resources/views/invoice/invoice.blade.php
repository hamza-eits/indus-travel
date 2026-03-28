@extends('template.tmp')

@section('title', $pagetitle)
 

@section('content')

<style>
    #student_table tbody td:nth-child(4) {
        cursor: pointer; /* Change cursor to pointer */
    }
  </style>
 


<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">

<script>
       function delete_invoice(id) {        


        url = '{{URL::TO('/')}}/InvoiceDelete/'+ id;
        
    
       
            jQuery('#staticBackdrop').modal('show', {backdrop: 'static'});
            document.getElementById('delete_link').setAttribute('href' , url);
         
    }

    function openModal(id)
{
// alert(id);
   $('#staticBackdrop1').modal('show');
   $('#Email').val(id);

}


</script>

<style >
  
  .select2-container .select2-selection--single {
    background-color: #fff;
    border: 1px solid #ced4da;
    height: 38px
}
.select2-container .select2-selection--single:focus {
    outline: 0
}
.select2-container .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: .75rem;
    color: #495057
}
 
 

</style>




    <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Invoice</h4>
                                        <a href="{{URL('/InvoiceCreate')}}"  class="btn btn-primary w-md float-right "><i class="bx bx-plus"></i> Add New</a>

                                   

                                </div>
                            </div>
                        </div>



          <div class="row">
  <div class="col-12">
  
  @if (session('error'))

 <div class="alert alert-{{ Session::get('class') }} p-1" id="success-alert">
                    
                   {{ Session::get('error') }}  
                </div>

@endif

 @if (count($errors) > 0)
                                 
                            <div >
                <div class="alert alert-danger p-1   border-3">
                   <p class="font-weight-bold"> There were some problems with your input.</p>
                    <ul>
                        
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>

                        @endforeach
                    </ul>
                </div>
                </div>
 
            @endif
<?php 

$item = DB::table('item')->get();
 ?>

                    <div class="card">
                        <div class="card-body">

                            <div class="row">
                                {{-- <div class="col-md-2">
                                    <label for="item_name">Item Name:</label>
                                    <input type="text" id="item_name" name="item_name" class="form-control">
                                </div> --}}

                                <div class="col-md-2">
                                    <label for="party_name">Party Name</label>
                                    <input type="text" id="party_name" name="party_name" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label for="Phone">Phone</label>
                                    <input type="text" id="Phone" name="Phone" class="form-control">
                                </div>

                                <div class="col-md-2">
                                    <label for="date">From:</label>
                                    <input type="date" id="startdate" name="start" class="form-control">
                                </div>

                                <div class="col-md-2">
                                    <label for="date">To:</label>
                                    <input type="date" id="enddate" name="end" class="form-control">
                                </div>


                                   <div class="col-md-2">
                                    <label for="date">Item:</label>
                                     <select name="ItemID" id="ItemID" class="form-select select2">
                                         <option value="">select</option>
                                         @foreach($item as $value)
                                         <option value="{{$value->ItemID}}">{{$value->ItemName}}</option>
                                         @endforeach
                                     </select>
                                </div>

<?php 

$user = DB::table('user')->get();
 ?>
                                     <div class="col-md-2">
                                    <label for="date">Saleman:</label>
                                     <select name="UserID" id="UserID" class="form-select select2">
                                         <option value="">select</option>
                                         @foreach($user as $value)
                                         <option value="{{$value->UserID}}">{{$value->FullName}}</option>
                                         @endforeach
                                     </select>
                                </div>
                               
                               <div class="col-md-4 d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-danger w-md mt-4" id="filter-button">
                                        <i class="mdi mdi-filter"></i> Filter
                                    </button>
                                    <button type="button" class="btn btn-primary w-md mt-4" id="reset-dates-button">
                                        <i class="fas fa-sync-alt"></i> Reset
                                    </button>
                                </div>  
                            </div>
                        </div>
                    </div>
            
  <div class="card">
     
      <div class="card-body">
          <table id="student_table" class="table table-striped table-sm " style="width:100%">
        <thead>
            <tr>
                <th>Invoice#</th>
                <th class="col-md-1">Item</th>
                <th class="col-md-1">Supplier</th>
                <th class="col-md-2">Customer</th>
                <th class="col-md-1">Date</th>
                 <th class="col-md-2">PaxName</th>
                <th class="col-md-1">Ticket #</th>
                <th class="col-md-1">PNR</th>
                <th class="col-md-1"> Sector</th>
                
                <th>Pax Total</th>
                   <th>Action</th>
             </tr>
        </thead>
        <tbody>
            <!-- Dynamic rows -->
        </tbody>
    </table>
      </div>
  </div>
  
  </div>
</div>

        </div>
      </div>
    </div>

    <!-- END: Content-->

 <!-- Static Backdrop Modal -->
  <div class="modal fade" id="staticBackdrop1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
             <div class="modal-header ">
                  <h5 class="modal-title" id="staticBackdropLabel">Send PDF Invoice</h5>
                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                           
                              <div class="col-md-12">
 
  <!-- enctype="multipart/form-data" -->
  <form action="{{URL('/InvoiceEmail')}}" method="post"> 


 @csrf

  <div class="col-md-12">
<div class="mb-3">
<label for="basicpill-firstname-input">Email Address*</label>
<input type="text" class="form-control" name="Email" >
<input type="hidden" class="form-control" name="InvoiceMasterID" id="Email">

 

</div>
</div>




                                </div>
                               <div class="modal-footer">
 <button type="submit" class="btn btn-success float-right" id="btnFetch">Send Email</button>
 
                              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    </div>
                                      </div>
                                        </div>
                                       </div>
  </form>
                                            
                                        </div>




<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>






<script type="text/javascript">
$(document).ready(function() {
        var table = $('#student_table').DataTable({
        "processing": true,
        "serverSide": true,
               "ajax": {
            "url": "{{ url('ajax_invoice') }}",
            "data": function (d) {
                d.item_name = $('#item_name').val();
                d.party_name = $('#party_name').val();
                d.Phone = $('#Phone').val();
                d.startdate = $('#startdate').val();
                d.enddate = $('#enddate').val();
                d.ItemID = $('#ItemID').val();
                d.UserID = $('#UserID').val();
            }
        },

        "columns":[
            { "data": "InvoiceNo" },
              { "data": "ItemName" },
            { "data": "SupplierID" },
            { "data": "PartyName" },
            { 
                    "data": "Date",
                    "render": function (data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            var date = new Date(data);
                            var day = ("0" + date.getDate()).slice(-2);
                            var month = ("0" + (date.getMonth() + 1)).slice(-2);
                            var year = date.getFullYear();
                            return day + '/' + month + '/' + year;
                        }
                        return data;
                    }
                },
              { "data": "PaxName" },
              { "data": "TicketNo" },
            { "data": "PNR" },
            { "data": "Sector" },
            
             { "data": "ItemTotal", render: $.fn.dataTable.render.number(',', '.', 2, '') },              { "data": "action" },
            
        ],
          "order": [[0, 'desc']],
     });

     // Handle click event on the fourth column (PartyName)
    $('#student_table tbody').on('click', 'tr td:nth-child(4)', function () {
        var tr = $(this).closest('tr'); // Get the closest tr ancestor
        var data = table.row(tr).data(); // Get DataTables row data

        if (data) {
            // alert("Party Name: " + data.SupplierID + "\nParty ID: " + data.PartyID);

        // var SupplierID = data.SupplierID;
        var PartyID = data.PartyID;
        var PartyName = data.PartyName;
      

        // Call the function to open the modal
        openLedgerModal(PartyID,PartyName);


        }
        
    });
  

    // Handle filter button click
    $('#filter-button').on('click', function() {
         table.draw();
    });


    $('#reset-dates-button').click(function() {
        $('#startdate').val(''); // Clear start date input
        $('#enddate').val('');   // Clear end date input
        $('#item_name').val('');   // Clear end date input
        $('#party_name').val('');   // Clear end date input
        $('#Phone').val('');   // Clear end date input
        // Optionally, reset any filters in your DataTable

        $('#UserID').val(null).trigger('change');
        $('#ItemID').val(null).trigger('change');



        table.search('').columns().search('').draw();
    });


});


</script>


<script>

$(document).ready(function() {
                    $('#student_table  tr').clone(true).appendTo( '#student_table thead' );
                    $('#student_table thead tr:eq(1) th').each( function (i) {
                        var title = $(this).text();
                        $(this).html( '<input type="text" placeholder=" Search '+title+'"  class="form-control form-control-sm" />' );


// hide text field from any column you want too
if (title == 'Action') {
    $(this).hide();
  }
    
                        $( 'input', this ).on( 'keyup change', function () {
                        
                            if ( table.column(i).search() !== this.value ) {
                                table
                                    .column(i)
                                    .search( this.value )
                                    .draw();
                            }
                        });
                        
                    });
                    var table = $('#student_table').DataTable( {
                        orderCellsTop: false,
                        fixedHeader: true,
                        retrieve: true,
                        paging: false

                    });
                });

 



</script>


 <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>


<script>
  
  $(document).ready(function() {
    $("#btnFetch").click(function() {
      // add spinner to button
      // $(this).html('<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> loading...' );
      // $(this).html('<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
      $(this).html(' <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  Sending ...' );

      // disable button
      // $(this).prop("disabled", true);

    });
});



</script>


 

 <script>
   $( document ).ready(function() {
    
  $('body').addClass('sidebar-enable vertical-collpsed')
 // $('body').removeClass('sidebar-enable vertical-collpsed')
// setTimeout(function(){
        //   $("body").removeClass("sidebar-enable vertical-collpsed");
    //  },5000);
});
 </script>
 
 
 
    <script>
        $(document).ready(function() {
    $('#startdate').on('change', function() {
        var startDate = $(this).val();
        var endDate = $('#enddate').val();

            if (!endDate || new Date(endDate) < new Date(startDate)) {
                $('#enddate').val(startDate);
            }


        $('#enddate').attr('min', startDate);
    });
});



    </script>

      <!-- BEGIN: Vendor JS-->
    <script src="{{asset('assets/vendors/js/vendors.min.js')}}"></script>
    <!-- BEGIN Vendor JS-->


    

 
    <script>
        function openLedgerModal(partyid,partyname) {
           
             
             $('#modal-title').text('PARTY LEDGER :' + partyid+'  ' +partyname);
             $('#partyledgermodal').modal('show');
    
            // Fetch the invoice data using AJAX
            $.ajax({
                url: '{{ url("ajax_party_ledger") }}/' + partyid,
                method: 'GET',
                success: function(response) {
                    // Populate modal fields with the fetched data
                    $('#ajax_ledger').html(response);
                    
                    // Show the modal
                    $('#partyledgermodal').modal('show');
                }
            });
        }
    </script>


<!-- Modal for Payment Form -->
<div class="modal fade" id="partyledgermodal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <h5 ><div id="modal-title">Party Ledger</div></h5> <!-- Use the 'me-3' class for margin-end -->
                <div><span id="invoiceType" class="badge bg-danger pl-3"></span></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
             
            <div id="ajax_ledger"></div>
             <div class="modal-footer">
            <button type="button" class="btn btn-secondary w-md" data-bs-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>



  @endsection