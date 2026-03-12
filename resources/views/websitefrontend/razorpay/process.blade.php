@extends('layout.main')
@section('content')
    <div class="section section-hero border-primary">
        <div class="row h-100 align-content-center">
            <div class="col-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                    <defs>
                        <linearGradient x1="8.042%" y1="0%" x2="65.682%" y2="23.865%" id="a">
                            <stop stop-color="#C69C6D" stop-opacity="0" offset="0%"/>
                            <stop stop-color="#C69C6D" stop-opacity=".631" offset="63.146%"/>
                            <stop stop-color="#C69C6D" offset="100%"/>
                        </linearGradient>
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <g transform="translate(1 1)">
                            <path d="M36 18c0-9.94-8.06-18-18-18" id="Oval-2" stroke="url(#a)" stroke-width="2">
                                <animateTransform attributeName="transform" type="rotate" from="0 18 18" to="360 18 18" dur="0.9s" repeatCount="indefinite"/>
                            </path>
                            <circle fill="#C69C6D" cx="36" cy="18" r="1">
                                <animateTransform attributeName="transform" type="rotate" from="0 18 18" to="360 18 18" dur="0.9s" repeatCount="indefinite"/>
                            </circle>
                        </g>
                    </g>
                </svg>
                <h2 class="mt-4">Processing Payment...</h2>
                <p>Please wait while we redirect you to the payment gateway.</p>
            </div>
        </div>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "rzp_live_C36lyOrOVSpwdP", // Razorpay Key
            "amount": 2, // Amount in paise
            "currency": "INR",
            "name": "Vendor Payment",
            "description": "hello",
            "order_id": "342794234", // Order ID from Razorpay
            "handler": function (response){
                
                window,location.replace("#");
            },
            "prefill": {
                "name": "",
                "email": ""
            },
            "theme": {
                "color": "#3399cc"
            },
            "modal": {
                "ondismiss": function () {
                    window.location.href = "#";
                }
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();

        rzp.on('payment.failed', function (response){
            window.location.href = "#";
        });

    </script>
@endsection
