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
                        <h5>Profil</h5>
                    </div>

                    <div class="card-body pt-0">
                        <form action="{{ route('user-profile-information.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Nama</label>
                                        <input type="text" name="name" class="form-control" placeholder="Alec" value="{{ Auth::user()->name }}">
                                    </div>
                                    @error('name', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>E-Mail</label>
                                        <input type="email" name="email" class="form-control" placeholder="Thompson" value="{{ Auth::user()->email }}">
                                    </div>
                                    @error('email', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>No Telpon</label>
                                        <input type="text" name="phone_number" class="form-control" placeholder="Thompson" value="{{ Auth::user()->phone_number }}">
                                    </div>
                                    @error('phone_number', 'updateProfileInformation')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                            <button class="btn btn-primary" type="submit">Perbarui</button>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Perbarui Password</h5>
                    </div>

                    <div class="card-body pt-0">
                        <form action="{{ route('user-password.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Password</label>
                                        <input type="password" name="current_password" class="form-control" placeholder="****">
                                    </div>
                                    @error('current_password', 'updatePassword')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Password Baru</label>
                                        <input type="password" name="password" class="form-control" placeholder="****">
                                    </div>
                                    @error('password', 'updatePassword')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="****">
                                    </div>
                                    @error('password_confirmation', 'updatePassword')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>
                            </div>

                            <button class="btn btn-primary" type="submit">Perbarui</button>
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
