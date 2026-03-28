
<div class="card">
    <div class="card-header">
        <h4>Ticket Found</h4>
    </div>
    <div class="card-body">
        @if($ticket)
    <div class="mt-3">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                     <th>Invoice Master ID</th>
                    <th>Item ID</th>
                    <th>Supplier ID</th>
                    <th>Pax Name</th>
                    <th>Ticket Number</th>
                    <th>PNR</th>
                    <th>Sector</th>
                    <th>Fare</th>
                    <th>Tax Amount</th>
                    <th>YQ</th>
                    <th>Other Tax</th>
                    <th>Service</th>
                    <th>Item Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                     <td>{{ $ticket->InvoiceMasterID }}</td>
                    <td>{{ $ticket->ItemID }}</td>
                    <td>{{ $ticket->SupplierID }}</td>
                    <td><a href="{{URL('/InvoiceView'.'/'.$ticket->InvoiceMasterID)}}" target="_blank">{{ $ticket->PaxName }}</a> </td>
                    <td>{{ $ticket->TicketNo }}</td>
                    <td>{{ $ticket->PNR }}</td>
                    <td>{{ $ticket->Sector }}</td>
                    <td>{{ number_format($ticket->Fare, 2) }}</td>
                    <td>{{ number_format($ticket->TaxAmount, 2) }}</td>
                    <td>{{ number_format($ticket->YQ, 2) }}</td>
                    <td>{{ number_format($ticket->OtherTax, 2) }}</td>
                    <td>{{ number_format($ticket->Service, 2) }}</td>
                    <td>{{ number_format($ticket->ItemTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-warning mt-3">
        <strong>No ticket found.</strong>
    </div>
@endif

    </div>
</div>
