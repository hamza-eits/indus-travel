<!doctype html>
<html>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Payment Receipt</title>
 
</head>

<body>
    <div class="container mt-5">
  

        <div class="row"  >
            <div class="col-md-4">
                <div >
                    <img height="150px;" src="{{asset('/documents/'.$company[0]->Logo)}}" alt="{{$company[0]->Name}}" >

                </div>

            </div>
            <div class="col-md-8 text-right" >
                <span class="font"><strong>
                        <h3>{{$company[0]->Name}}</h3>
                    </strong>
                    TRN # {{$company[0]->TRN}},<br>
                    {{$company[0]->Address}}<br>
                    {{$company[0]->Contact}}<br>
                    {{$company[0]->Email}}

                </span>

            </div>
        </div>

                <div class="row"  >

            <div class="col-md-12">
                <hr>
            </div>
            <div class="mx-auto mt-4 text-center" style="width: 100%;">

                <h3 class="font text-uppercase bold font-weight-bold" style="font-size: 22px;">Payment Receipt</h3>
            </div>
</div>
 
                <div class="row">
                    <div class="col-lg-10 ">
                   
                        <table class="table table-borderless table-sm">

                            <tbody >
                                <tr>
                                    <td>Payment Date</td>
                                    <th>{{$payment_master[0]->PaymentDate   }}</th>
                                </tr>
                                <tr>
                                    <td>Reference Number</td>
                                    <th>{{$payment_master[0]->ReferenceNo   }}</th>
                                </tr>
                                <tr>
                                    <td>Payment Mode</td>
                                    <th>{{$payment_master[0]->PaymentMode   }}</th>
                                </tr>
                                
                            </tbody>
                        </table>
                        Bill To:
                        <br>
                        <strong style="font-weight: bold;" class="font">{{$payment_master[0]->PartyName}}</strong>
                        <br>
                        
                    </div>
                    <div class="col-lg-2 text-end " >
                          <div class="bg-info text-center pt-4" style="height: 65%; width: 100%; padding-bottom: 20%;">
                            <span class="font" style="color: white;">
                                Amount Paid <br>
                                PKR {{number_format($v_payment_detail->sum('Payment')) }}
                            </span>
                        </div>

                    </div>
                </div>
                <hr>

                 @if(count($v_payment_detail)>0)        
                <table class="table table-sm align-middle mb-0">
                <tbody><tr class="bg-light">
                <th scope="col" class="col-md-1">S.No</th>
                <th scope="col" class="col-md-1">Invoice No</th>
                <th scope="col" class="col-md-2">Date</th>
                <th scope="col" class="col-md-4">Due Date</th>
                <th scope="col" class="col-md-2">Amount</th>
                </tr>
                </tbody>
                <tbody>
                @foreach ($v_payment_detail as $key =>$value)
                 <tr>
                 <td class="col-md-1">{{$key+1}}</td>
                 <td class="col-md-1">{{$value->InvoiceNo}}</td>
                 <td class="col-md-1">{{dateformatman2($value->Date)}}</td>
                 <td class="col-md-1">{{dateformatman2($value->DueDate)}}</td>
                 <td class="col-md-1">{{number_format($value->Payment)}}</td>
                 </tr>
                 @endforeach   
                 <tr class="font-weight-bolder">
                     <td></td>
                     <td>Total</td>
                     <td>   </td>
                     <td>   </td>
                     <td>{{number_format($payment_master[0]->PaymentAmount)    }} PKR </td>
                 </tr>
                 </tbody>

                 </table>
                 @else
                   <p class=" text-danger">No data found</p>
                 @endif   

 
 <hr>

 <div style="height: 250px;">.</div>

        </div>
    </div>
 
</body>

</html>