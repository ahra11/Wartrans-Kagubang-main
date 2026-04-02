<x-page-template bodyClass='bg-gray-200'>
    <main class="main-content  mt-0">
        <div class="page-header align-items-start min-vh-90 m-3 border-radius-xl">
            <div class="container my-auto">
                <div class="row">
                    <div class="col-lg-4 col-md-7 mx-auto">
                        <div class="card z-index-0 my-auto">
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-success shadow-success border-radius-lg py-3 text-center">
                                    <h4 class="font-weight-bolder text-white mb-0 mt-1">Atur ulang password</h4>
                                    <p class="text-white mb-1">Anda akan menerima e-mail</p>
                                </div>
                            </div>
                            <div class="card-body">
                                @if (Session::has('status'))
                                <div class="alert alert-success alert-dismissible text-white" role="alert">
                                    <span class="text-sm">{{ Session::get('status') }}</span>
                                    <button type="button" class="btn-close text-lg py-3 opacity-10"
                                        data-bs-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @elseif (Session::has('email'))

                                <div class="alert alert-danger alert-dismissible text-white" role="alert">
                                    <span class="text-sm">{{ Session::get('email') }}</span>
                                    <button type="button" class="btn-close text-lg py-3 opacity-10"
                                        data-bs-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @endif

                                <form role="form" method="POST" action="{{ route('password.email') }}" class="text-start">
                                    @csrf

                                    <div class="input-group input-group-outline mt-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name='email'>
                                    </div>

                                    @error('email')
                                        <p class='text-danger inputerror'>{{ $message }} </p>
                                    @enderror

                                    <div class="text-center">
                                        <button type="submit" class="btn bg-gradient-dark btn-lg w-100 my-4 my-2">Kirim</button>
                                    </div>
                                    <p class="mt-4 text-sm text-center">
                                        Sudah punya akun?
                                        <a href="{{ route('login') }}" class="text-success text-gradient font-weight-bold">Masuk</a>
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @push('js')
    <script src="{{ asset('assets') }}/js/plugins/jquery-3.6.0.min.js"></script>
    <script>
        $(function () {
    
            function checkForInput(element) {
    
                const $label = $(element).parent();
    
                if ($(element).val().length > 0) {
                    $label.addClass('is-filled');
                } else {
                    $label.removeClass('is-filled');
                }
            }
            var input = $(".input-group input");
            input.focusin(function () {
                $(this).parent().addClass("focused is-focused");
            });
    
            $('input').each(function () {
                checkForInput(this);
            });
    
            $('input').on('change keyup', function () {
                checkForInput(this);
            });
    
            input.focusout(function () {
                $(this).parent().removeClass("focused is-focused");
            });
        });
    
    </script>
    
    @endpush
</x-page-template>
