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
                        <h5>Tambah Pemberian Bantuan</h5>
                    </div>

                    <div class="card-body pt-0">
                        <form action="{{ route('farmer-grant-aids.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-12 col-sm-6 mb-4">
                                    <div class="input-group input-group-static">
                                        <label>Penduduk</label>
                                    </div>
                                    <select-farmer-component name="farmer"
                                        old="{{ old('farmer') }}"></select-farmer-component>
                                    @error('farmer')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-4">
                                    <div class="input-group input-group-static">
                                        <label>Bantuan</label>
                                    </div>
                                    <select-grant-aid-component name="grant_aid"
                                        old="{{ old('grant_aid') }}"></select-grant-aid-component>
                                    @error('grant_aid')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-4">
                                    <div class="input-group input-group-static">
                                        <label>Bantuan</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="status1" value="true">
                                        <label class="form-check-label" for="status1">
                                            Aktif
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="status2" value="false"
                                            checked>
                                        <label class="form-check-label" for="status2">
                                            Tidak Aktif
                                        </label>
                                    </div>
                                    @error('status')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6 mb-4">
                                    <div class="input-group input-group-static">
                                        <label>Tanggal Bantuan Diterima </label>
                                        <input class="form-control datepicker" name="date" placeholder="Silahkan pilih tanggal" type="text" value="{{ old('date') }}">
                                    </div>
                                    @error('date')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div>

                                    <button class="btn btn-primary" type="submit">+ Tambah</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        <x-auth.footers.auth.footer></x-auth.footers.auth.footer>

    </main>
    @push('js')
        <script src="{{ asset('assets') }}/js/plugins/perfect-scrollbar.min.js"></script>
        <script src="{{ asset('assets') }}/js/plugins/flatpickr.min.js"></script>
        <script type="module">
            if (document.querySelector('.datepicker')) {
                flatpickr('.datepicker', {
                    allowInput: true
                });
            }
        </script>
    @endpush
</x-page-template>
