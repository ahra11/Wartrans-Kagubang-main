<x-page-template bodyClass='bg-gray-200'>

    <!-- Navbar -->
    <nav
        class="navbar navbar-expand-lg position-absolute top-0 z-index-3 w-100 shadow-none my-3 navbar-transparent mt-4">
        <div class="container">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 text-white"
    href="{{ route('beranda.publik') }}">
    WARTRANS KAGUBANG
            </a>
            <div class="collapse navbar-collapse w-100 pt-3 pb-2 py-lg-0" id="navigation">
                <ul class="navbar-nav navbar-nav-hover mx-auto">

                </ul>
                <ul class="navbar-nav d-lg-block d-none mx-2">

                    <li class="nav-item">
                        <a href="{{ route('register-farmer') }}" class="btn btn-sm  bg-gradient-secondary  mb-0"
                            onclick="smoothToPricing('pricing-soft-ui')">Daftar Penduduk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <main class="main-content  mt-0">
        <div class="page-header align-items-start min-vh-100" style="background-image: url('{{ asset('assets/img/wallpaper-wartrans.jpeg') }}')">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container my-auto">
                <div class="row signin-margin">
                    <div class="col-lg-5 col-md-8 col-12 mx-auto">
                        <div class="card z-index-0 fadeIn3 fadeInBottom">
                           <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
    <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1 text-center">
        <img src="{{ asset('assets/img/logo.jpeg') }}" alt="Logo Wartrans" class="rounded-circle mb-2 shadow" style="width: 80px; height: 80px; border: 3px solid white; object-fit: cover;">

        <h4 class="text-white font-weight-bolder text-center mt-1 mb-0">Masuk Admin</h4>
    </div>
</div>

                            <div class="card-body">
                                <form role="form" method="POST" action="{{ route('login') }}" class="text-start">
                                    @csrf
                                    @if (Session::has('status'))
                                        <div class="alert alert-success alert-dismissible text-white" role="alert">
                                            <span class="text-sm">{{ Session::get('status') }}</span>
                                            <button type="button" class="btn-close text-lg py-3 opacity-10"
                                                data-bs-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    <div class="input-group input-group-outline mt-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name='email'
                                            value="{{ old('email') }}">
                                    </div>
                                    @error('email')
                                        <p class='text-danger inputerror'>{{ $message }} </p>
                                    @enderror

                                    <div class="input-group input-group-outline mt-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name='password'>
                                    </div>
                                    @error('password')
                                        <p class='text-danger inputerror'>{{ $message }} </p>
                                    @enderror
                                    <div class="form-check form-switch d-flex align-items-center my-3">
                                        {{-- <input class="form-check-input" type="checkbox" id="rememberMe">
                                        <label class="form-check-label mb-0 ms-2" for="rememberMe">Ingat</label> --}}
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn bg-gradient-primary w-100 mb-2">Masuk</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .mystyle-backgroundimage {
            /* background-image: url("{{ asset('assets/img/ivancik.jpg') }}") */
            background-color: aqua
        }
    </style>
    @push('js')
        <script src="{{ asset('assets') }}/js/plugins/jquery-3.6.0.min.js"></script>
        <script>
            $(function() {

                function checkForInput(element) {

                    const $label = $(element).parent();

                    if ($(element).val().length > 0) {
                        $label.addClass('is-filled');
                    } else {
                        $label.removeClass('is-filled');
                    }
                }
                var input = $(".input-group input");
                input.focusin(function() {
                    $(this).parent().addClass("focused is-focused");
                });

                $('input').each(function() {
                    checkForInput(this);
                });

                $('input').on('change keyup', function() {
                    checkForInput(this);
                });

                input.focusout(function() {
                    $(this).parent().removeClass("focused is-focused");
                });
            });
        </script>
    @endpush
</x-page-template>
