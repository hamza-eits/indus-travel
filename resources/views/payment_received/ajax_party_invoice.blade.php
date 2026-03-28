<h5>Unpaid Invoices</h5>

 
<table id="invoiceTable" class="table table-stipped table-sm " >
        <thead>
            <tr class="bg-light ">
                <th>Invoice #</th>
                <th>Date</th>
                 <th>Invoice</th>
                 <th>Due Amount</th>
                <th >Amount Applied</th>
                <th>Remaining Balance</th>
            </tr>
        </thead>
        <tbody>
            <!-- Sample Invoices -->
@if(count($invoice_balance) > 0)

<?php   

$invoice=0;
$balance=0;

 ?>

                @foreach($invoice_balance as $key => $value)

<?php   

$invoice+=$value->INVOICE;
$balance+=$value->BALANCE;

 ?>
            <tr>
                <td><input type="hidden" name="InvoiceMasterID[]" value="{{$value->InvoiceMasterID}}">{{$value->InvoiceMasterID}}</td>
                  <td>{{dateformatman($value->Date)}} <br />
      Due Date:&nbsp;{{dateformatman($value->DueDate)}}</td>
                <td >{{$value->INVOICE}}</td>
                <td class="amount-due">{{$value->BALANCE}}</td>
                <td ><input type="text"  name="Amount[]" class="payment form-control" readonly>   </td>
                <td class="due-amount">{{$value->BALANCE}}</td>
            </tr>
          
             @endforeach
             <tr> 
              <td>{{$key+1}}</td>
             <td></td>
             <td>{{$invoice}}</td>
             <td>{{$balance}}</td>
             
             
              <td></td>
             <td></td></tr>
@else
<tr>
  <td colspan="5" align="center">

     <div class="text-danger">NO UNPAID INVOICE FOUND
       
     </div>

 
</tr>

@endif

        </tbody>
    </table>





 

<!-- fifo code which hit inoice  but not taking the invoice no in reference field -->

   <!--  <script>
$(document).ready(function() {
  function distributePayment() {
    // Get the total payment amount
    let totalPayment = parseFloat($('#totalPayment').val());
    if (isNaN(totalPayment) || totalPayment <= 0) {
      // Clear all payment and due amount fields if invalid input
      $('#invoiceTable tbody tr').each(function() {
        $(this).find('.payment').val('0.00');
        const amountDue = parseFloat($(this).find('.amount-due').text());
        $(this).find('.due-amount').text(amountDue.toFixed(2));
      });
      $('#remainingPayment span').text('0.00');
      return;
    }

    // Initialize remaining payment
    let remainingPayment = totalPayment;

    // Get all invoice rows
    const $rows = $('#invoiceTable tbody tr');

    // Iterate through each row and distribute the payment
    $rows.each(function() {
      const $row = $(this);
      const $amountDueElement = $row.find('.amount-due');
      const $paymentElement = $row.find('.payment');
      const $dueAmountElement = $row.find('.due-amount');
      const amountDue = parseFloat($amountDueElement.text());
      
      if (!isNaN(amountDue) && remainingPayment > 0) {
        if (remainingPayment >= amountDue) {
          // Pay the full amount due
          $paymentElement.val(amountDue.toFixed(2));
          $dueAmountElement.text('0.00');
          remainingPayment -= amountDue;
        } else {
          // Pay the remaining total payment
          $paymentElement.val(remainingPayment.toFixed(2));
          $dueAmountElement.text((amountDue - remainingPayment).toFixed(2));
          remainingPayment = 0;
        }
      } else {
        $paymentElement.val('0.00');
        $dueAmountElement.text(amountDue.toFixed(2));
      }
    });

    // Update remaining payment display
    $('#remainingPayment span').text(remainingPayment.toFixed(2));

    // Alert if there's remaining payment
    if (remainingPayment > 0) {
      alert(`Remaining payment: ${remainingPayment.toFixed(2)}`);
    }
  };

  // Bind the function to the keyup event
  $('#totalPayment').on('keyup', distributePayment);
});

    </script> -->


<!-- fifo amount rec code with taking the invoice no in reference box -->

 <!--    <script>
$(document).ready(function() {
  function distributePayment() {
    // Get the total payment amount
    let totalPayment = parseFloat($('#totalPayment').val());
    if (isNaN(totalPayment) || totalPayment <= 0) {
      // Clear all payment and due amount fields if invalid input
      $('#invoiceTable tbody tr').each(function() {
        $(this).find('.payment').val('0.00');
        const amountDue = parseFloat($(this).find('.amount-due').text());
        $(this).find('.due-amount').text(amountDue.toFixed(2));
      });
      $('#remainingPayment span').text('0.00');
      $('#invoiceReferences').val(''); // Clear the reference field
      return;
    }

    // Initialize remaining payment and invoice references
    let remainingPayment = totalPayment;
    let invoiceRefs = [];

    // Get all invoice rows
    const $rows = $('#invoiceTable tbody tr');

    // Iterate through each row and distribute the payment
    $rows.each(function() {
      const $row = $(this);
      const $amountDueElement = $row.find('.amount-due');
      const $paymentElement = $row.find('.payment');
      const $dueAmountElement = $row.find('.due-amount');
      const amountDue = parseFloat($amountDueElement.text());
      
      if (!isNaN(amountDue) && remainingPayment > 0) {
        if (remainingPayment >= amountDue) {
          // Pay the full amount due
          $paymentElement.val(amountDue.toFixed(2));
          $dueAmountElement.text('0.00');
          remainingPayment -= amountDue;
          invoiceRefs.push($row.find('td:first').text().trim()); // Collect invoice number
        } else {
          // Pay the remaining total payment
          $paymentElement.val(remainingPayment.toFixed(2));
          $dueAmountElement.text((amountDue - remainingPayment).toFixed(2));
          invoiceRefs.push($row.find('td:first').text().trim()); // Collect invoice number
          remainingPayment = 0;
        }
      } else {
        $paymentElement.val('0.00');
        $dueAmountElement.text(amountDue.toFixed(2));
      }
    });

    // Update remaining payment display
    $('#remainingPayment span').text(remainingPayment.toFixed(2));

    // Store the invoice references in the hidden input field
    $('#invoiceReferences').val(invoiceRefs.join(','));

    // Alert if there's remaining payment
    if (remainingPayment > 0) {
      alert(`Remaining payment: ${remainingPayment.toFixed(2)}`);
    }
  };

  // Bind the function to the keyup event
  $('#totalPayment').on('keyup', distributePayment);
});
</script>
 -->


 <!-- fifo complete reference  -->

 <script>
$(document).ready(function() {
  function distributePayment() {
    // Get the total payment amount
    let totalPayment = parseFloat($('#totalPayment').val());
    if (isNaN(totalPayment) || totalPayment <= 0) {
      // Clear all payment and due amount fields if invalid input
      $('#invoiceTable tbody tr').each(function() {
        $(this).find('.payment').val('0.00');
        const amountDue = parseFloat($(this).find('.amount-due').text());
        $(this).find('.due-amount').text(amountDue.toFixed(2));
      });
      $('#remainingPayment span').text('0.00');
      $('#invoiceReferences').val(''); // Clear the reference field
      return;
    }

    // Initialize remaining payment and invoice references
    let remainingPayment = totalPayment;
    let invoiceRefs = [];

    // Get all invoice rows
    const $rows = $('#invoiceTable tbody tr');

    // Iterate through each row and distribute the payment
    $rows.each(function() {
      const $row = $(this);
      const $amountDueElement = $row.find('.amount-due');
      const $paymentElement = $row.find('.payment');
      const $dueAmountElement = $row.find('.due-amount');
      const amountDue = parseFloat($amountDueElement.text());
      let paymentApplied = 0;
      
      if (!isNaN(amountDue) && remainingPayment > 0) {
        if (remainingPayment >= amountDue) {
          // Pay the full amount due
          paymentApplied = amountDue;
          $paymentElement.val(paymentApplied.toFixed(2));
          $dueAmountElement.text('0.00');
          remainingPayment -= amountDue;
        } else {
          // Pay the remaining total payment
          paymentApplied = remainingPayment;
          $paymentElement.val(paymentApplied.toFixed(2));
          $dueAmountElement.text((amountDue - remainingPayment).toFixed(2));
          remainingPayment = 0;
        }
        // Collect invoice number and payment applied in the format 'Invoice No X=payment'
        const invoiceNumber = $row.find('td:first').text().trim();
        invoiceRefs.push(`Invoice No ${invoiceNumber}=${paymentApplied.toFixed(2)}`);
      } else {
        $paymentElement.val('0.00');
        $dueAmountElement.text(amountDue.toFixed(2));
      }
    });

    // Update remaining payment display
    $('#remainingPayment span').text(remainingPayment.toFixed(2));

    // Store the invoice references and payments in the hidden input field
    $('#invoiceReferences').val(invoiceRefs.join(', '));

    // Alert if there's remaining payment
    if (remainingPayment > 0) {
      alert(`Remaining payment: ${remainingPayment.toFixed(2)}`);
    }
  };

  // Bind the function to the keyup event
  $('#totalPayment').on('keyup', distributePayment);
});
</script>
