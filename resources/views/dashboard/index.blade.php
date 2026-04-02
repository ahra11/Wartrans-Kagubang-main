<x-page-template bodyClass='g-sidenav-show  bg-gray-200'>

    <x-auth.navbars.sidebar activePage="dashboard" activeItem="analytics" activeSubitem=""></x-auth.navbars.sidebar>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-auth.navbars.navs.auth pageTitle="Analytics"></x-auth.navbars.navs.auth>

        <div class="container-fluid py-4">

            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <div class="card  mb-2">
                        <div class="card-header p-3 pt-2">
                            <div
                                class="icon icon-lg icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-xl mt-n4 position-absolute">
                                <i class="material-icons opacity-10">person</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Penduduk Transmigrasi Belum Disetujui</p>
                                <h4 class="mb-0 ">{{ $farmerCountNonActive }}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">Penduduk Transmigrasi Belum Disetujui</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12">
                    <div class="card  mb-2">
                        <div class="card-header p-3 pt-2">
                            <div
                                class="icon icon-lg icon-shape bg-gradient-success shadow-dark shadow text-center border-radius-xl mt-n4 position-absolute">
                                <i class="material-icons opacity-10">person</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Penduduk Transmigrasi Disetujui</p>
                                <h4 class="mb-0 ">{{ $farmerCountActive }}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">Penduduk Transmigrasi Disetujui</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 mt-lg-0 mt-4">
                    <div class="card ">
                        <div class="card-header p-3 pt-2 bg-transparent">
                            <div
                                class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                                <i class="material-icons opacity-10">groups</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize ">Kelompok Tani</p>
                                <h4 class="mb-0 ">{{ $farmerGroupCount }}</h4>
                            </div>
                        </div>
                        <hr class="horizontal my-0 dark">
                        <div class="card-footer p-3">
                            <p class="mb-0 ">Kelompok Tani</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 mt-lg-0 mt-4">
                    <div class="card">
                        <div class="card-body">
                            <h3>Daftar Penduduk Yang Belum Disetujui</h3>
                            @if (!is_null($farmers))
                                <hr class="horizontal dark">

                                <div class="row ">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0" id="farmers">
                                            <thead>
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Nama</th>
                                                        <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        NIK</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($farmers as $farmer)
                                                    <tr>
                                                        <td class="align-middle text-center">
                                                            <div class="d-flex align-items-center">
                                                                <span class="me-2 text-xs">{{ $farmer->name }}</span>
                                                            </div>
                                                        </td>

                                                        <td class="align-middle text-center">
                                                            <div class="d-flex align-items-center">
                                                                <span class="me-2 text-xs">{{ $farmer->nik }}</span>
                                                            </div>
                                                        </td>

                                                        <td class="align-middle text-center">
                                                            <div class="d-flex align-items-center">
                                                                <a href="{{ route('farmers.show', ['farmer' => $farmer->uuid]) }}"
                                                                    class="me-3" data-bs-toggle="tooltip"
                                                                    data-bs-original-title="Lihat data {{ $farmer->name }}">
                                                                    <i
                                                                        class="material-icons text-secondary position-relative text-lg">visibility</i>
                                                                </a>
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

            if (document.getElementById('farmers')) {
                const dataTableSearch = new simpleDatatables("#farmers", {
                    searchable: false,
                    fixedHeight: false,
                    perPage: 25
                });
            };
        </script>
    @endpush
</x-page-template>
