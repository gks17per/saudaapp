@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4">Local TMT Dispatch Bills</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/Local TMT Dispatch Bill/ {{ ucwords($dispatch->consignee->name) }} ({{ $dispatch->date }} )</li>
    </ol>
    @if (session('message'))
        <div class="alert alert-success m-3" role="alert">
            {{session('message')}}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger m-3" role="alert">
            {{session('error')}}
        </div>
    @endif
    @if ($dispatch)
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('ldispatch.viewtextdo', ['dispatch' => $dispatch->id]) }}">
                    <div class="row">
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm" id="billing" name="billing" value="{{ request('billing') }}" placeholder="Billing" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm" id="pincode" name="pincode" value="{{ request('pincode') }}" placeholder="Pin-Code">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm" id="vehicle" name="vehicle" value="{{ request('vehicle') }}" placeholder="Vehicle No">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Dispatch Order Text View
                    <a role="button" class="btn btn-secondary btn-sm float-end" href="{{ URL::previous() }}">Back</a>
                </div>
                <div class="card-body">
                    <div id="dispatch-order">
                        <div style="margin-bottom: 0;">DATE : *<strong>{{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }}</strong>*</div>
                        <div style="margin-bottom: 0;">PRODUCT : *<strong>{{ ucwords($dispatch->brand) }} TMT</strong>*</div>
                        <div style="margin-bottom: 0;">BILLING : *<strong>{{ $billing ?? '' }}</strong>*</div>
                        <div style="margin-bottom: 0;">DESTINATION : *<strong>{{ ucwords($dispatch->delivery_address) }}</strong>*</div>
                        <div style="margin-bottom: 0;">PIN CODE :*<strong>{{ $pincode ?? '' }}</strong>*</div>
                        <div style="margin-bottom: 0;">VEHICLE NO : *<strong>{{ $vehicle ?? '' }}</strong>*</div>
                        <div style="margin-bottom: 0;">DRIVER NO : *<strong>{{ ucwords($dispatch->contact_person_number) }}</strong>*</div>
                        QTY & SECTION:
                        @foreach($dispatch->products as $product)
                            <div style="margin-bottom: 0;"> *<strong>{{ str_replace('tmt rebar ', '', $product->item) }} - {{ $product->qty }} MT</strong>*</div>
                        @endforeach
                        <div style="margin-bottom: 0;">TOTAL : *<strong>{{ $dispatch->products->sum('qty') }} MT</strong>*</div>
                        <!-- <p style="margin-bottom: 0;">BILLING : ₹{{ number_format($dispatch->basic_rate,0) }}/-</p> -->

                    </div>
                    <div class="pt-3">
                        <button class="btn btn-primary" id="copy-button">Copy to Clipboard</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Dispatch Bill Text View
                </div>
                <div class="card-body">
                    <div id="dispatch-bill">
                        <div style="margin-bottom: 0;">DATE : *<strong>{{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }}</strong>*</div>
                        <div style="margin-bottom: 0;">PRODUCT : *<strong>{{ ucwords($dispatch->brand) }} TMT</strong>*</div>
                        <div style="margin-bottom: 0;">BILLING : *<strong>{{ $billing ?? '' }}</strong>*</div>
                        <div style="margin-bottom: 0;">DESTINATION : *<strong>{{ ucwords($dispatch->delivery_address) }}</strong>*</div>
                        <div style="margin-bottom: 0;">PIN CODE :*<strong>{{ $pincode ?? '' }}</strong>*</div>
                        <div style="margin-bottom: 0;">VEHICLE NO : *<strong>{{ $vehicle ?? '' }}</strong>*</div>
                        <div style="margin-bottom: 0;">DRIVER NO : *<strong>{{ ucwords($dispatch->contact_person_number) }}</strong>*</div>
                        QTY & SECTION (Gauge):
                        @foreach($dispatch->products as $product)
                            <div style="margin-bottom: 0;"> *<strong>{{ str_replace('tmt rebar ', '', $product->item) }} - {{ $product->qty }} MT ({{ number_format($product->gauge,0) }})</strong>*</div>
                        @endforeach
                        <div style="margin-bottom: 0;">TOTAL : *<strong>{{ $dispatch->products->sum('qty') }} MT</strong>*</div>
                        <!-- <p style="margin-bottom: 0;">BILLING : ₹{{ number_format($dispatch->basic_rate,0) }}/-</p> -->
                        <div style="margin-bottom: 0;">BILLING :</div>
                        @php
                            $basic = 0;
                            $ubasic = 0;
                            $basic_mt = 0;
                            $ubasic_mt = 0;

                            foreach ($dispatch->products as $product) {
                                if (is_null($product->ubasic) || $product->ubasic == 0) {
                                    $basic = $dispatch->basic_rate;
                                    $basic_mt += $product->qty;
                                } elseif ($product->ubasic > 0) {
                                    $ubasic = $product->ubasic;
                                    $ubasic_mt += $product->qty;
                                }
                            }
                        @endphp
                        <div style="margin-bottom: 0;padding-left: 10px;"> *<strong>{{ number_format($basic_mt,1) }} MT - ₹{{ number_format($basic,2) }}/-</strong>*</div>
                        @if($ubasic_mt > 0)
                            <div style="margin-bottom: 0; padding-left: 10px;"> *<strong>{{ number_format($ubasic_mt,1) }} MT - ₹{{ number_format($ubasic,2) }}/-</strong>*</div>
                        @endif
                        <div style="margin-bottom: 0;">INSURANCE : *<strong>₹{{ number_format($dispatch->insurance,0) }}/-</strong>*</div>
                        <div style="margin-bottom: 0;">LOADING : *<strong>₹{{ number_format($dispatch->loading,0) }}/-</strong>*</div>
                        <div style="margin-bottom: 0;">BUYER : *<strong>{{ ucwords($dispatch->buyer->name) }}</strong>*</div>
                        <div style="margin-bottom: 0;">CONSIGNEE : *<strong>{{ ucwords($dispatch->consignee->name) }}</strong>*</div>
                        <div style="margin-bottom: 0;">CONSIGNEE GST : *<strong>{{ strtoupper($dispatch->consignee->gst) }}</strong>*</div>
                    </div>
                    <div class="pt-3">
                        <button class="btn btn-primary" id="copy-buttond">Copy to Clipboard</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="notification" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: #333; color: #fff; padding: 10px; border-radius: 5px;"></div>
    <div id="notifications" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: #333; color: #fff; padding: 10px; border-radius: 5px;"></div>
    @else
        <div class="text-center">
            <h4>No Record Found</h4>
        </div>
    @endif

<script>
    document.getElementById('copy-button').addEventListener('click', function() {
        var text = document.getElementById('dispatch-order').innerText;
        navigator.clipboard.writeText(text).then(function() {
            var notification = document.getElementById('notifications');
            notification.innerHTML = 'Text copied to clipboard!';
            notification.style.display = 'block';
            setTimeout(function() {
                notification.style.display = 'none';
            }, 2000); // hide the notification after 2 seconds
        }).catch(function(error) {
            console.error('Error copying text to clipboard:', error);
        });
    });

    document.getElementById('copy-buttond').addEventListener('click', function() {
        var text = document.getElementById('dispatch-bill').innerText;
        navigator.clipboard.writeText(text).then(function() {
            var notification = document.getElementById('notifications');
            notification.innerHTML = 'Text copied to clipboard!';
            notification.style.display = 'block';
            setTimeout(function() {
                notification.style.display = 'none';
            }, 2000); // hide the notification after 2 seconds
        }).catch(function(error) {
            console.error('Error copying text to clipboard:', error);
        });
    });
</script>
@endsection
