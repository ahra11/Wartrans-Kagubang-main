<x-page-template bodyClass='g-sidenav-show  bg-gray-200'>

    <x-auth.navbars.sidebar activePage="dashboard" activeItem="analytics" activeSubitem=""></x-auth.navbars.sidebar>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-auth.navbars.navs.auth pageTitle="Analytics"></x-auth.navbars.navs.auth>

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
                        <form action="{{ route('farmers.update', ['farmer' => $farmer]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Nama</label>
                                        <input type="text" name="name" class="form-control" placeholder="Alec"
                                            value="{{ old('name', $farmer->name) }}">
                                    </div>
                                    @error('name', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>E-Mail</label>
                                        <input type="email" name="email" class="form-control" placeholder="Thompson"
                                            value="{{ old('email', $farmer->email) }}">
                                    </div>
                                    @error('email', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No Telpon</label>
                                        <input type="text" name="phone_number" class="form-control"
                                            placeholder="Thompson"
                                            value="{{ old('phone_number', $farmer->phone_number) }}">
                                    </div>
                                    @error('phone_number', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No NIK</label>
                                        <input type="text" name="nik" class="form-control" placeholder=""
                                            value="{{ old('nik', $farmer->nik) }}">
                                    </div>
                                    @error('nik', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                {{-- <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No KTP</label>
                                        <input type="teks" name="ktp" class="form-control" placeholder=""
                                            value="{{ old('ktp', $farmer->ktp) }}">
                                    </div>
                                    @error('ktp')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div> --}}

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No KK</label>
                                        <input type="teks" name="kk" class="form-control" placeholder=""
                                            value="{{ old('kk', $farmer->kk) }}">
                                    </div>
                                    @error('kk')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="d-flex align-items-center mb-sm-0 mb-4">
                                        @if ($farmer->hasMedia() && count($farmer->getMedia('*')) >= 1)
                                            <div class="w-50">
                                                <h5>File KTP</h5>
                                                <p class="text-sm mb-0">File yang anda upload <span
                                                        class="font-weight-bold">{{ $farmer->getMedia('*')[0]->name }}</span>
                                                </p>
                                            </div>
                                            <div class="w-50 text-end">
                                                <a class="btn btn-sm btn-outline-secondary mb-3 mb-md-0 ms-auto"
                                                    href="{{ $farmer->getFirstMediaUrl() }}"
                                                    target="_blank">Tampilkan</a>
                                                <a class="btn btn-sm bg-gradient-primary mb-0 ms-2"
                                                    href="{{ route('farmers.media.ktp.show', ['farmer' => $farmer]) }}">Unduh</a>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-3">
                                        <span>Ganti File</span>
                                        <div class="input-group input-group-static">
                                            <input type="file" name="file_ktp" class="mr-3">
                                        </div>
                                        @error('file_ktp')
                                            <p class="text-danger inputerror">{{ $message }} </p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="d-flex align-items-center mb-sm-0 mb-4">
                                        @if ($farmer->hasMedia() && count($farmer->getMedia('*')) > 1)
                                            <div class="w-50">
                                                <h5>File KK</h5>
                                                <p class="text-sm mb-0">File yang anda upload <span
                                                        class="font-weight-bold">{{ $farmer->getMedia('*')[1]->name }}</span>
                                                </p>
                                            </div>
                                            <div class="w-50 text-end">
                                                <a class="btn btn-sm btn-outline-secondary mb-3 mb-md-0 ms-auto"
                                                    href="{{ $farmer->getFirstMediaUrl() }}"
                                                    target="_blank">Tampilkan</a>
                                                <a class="btn btn-sm bg-gradient-primary mb-0 ms-2"
                                                    href="{{ route('farmers.media.kk.show', ['farmer' => $farmer]) }}">Unduh</a>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-3">
                                        <span>Ganti File</span>
                                        <div class="input-group input-group-static">
                                            <input type="file" name="file_kk" class="mr-3">
                                        </div>
                                        @error('file_kk')
                                            <p class="text-danger inputerror">{{ $message }} </p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Alamat</label>
                                        <input type="text" name="address" class="form-control" placeholder=""
                                            value="{{ old('address', $farmer->address) }}">
                                    </div>
                                    @error('address', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Tingkatan Usia</label> 
                                    </div>
                                    <select-age-level-component name="age_level"
                                        old="{{ $farmer->age_level }}"></select-age-level-component>
                                    @error('age_level')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Tingkatan Pendidikan</label>
                                    </div>
                                    <select-education-level-component name="education_level"
                                        old="{{ $farmer->education_level }}"></select-education-level-component>
                                    @error('education_level')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Mata Pencarian</label>
                                    </div>
                                    <select-livelihood-component name="livelihood" 
                                        old="{{ $farmer->livelihood }}"></select-livelihood-component>
                                    @error('livelihood')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Jumlah Penduduk</label>
                                        <input type="teks" name="total_population" class="form-control" placeholder="" value="{{ old('total_population', $farmer->total_population) }}">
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
                                        <input class="form-check-input" type="radio" name="gender" id="status1" value="pria"  {{ $farmer->gender == 'pria' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status1">
                                            Pria
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="status2" value="wanita" {{ $farmer->gender == 'wanita' ? 'checked' : '' }}
                                            >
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
                                        <input type="teks" name="ethnic" class="form-control" placeholder="" value="{{ old('ethnic', $farmer->ethnic) }}">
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
                                        old="{{ $farmer->farmer_group }}"></select-farmer-group-component>
                                    @error('farmer_group')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                            </div>

                            <button class="btn btn-primary" type="submit">Perbarui</button>
                        </form>
                    </div>
                </div>

                {{-- <div class="card mt-4">
                    <div class="card-header">
                        <h5>Perbarui Password</h5>
                    </div>

                    <div class="card-body pt-0">
                        <form action="{{ route('farmers-password.update', ['farmer' => $farmer]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Password Baru</label>
                                        <input type="password" name="password" class="form-control"
                                            placeholder="****">
                                    </div>
                                    @error('password', 'updatePassword')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="****">
                                    </div>
                                    @error('password_confirmation', 'updatePassword')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>
                            </div>

                            <button class="btn btn-primary" type="submit">Perbarui</button>
                        </form>
                    </div>
                </div> --}}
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
