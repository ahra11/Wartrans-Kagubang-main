<x-page-template bodyClass='g-sidenav-show  bg-gray-200'>

    <x-auth.navbars.sidebar activePage="dashboard" activeItem="analytics" activeSubitem=""></x-auth.navbars.sidebar>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-auth.navbars.navs.auth pageTitle="Analytics"></x-auth.navbars.navs.auth>

        <div class="container-fluid my-3 py-3">
            <div class="row mb-5">
                
                <div class="col-lg-9 mt-lg-0 mt-4">
                    <div class="card" id="surat-perintah-tugas">
                        <div class="card-header">
                            <h5>Detail data pendaftaran warga trans</h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Nama</label>
                                        <input type="text" name="name" class="form-control" disabled placeholder="Alec" value="{{ old('name', $farmer->name) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>NIK</label>
                                        <input type="text" name="nik" class="form-control" disabled value="{{ old('nik', $farmer->nik) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Telepon</label>
                                        <input type="text" name="phone_number" class="form-control" disabled value="{{ old('phone_number', $farmer->phone_number) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>KTP</label>
                                        <input type="text" name="ktp" class="form-control" disabled value="{{ old('ktp', $farmer->ktp) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Email</label>
                                        <input type="text" name="email" class="form-control" disabled value="{{ old('email', $farmer->email) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>KK</label>
                                        <input type="text" name="kk" class="form-control" disabled value="{{ old('kk', $farmer->kk) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Group</label>
                                        <input type="text" name="farmer_group" class="form-control" disabled value="{{ old('farmer_group', $farmer->farmerGroup->name) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Alamat</label>
                                        <input type="text" name="address" class="form-control" disabled value="{{ old('address', $farmer->address) }}">
                                    </div>
                                </div>
                            </div>

                            @if ($farmer->hasMedia())
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center mb-sm-0 mb-4">
                                            <div class="w-50">
                                                <h5>File KTP</h5>
                                                {{-- <p class="text-sm mb-0">File yang anda upload <span class="font-weight-bold">{{ $farmer->getFirstMedia()->file_name }}</span></p> --}}
                                            </div>
                                            <div class="w-50 text-end">
                                                <a class="btn bg-gradient-primary mb-0 ms-2" href="{{ route('farmers.media.ktp.show', ['farmer' => $farmer]) }}">Unduh</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif


                            @if ($farmer->hasMedia())
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center mb-sm-0 mb-4">
                                            <div class="w-50">
                                                <h5>File KK</h5>
                                                {{-- <p class="text-sm mb-0">File yang anda upload <span class="font-weight-bold">{{ $farmer->getFirstMedia()->file_name }}</span></p> --}}
                                            </div>
                                            <div class="w-50 text-end">
                                                <a class="btn bg-gradient-primary mb-0 ms-2" href="{{ route('farmers.media.kk.show', ['farmer' => $farmer]) }}">Unduh</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <hr>

                            <div>
                                <div class="col-12">
                                    <a href="{{ route('farmers.aprove', ['farmer' => $farmer->uuid]) }}" class="btn bg-gradient-success ms-auto mb-0 js-btn-next">Terima</a>
                                    {{-- <a href="{{ route('farmers.aprove', ['farmer' => $farmer]) }}" class="btn bg-gradient-danger ms-auto mb-0 js-btn-next">Tolak</a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <x-auth.footers.auth.footer></x-auth.footers.auth.footer>
        
    </main>
    @push('js')
    <script src="{{ asset('assets') }}/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/flatpickr.min.js"></script>
    <script>
        if (document.querySelector('.datepicker')) {
            flatpickr('.datepicker', {
                allowInput: true
            });
        }
    </script>
    @endpush
</x-page-template>
