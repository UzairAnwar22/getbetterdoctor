@extends('layouts.master-without-nav')

@section('title', $pageAttributes['title'])

@section('css')
    <!-- Add any CSS specific to this page -->
    <style>
        .no-scrollbar {
            overflow: hidden;
        }

        /* Styling for the iframe */
        .custom-iframe {
            width: 100%;
            height: 100vh;
            border: none;
            position: relative;
        }

        /* Styling for the logo */
        .iframe-logo {
            position: absolute;
            z-index: 1000;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            width: 180px;
            height: 180px;
            margin: auto;
            display: block;
            transform: translateX(-50%);
            left: 50%;
            top: 20px;
        }

        .iframe-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain
        }
    </style>
@endsection

@section('content')
    @if ($token)
        <div class="iframe-container">
            <!-- <div class="iframe-logo">
                        <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="Logo">
                    </div> -->
            <div class="iframe-body">
                @if ($case)
                    <div class="card card-body p-5" style="width:28rem;margin:auto;margin-top:200px">
                        <div class="mb-3 h4 text-center text-success">Case Already Created</div>
                        <p class="text-muted text-center mb-3">
                            Your Case <strong>#{{ $case->case_no }}</strong> has been already created.
                        </p>
                        <a role="button" href="{{ route('web.index') }}" class="btn btn-primary">Go Home</a>
                    </div>
                @else
                    <iframe src="https://patient.mdintegrations.com/?token={{ $token }}"
                        class="custom-iframe no-scrollbar"></iframe>
                @endif
            </div>
        </div>
    @else
        <p>Token not provided.</p>
    @endif
@endsection

@section('script')
    @if ($token && !$case)
        <script>
            $(function() {
                const delay = 2500;
                setTimeout(() => {
                    pollVoucherStatus();
                }, delay);
            });

            function pollVoucherStatus() {
                $.ajax({
                    url: '{{ route('getVoucher') }}',
                    method: 'GET',
                    data: {
                        voucher_id: "{{ $token }}"
                    },
                    success: function(res) {
                        if (res?.status || res?.results?.json?.case?.caseId) {
                            // console.log('Success condition met, updating DOM');
                            $('.iframe-body').html(successHtml(res?.results?.json));
                        } else {
                            // console.warn('Retrying after 5-10 minutes...');
                            retryPolling();
                        }
                    },
                    error: function(xhr) {
                        // console.error('AJAX Error:', xhr);
                        // console.log('Retrying after 5-10 minutes...');
                        retryPolling();
                    }
                });
            }

            function retryPolling() {
                const delay = 2500;
                setTimeout(() => {
                    pollVoucherStatus();
                }, delay);

            }

            function successHtml(data) {
                return `
                    <div class="card card-body p-5" style="width:28rem;margin:auto;margin-top:200px">
                        <div class="mb-3 h4 text-center text-success">Case created Successful</div>
                        <p class="text-muted text-center mb-3">
                            Thank you, ${data?.patient?.user?.firstName} ${data?.patient?.user?.lastName}!
                        </p>
                        <p class="text-muted text-center mb-3">
                            Your Case <strong>#${data?.case?.caseNo}</strong> has been successfully created.
                        </p>
                        <p class="text-muted text-center mb-3">
                            We have sent a confirmation email to <strong>${data?.patient?.user?.email}</strong>.
                        </p>
                        <a role="button" href="{{ route('web.index') }}" class="btn btn-primary">Go Home</a>
                    </div>
                `;
            }
        </script>
    @endif
@endsection
