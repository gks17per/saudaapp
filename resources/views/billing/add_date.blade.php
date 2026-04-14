@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Add Date for Bill</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Billing/Add Date</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Add Date for Bill
      </div>
      <div class="card-body">
        <form action="{{ route('billing.date_store') }}" method="POST">
            @csrf
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                    <!-- Party Name -->
                    <input type="hidden" id="salebook_id" name="salebook_id" value="{{ $salebook_id }}">
                    <!-- Brand -->
                    <!-- Date -->
                    <div class="col-md-6">
                        <div class="input-group-sm mb-3">
                            <label for="upload_date" class="form-label">Upload Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="upload_date" name="upload_date" placeholder="Upload Date"
                                   value="{{ $upload_date ? \Carbon\Carbon::parse($upload_date)->format('Y-m-d') : '' }}">
                            @error('upload_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group-sm mb-3">
                            <label for="payment_date" class="form-label">Payment Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="payment_date" name="payment_date" placeholder="Payment Date"
                                   value="{{ $payment_date ? \Carbon\Carbon::parse($payment_date)->format('Y-m-d') : '' }}" >
                            @error('payment_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <!-- end of product list -->
                <div class="row mb-3">
                    <div class="d-grid col-md-6 mt-2 mb-0">
                        <button type="submit" class="btn btn-primary">Add Date</button>
                    </div>
                    <div class="d-grid col-md-6 mt-2 mb-0">
                        <a href="{{ route('billing.index_ubs') }}" class="btn btn-dark btn-block" role="button">Back</a>
                    </div>
                </div>
            </div>
        </form>
      </div>
   </div>
</div>

<script>
   jQuery('.buyer_list').chosen();
</script>

@endsection
