@extends('frontend.layouts.app')

@section('content')
<section class="container-fluid inner-Page">
    <div class="card-panel">
        <div class="media wow fadeInUp" data-wow-duration="1s">
            <div class="media-body">
                <div class="container">
                    @if(session('success_msg'))
                        <div class="alert alert-success fade in alert-dismissible show">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true" style="font-size:20px">×</span>
                            </button>
                            {{ session('success_msg') }}
                        </div>
                    @endif
                    @if(session('error_msg'))
                        <div class="alert alert-danger fade in alert-dismissible show">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true" style="font-size:20px">×</span>
                            </button>
                            {{ session('error_msg') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h1>Pay with ForumPay</h1>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 col-md-6" style="background: #f4f9ff; border-radius: 5px; padding: 20px;">
                            <form method="POST" action="{{ route('forumpay.createPayment') }}">
    @csrf
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <button type="submit" class="btn btn-success">Pay with ForumPay</button>
</form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
</section>
@endsection
