<x-page-template bodyClass='g-sidenav-show  bg-gray-200'>

    <x-auth.navbars.sidebar activePage="dashboard" activeItem="analytics" activeSubitem=""></x-auth.navbars.sidebar>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-auth.navbars.navs.auth pageTitle="Analytics"></x-auth.navbars.navs.auth>

        <div class="container-fluid py-4">

            <div class="row">
                <div class="col-12">
                    @session('status')
                        <div class="alert alert-success text-white" role="alert">
                            {{ Session::get('status') }}
                        </div>
                    @endsession
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 mt-lg-0 mt-4">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('farmer-grant-aids.rekap') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-4 col-sm-12 mt-3">
                                        <div class="input-group input-group-outline">
                                            <label class="form-label">Cari penduduk</label>
                                            <input type="text" name="filter[name]" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-12 mt-3">
                                        <div class="input-group input-group-outline">
                                            <label class="form-label">Rentang Waktu</label>
                                            <input id="date_between" type="text"
                                                name="filter[has_farmer_grant_aid_date_between]"
                                                class="form-control flatpickr-input active" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="col-md-1 col-sm-1 mt-3">
                                        <button type="submit" class="btn mb-0 bg-gradient-primary mx-2"
                                            data-bs-toggle="modal"> Cari </button>
                                    </div>
                                    <div class="col-md-1 col-sm-1 mt-3">
                                        <a href="{{ route('farmer-grant-aids.rekap') }}">
                                            <button type="submit" class="btn mb-0 bg-gradient-secondary mx-2"
                                                data-bs-toggle="modal"> Reset </button>
                                        </a>
                                    </div>
                                    <div class="col-md-1 col-sm-1 mt-3">
                                        <a
                                            href="{{ route('farmer-grant-aids.excel', ['farmer_grant_aid' => json_encode($farmersgrantaid)]) }}">
                                            <button type="button" class="btn mb-0 bg-gradient-success mx-2"
                                                data-bs-toggle="modal"> excel </button>
                                        </a>
                                    </div>
                                </div>
                            </form>

                            @if (!is_null($farmersgrantaid))
                                <hr class="horizontal dark">

                                <div class="row ">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0" id="farmersgrantaid">
                                            <thead>
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Nama</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Jenis Bantuan</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Tanggal Bantuan</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($farmersgrantaid as $data)
                                                    <tr>
                                                        <td class="align-middle text-center">
                                                            <div class="d-flex align-items-center">

                                                                <span
                                                                    class="me-2 text-xs">{{ $data->farmerid == null ? 'tidak ada' : $data->farmerid->name }}</span>
                                                            </div>
                                                        </td>

                                                        <td class="align-middle text-center">
                                                            <div class="d-flex align-items-center">
                                                                <span
                                                                    class="me-2 text-xs">{{ $data->grantaid == null ? 'tidak ada' : $data->grantaid->name }}</span>
                                                            </div>
                                                        </td>

                                                        <td class="align-middle text-center">
                                                            <div class="d-flex align-items-center">
                                                                <span class="me-2 text-xs">{{ $data->date }}</span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif


                        </div>
                    </div>
                </div>
            </div>

            <x-auth.footers.auth.footer></x-auth.footers.auth.footer>
        </div>

    </main>
    @push('js')
        <script src="{{ asset('assets') }}/js/plugins/perfect-scrollbar.min.js"></script>
        <script type="module">
            if (document.getElementById('grant-aids-index')) {
                const dataTableSearch = new simpleDatatables("#grant-aids-index", {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 25
                });
            };
        </script>

        <script src="{{ asset('assets') }}/js/plugins/perfect-scrollbar.min.js"></script>
        <script src="{{ asset('assets') }}/js/plugins/chartjs.min.js"></script>
        <script src="{{ asset('assets') }}/js/plugins/world.js"></script>
        <script src="{{ asset('assets') }}/js/plugins/flatpickr.min.js"></script>
        <script type="module">
            if (document.querySelector('#date_between')) {
                flatpickr('#date_between', {
                    allowInput: true,
                    mode: 'range',
                    dateFormat: 'd-m-Y'
                });
            }

            if (document.getElementById('farmersgrantaid')) {
                const dataTableSearch = new simpleDatatables("#farmersgrantaid", {
                    searchable: false,
                    fixedHeight: false,
                    perPage: 25
                });
            };
        </script>
    @endpush
</x-page-template>
