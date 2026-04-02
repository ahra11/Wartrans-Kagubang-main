<x-page-template bodyClass='g-sidenav-show  bg-gray-200'>

    <x-auth.navbars.sidebar activePage="dashboard" activeItem="analytics" activeSubitem=""></x-auth.navbars.sidebar>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-auth.navbars.navs.auth pageTitle="Analytics"></x-auth.navbars.navs.auth>
        <!-- End Navbar -->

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
                <div class="col-12">
                    <div class="card">
                        <!-- Card header -->
                        <div class="card-header pb-0">
                            <div class="d-lg-flex">
                                <div>
                                    <h5 class="mb-0">Penduduk Transmigrasi</h5>
                                    <p class="text-sm mb-0">
                                        Daftar Penduduk Transmigrasi
                                    </p>
                                    <div class="col-12 col-sm-12 my-5">
                                        <form action="{{ route('farmers.index') }}" method="GET">
                                            <div class="input-group input-group-static">
                                                <label>Filter berdasarkan kelompok tani</label>
                                            </div>
                                            <select-farmer-group-component name="farmer_group"
                                                old="{{ old('farmer_group') }}"></select-farmer-group-component>
                                            @error('farmer_group')
                                                <p class="text-danger inputerror">{{ $message }} </p>
                                            @enderror

                                            <button type="submit" class="btn mb-0 bg-gradient-info"
                                                data-bs-toggle="modal"> Tampilkan Data </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="ms-auto my-auto mt-lg-0 mt-4">
                                    <div class="ms-auto my-auto">
                                        <a href="{{ route('farmers.create') }}"
                                            class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; Tambah Penduduk
                                            Transmigrasi</a>
                                    </div>
                                    <div class="ms-auto my-1">
                                        <a class="btn bg-gradient-success btn-sm mb-0"
                                            href="{{ route('farmers.export', ['farmers' => json_encode($farmers)]) }}">
                                            Excel</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" id="farmers-index">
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
                                                KTP</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                KK</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Jenis Kelamin</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Tingkatan Usia</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Tingkatan Pendidikan</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Mata Pencarian</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Jumlah Penduduk</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Suku</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                E-Mail</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                No Telpon</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Kelompok</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($farmers as $farmer)
                                            <tr>

                                                <td>
                                                    <span class="badge badge-dot me-4">
                                                        <span class="text-dark text-xs">{{ $farmer->name }}</span>
                                                    </span>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->nik }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        @if ($farmer->hasMedia() && count($farmer->getMedia('*')) >= 1)
                                                            <span class="me-2 text-xs">
                                                                <a class="btn btn-sm bg-gradient-primary mb-0 ms-2"
                                                                    href="{{ route('farmers.media.ktp.show', ['farmer' => $farmer]) }}">Unduh</a>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        @if ($farmer->hasMedia() && count($farmer->getMedia('*')) > 1)
                                                            <span class="me-2 text-xs">
                                                                <a class="btn btn-sm bg-gradient-primary mb-0 ms-2"
                                                                    href="{{ route('farmers.media.kk.show', ['farmer' => $farmer]) }}">Unduh</a>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->gender }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->age_level }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->education_level }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->livelihood }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->total_population }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->gender }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->ethnic }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $farmer->phone_number }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="me-2 text-xs">{{ $farmer->farmerGroup == null ? 'tidak ada' : $farmer->farmerGroup->name }}</span>
                                                    </div>
                                                </td>

                                                <td class="text-sm">
                                                    <a href="{{ route('farmers.edit', ['farmer' => $farmer]) }}"
                                                        class="me-3" data-bs-toggle="tooltip"
                                                        data-bs-original-title="Perbarui {{ $farmer->name }}">
                                                        <i
                                                            class="material-icons text-secondary position-relative text-lg">drive_file_rename_outline</i>
                                                    </a>

                                                    <a href="javascript:;" data-bs-toggle="modal"
                                                        data-bs-target="#delete-farmer-model-{{ $farmer->id }}"
                                                        data-bs-original-title="Delete product">
                                                        <i
                                                            class="material-icons text-secondary position-relative text-lg">delete</i>
                                                    </a>

                                                    <div class="modal fade"
                                                        id="delete-farmer-model-{{ $farmer->id }}" tabindex="-1"
                                                        role="dialog" aria-labelledby="exampleModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title font-weight-normal"
                                                                        id="exampleModalLabel">Hapus data
                                                                        {{ $farmer->name }}?</h5>
                                                                    <button type="button" class="btn-close text-dark"
                                                                        data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form
                                                                        action="{{ route('farmers.destroy', ['farmer' => $farmer]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class="btn bg-gradient-primary">Hapus</button>
                                                                    </form>
                                                                    <button type="button"
                                                                        class="btn bg-gradient-secondary"
                                                                        data-bs-dismiss="modal">Batal</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <x-auth.footers.auth.footer></x-auth.footers.auth.footer>
        </div>

    </main>
    @push('js')
        <script src="{{ asset('assets') }}/js/plugins/perfect-scrollbar.min.js"></script>
        {{-- <script src="{{ asset('assets') }}/js/plugins/datatables.js"></script> --}}
        <script type="module">
            if (document.getElementById('farmers-index')) {
                const dataTableSearch = new simpleDatatables("#farmers-index", {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 25
                });
            };
        </script>
    @endpush
</x-page-template>
