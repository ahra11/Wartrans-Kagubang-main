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
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <div class="d-lg-flex">
                                <div>
                                    <h5 class="mb-0">Pemberian Datan Bantuan</h5>
                                    <p class="text-sm mb-0">
                                        Daftar Pemberian Bantuan
                                    </p>
                                </div>
                                <div class="ms-auto my-auto mt-lg-0 mt-4">
                                    <div class="ms-auto my-auto">
                                        <a href="{{ route('farmer-grant-aids.create') }}"
                                            class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; Tambah Pemberian Dana
                                            Bantuan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" id="farmer-grant-aids-index">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Penduduk</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Jenis Bantuan</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status</th>
                                                <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Tanggal Nerima Bantuan</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($farmerGrantAid as $farmerGrantAid)
                                            <tr>
                                                <td>
                                                    <span class="badge badge-dot me-4">
                                                        <span class="text-dark text-xs">
                                                            {{ Str::limit($farmerGrantAid->farmerid == null ? "tidak ada" : $farmerGrantAid->farmerid->name, 50) }}
                                                        </span>
                                                    </span>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="me-2 text-xs">{{ Str::limit($farmerGrantAid->grantaid == null ? "tidak ada" : $farmerGrantAid->grantaid->name, 50) }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        @if ($farmerGrantAid->status == "true")
                                                            <span class="me-2 text-xs">Aktif</span>
                                                        @elseif ($farmerGrantAid->status == "false")
                                                            <span class="me-2 text-xs">Tidak Aktif</span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="me-2 text-xs">{{ $farmerGrantAid->date }}</span>
                                                    </div>
                                                </td>

                                                <td class="text-sm">

                                                    <a href="{{ route('farmer-grant-aids.edit', ['farmer_grant_aid' => $farmerGrantAid]) }}"
                                                        class="mx-3" data-bs-toggle="tooltip"
                                                        data-bs-original-title="Perbarui Penduduk">
                                                        <i
                                                            class="material-icons text-secondary position-relative text-lg">drive_file_rename_outline</i>
                                                    </a>

                                                    <a href="javascript:;" data-bs-toggle="modal"
                                                        data-bs-target="#delete-user-model-{{ $farmerGrantAid->id }}"
                                                        data-bs-original-title="Delete product">
                                                        <i
                                                            class="material-icons text-secondary position-relative text-lg">delete</i>
                                                    </a>

                                                    <div class="modal fade"
                                                        id="delete-user-model-{{ $farmerGrantAid->id }}" tabindex="-1"
                                                        role="dialog" aria-labelledby="exampleModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title font-weight-normal"
                                                                        id="exampleModalLabel">Hapus data
                                                                        {{ $farmerGrantAid->name }}?</h5>
                                                                    <button type="button" class="btn-close text-dark"
                                                                        data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form
                                                                        action="{{ route('farmer-grant-aids.destroy', ['farmer_grant_aid' => $farmerGrantAid]) }}"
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
        <script type="module">
            if (document.getElementById('grant-aids-index')) {
                const dataTableSearch = new simpleDatatables("#grant-aids-index", {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 25
                });
            };
        </script>
    @endpush
</x-page-template>
