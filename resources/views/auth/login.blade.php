<link rel="stylesheet" href="{{ url('assets/css/dashlite324d.css?ver=3.1.0') }}">
<link id="skin-default" rel="stylesheet" href="{{ url('assets/css/theme324d.css?ver=3.1.0') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.5.0/css/fontawesome.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link href="{{ url('assets/select2/css/select2.min.css') }}" rel="stylesheet" />
<script src="{{ url('assets/select2/js/select2.min.js') }}"></script>
<script src="{{ url('assets/js/script.js') }}"></script>

<body class="nk-body bg-lighter npc-default has-sidebar ">
    <div class="nk-app-root">
        <div class="nk-main ">


            <div class="nk-wrap nk-wrap-nosidebar">
                <div class="nk-content ">
                    <div class="nk-block nk-block-middle nk-auth-body wide-xs">
                     
                        <div class="card">
                            <div class="card-inner card-inner-lg">
                                <div class="nk-block-head">
                                    <div class="nk-block-head-content">
                                        <h4 class="nk-block-title">Login</h4>
                                        <div class="nk-block-des">
                                        </div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label class="form-label" for="email">Email</label>
                                        <div class="form-control-wrap"><input type="email" name="email"
                                                id="email" class="form-control form-control-lg" id="email"
                                                placeholder="Enter your email address or username"></div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="password">Password</label>
                                        <div class="form-control-wrap"><a href="#"
                                                class="form-icon form-icon-right passcode-switch lg"
                                                data-target="password"><em class="passcode-icon "></em><em
                                                    class="passcode-icon icon-hide icon ni ni-eye-off"></em></a>
                                            <input type="password" name="password" class="form-control form-control-lg"
                                                id="password" placeholder="Enter your Password">
                                        </div>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group"><button type="submit"
                                            class="btn btn-lg btn-primary btn-block">Login</button></div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            </html>
