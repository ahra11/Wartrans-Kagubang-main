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
                                    <h5 class="mb-0">Pegawai</h5>
                                    <p class="text-sm mb-0">
                                        Daftar Pegawai
                                    </p>
                                </div>
                                <div class="ms-auto my-auto mt-lg-0 mt-4">
                                    <div class="ms-auto my-auto">
                                        <a href="{{ route('users.create') }}" class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; Tambah Pegawai</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" id="users-index">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">NIP</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">E-Mail</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No Telpon</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>

                                                <td>
                                                    <span class="badge badge-dot me-4">
                                                        <span class="text-dark text-xs">{{ $user->name }}</span>
                                                    </span>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $user->nip }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $user->email }}</span>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2 text-xs">{{ $user->phone_number }}</span>
                                                    </div>
                                                </td>

                                                <td class="text-sm">
                                                    <a href="{{ route('users.edit', ['user' => $user]) }}" class="me-3" data-bs-toggle="tooltip" data-bs-original-title="Perbarui {{ $user->name }}">
                                                        <i class="material-icons text-secondary position-relative text-lg">drive_file_rename_outline</i>
                                                    </a>

                                                    <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#delete-user-model-{{ $user->id }}" data-bs-original-title="Delete product">
                                                        <i class="material-icons text-secondary position-relative text-lg">delete</i>
                                                    </a>
                                                    
                                                    <div class="modal fade" id="delete-user-model-{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Hapus data {{ $user->name }}?</h5>
                                                                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form action="{{ route('users.destroy', ['user' => $user]) }}" method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn bg-gradient-primary">Hapus</button>
                                                                    </form>
                                                                    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Batal</button>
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
        if (document.getElementById('users-index')) {
            const dataTableSearch = new simpleDatatables("#users-index", {
                searchable: true,
                fixedHeight: false,
                perPage: 25
            });
        };
    </script>
    @endpush
</x-page-template>
