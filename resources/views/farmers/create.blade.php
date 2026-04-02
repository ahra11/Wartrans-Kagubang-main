<x-page-template bodyClass='g-sidenav-show  bg-gray-200'>

    <x-auth.navbars.sidebar activePage="dashboard" activeItem="analytics" activeSubitem=""></x-auth.navbars.sidebar>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-auth.navbars.navs.auth pageTitle="Analytics"></x-auth.navbars.navs.auth>
        <!-- End Navbar -->
        
        <div class="container-fluid py-4">
            
            <div class="row">

                @session('status')
                    <div class="alert alert-success text-white" role="alert">
                        {{ Session::get('status') }}
                    </div>
                @endsession

                <div class="card">
                    <div class="card-header">
                        <h5>Tambah Penduduk Transmigrasi</h5>
                    </div>

                    <div class="card-body pt-0">
                        <form action="{{ route('farmers.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Nama</label>
                                        <input type="text" name="name" class="form-control" placeholder="Alec" value="{{ old('name') }}">
                                    </div>
                                    @error('name')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>E-Mail</label>
                                        <input type="email" name="email" class="form-control" placeholder="Thompson@gmail.com" value="{{ old('email') }}">
                                    </div>
                                    @error('email')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No Telpon</label>
                                        <input type="number" name="phone_number" class="form-control" placeholder="08********" value="{{ old('phone_number') }}">
                                    </div>
                                    @error('phone_number')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No NIK</label>
                                        <input type="teks" name="nik" class="form-control" placeholder="" value="{{ old('email') }}">
                                    </div>
                                    @error('nik')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                {{-- <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No KTP</label>
                                        <input type="teks" name="ktp" class="form-control" placeholder="" value="{{ old('ktp') }}">
                                    </div>
                                    @error('ktp')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div> --}}

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No KK</label>
                                        <input type="teks" name="kk" class="form-control" placeholder="" value="{{ old('kk') }}">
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
                                        <input type="teks" name="address" class="form-control" placeholder="" value="{{ old('address') }}">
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

                                <div class="col-12 col-sm-6 mb-3">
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
                                        <input type="password" name="password" class="form-control" placeholder="***" value="{{ old('password') }}">
                                    </div>
                                    @error('password')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="***" value="{{ old('password_confirmation') }}">
                                    </div>
                                    @error('password_confirmation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div> --}}
                            </div>

                            <button class="btn btn-primary" type="submit">+ Tambah</button>
                        </form>
                    </div>
                </div>
            </div>

            <x-auth.footers.auth.footer></x-auth.footers.auth.footer>
        </div>
        
    </main>
    @push('js')
    <script src="{{ asset('assets') }}/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/chartjs.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/world.js"></script>
    @endpush
</x-page-template>
