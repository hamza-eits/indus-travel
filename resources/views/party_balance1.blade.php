@extends('template.tmp')

@section('title', $pagetitle)
 

@section('content')



<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">
  <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-print-block d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Party Balances</h4>
                                        <strong class="text-end"><div align="center">{{(request()->ReportType=='C') ? 'Creditor Customers' : 'Debitor Customers' }}</div></strong> 
        From {{request()->StartDate}} TO {{request()->EndDate}}

                                </div>
                            </div>
                        </div>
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
     






             ?>
  <div class="card">
      <div class="card-body">
      @if(count($party)>0)     
<table class="table table-striped table-sm">
    <tr>
        <td width="6%" bgcolor="#CCCCCC"><div align="center"><strong>S.NO</strong></div></td>
        <td width="10%" bgcolor="#CCCCCC"><div class="text-start"><strong>Party</strong></div></td>
        <td width="40%" bgcolor="#CCCCCC"><div align="left"><strong>NAME</strong></div></td>
        <td width="16%" bgcolor="#CCCCCC"><div align="right"><strong>DEBIT</strong></div></td>
        <td width="16%" bgcolor="#CCCCCC"><div align="right"><strong>CREDIT</strong></div></td>
        <td width="16%" bgcolor="#CCCCCC" class="d-none"><div align="right"><strong>BALANCE</strong></div></td>
    </tr>

    @php
        $DrTotal_assets = 0;
        $CrTotal_assets = 0;

        $DrTotal_parties = 0;
        $CrTotal_parties = 0;
    @endphp

    {{-- Loop through assets --}}
    @foreach ($assets as $key => $value1)
        @php
            $debit = $value1->Dr - $value1->Cr >= 0 ? $value1->Dr - $value1->Cr : 0;
            $credit = $value1->Dr - $value1->Cr < 0 ? abs($value1->Dr - $value1->Cr) : 0;

            $DrTotal_assets += $debit;
            $CrTotal_assets += $credit;
        @endphp

        <tr>
            <td><div align="center">{{$key+1}}.</div></td>
            <td><div align="left">{{$value1->ChartOfAccountID}}</div></td>
            <td>{{$value1->ChartOfAccountName}}</td>
            <td align="right">{{ $debit > 0 ? number_format($debit) : '' }}</td>
            <td align="right">{{ $credit > 0 ? number_format($credit) : '' }}</td>
        </tr>
    @endforeach

    {{-- Loop through parties --}}
    @foreach ($party as $key => $value)
        @php
            $debit = $value->Dr - $value->Cr >= 0 ? $value->Dr - $value->Cr : 0;
            $credit = $value->Dr - $value->Cr < 0 ? abs($value->Dr - $value->Cr) : 0;

            $DrTotal_parties += $debit;
            $CrTotal_parties += $credit;
        @endphp

        <tr>
            <td><div align="center">{{$key+1}}.</div></td>
            <td><div align="left">{{$value->PartyID}}</div></td>
            <td><a href="{{ URL('/PartySalesLedger3/'.$value->PartyID.'/'.request()->StartDate.'/'.request()->EndDate) }}" target="_blank">{{$value->PartyName}}</a></td>
            <td align="right">{{ $debit > 0 ? number_format($debit) : '' }}</td>
            <td align="right">{{ $credit > 0 ? number_format($credit) : '' }}</td>
        </tr>
    @endforeach

    {{-- Total Row --}}
    <tr>
        <td></td>
        <td></td>
        <td align="LEFT"><strong>TOTAL</strong></td>
        <td align="right"><strong>{{ number_format($DrTotal_assets + $DrTotal_parties) }}</strong></td>
        <td align="right"><strong>{{ number_format($CrTotal_assets + $CrTotal_parties) }}</strong></td>
    </tr>

        <tr style="font-weight: bolder; border-bottom: 2px solid black;">
      
      <td></td>
      <td></td>
      <td > <div align="LEFT"><strong>NET DR/CR</strong></div></td>
      
      
      
      <td><div align="right" >{{ (($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
>0 ) ? number_format(($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
 ,2) : ''}}</div></td>
      <td><div align="right" >{{ (($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
<0 ) ? number_format(($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
 ,2) : ''}}</div></td>
      
    </tr>



</table>
     
  @else
<p class="text-danger">no record found</p>
  @endif
      </div>
  </div>
  
  </div>
</div>

        </div>
      </div>
    </div>
    <!-- END: Content-->
 
  @endsection