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
            <div class="container my-8">
                <div class="row signin-margin">
                    <div class="col-lg-8 col-md-8 col-12 mx-auto">
                        <div class="card z-index-0 fadeIn3 fadeInBottom">
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                                    <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Daftar Penduduk</h4>
                                </div>
                            </div>

                            <div class="card-body">
                                {{-- <form role="form" method="POST" action="{{ route('login') }}" class="text-start"> --}}
                                <form class="text-start" action="{{ route('register-farmer.store') }}" method="POST"
                                    enctype="multipart/form-data">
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

                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Nama</label>
                                                <input type="text" name="name" class="form-control"
                                                    placeholder="Alec" value="{{ old('name') }}">
                                            </div>
                                            @error('name')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>E-Mail</label>
                                                <input type="email" name="email" class="form-control"
                                                    placeholder="Thompson@gmail.com" value="{{ old('email') }}">
                                            </div>
                                            @error('email')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>No Telpon</label>
                                                <input type="number" name="phone_number" class="form-control"
                                                    placeholder="08********" value="{{ old('phone_number') }}">
                                            </div>
                                            @error('phone_number')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>NIK</label>
                                                <input type="teks" name="nik" class="form-control" placeholder=""
                                                    value="{{ old('email') }}">
                                            </div>
                                            @error('nik')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        {{-- <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>No KTP</label>
                                                <input type="teks" name="ktp" class="form-control" placeholder=""
                                                    value="{{ old('ktp') }}">
                                            </div>
                                            @error('ktp')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div> --}}

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>KK</label>
                                                <input type="teks" name="kk" class="form-control" placeholder=""
                                                    value="{{ old('kk') }}">
                                            </div>
                                            @error('kk')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-sm-6 mb-3">
                                            <span>File KTP</span>
                                            <div class="input-group input-group-static">
                                                <input type="file" name="file_ktp" class="mr-3">
                                            </div>
                                            @error('file_ktp')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-sm-6 mb-3">
                                            <span>File KK</span>
                                            <div class="input-group input-group-static">
                                                <input type="file" name="file_kk" class="mr-3">
                                            </div>
                                            @error('file_kk')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Alamat</label>
                                                <input type="teks" name="address" class="form-control"
                                                    placeholder="" value="{{ old('address') }}">
                                            </div>
                                            @error('address')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-sm-6 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Tingkatan Usia</label>
                                            </div>
                                            <select-age-level-component name="age_level"
                                                old="{{ old('age_level') }}"></select-age-level-component>
                                            @error('age_level')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>
        
                                        <div class="col-12 col-sm-6 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Tingkatan Pendidikan</label>
                                            </div>
                                            <select-education-level-component name="education_level"
                                                old="{{ old('education_level') }}"></select-education-level-component>
                                            @error('education_level')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>
        
                                        <div class="col-12 col-sm-6 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Mata Pencarian</label>
                                            </div>
                                            <select-livelihood-component name="livelihood"
                                                old="{{ old('livelihood') }}"></select-livelihood-component>
                                            @error('livelihood')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>
        
                                        <div class="col-12 col-sm-6 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Jumlah Penduduk</label>
                                                <input type="teks" name="total_population" class="form-control" placeholder="" value="{{ old('total_population') }}">
                                            </div>
                                            @error('total_population')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>
        
                                        <div class="col-12 col-sm-6 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Jenis Kelamin</label>
                                            </div>
        
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender" id="status1" value="pria">
                                                <label class="form-check-label" for="status1">
                                                    Pria
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender" id="status2" value="wanita"
                                                    checked>
                                                <label class="form-check-label" for="status2">
                                                    Wanita
                                                </label>
                                            </div>
                                            @error('gender')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>
        
                                        <div class="col-12 col-sm-6 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Suku/Asal</label>
                                                <input type="teks" name="ethnic" class="form-control" placeholder="" value="{{ old('ethnic') }}">
                                            </div>
                                            @error('ethnic')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Kelompok Tani</label>
                                            </div>
                                            <select-farmer-group-component name="farmer_group"
                                                old="{{ old('farmer_group') }}"></select-farmer-group-component>
                                            @error('farmer_group')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        {{-- <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Password</label>
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="***" value="{{ old('password') }}">
                                            </div>
                                            @error('password')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="input-group input-group-static">
                                                <label>Konfirmasi Password</label>
                                                <input type="password" name="password_confirmation"
                                                    class="form-control" placeholder="***"
                                                    value="{{ old('password_confirmation') }}">
                                            </div>
                                            @error('password_confirmation')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror
                                        </div> --}}
                                    </div>

                                    <div class="text-center  my-3">
                                        <button type="submit"
                                            class="btn bg-gradient-primary w-100 mb-2">Simpan</button>
                                    </div>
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
