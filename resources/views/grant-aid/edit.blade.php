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
                        <h5>Perbarui Bantuan</h5>
                    </div>

                    <div class="card-body pt-0">
                        <form action="{{ route('grant-aids.update', ['grant_aid' => $grantAid]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12 col-sm-4 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Nama Bantuan</label>
                                        <input type="text" name="name" class="form-control" placeholder="Alec" value="{{ old('name', $grantAid->name) }}">
                                    </div>
                                    @error('name')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-4 mb-3">
                                    <div class="input-group input-group-static">
                                        <label>Keterangan</label>
                                        <input type="text" name="keterangan" class="form-control" value="{{ old('number', $grantAid->keterangan) }}">
                                    </div>
                                    @error('keterangan')
                                        <p class="text-danger inputerror">{{ $message }} </p>
                                    @enderror
                                </div>
                            <div>

                            <button class="btn btn-primary" type="submit">Perbarui</button>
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
    <script>
        if (document.querySelector('.datepicker')) {
            flatpickr('.datepicker', {
                allowInput: true
            });
        }
    </script>
    @endpush
</x-page-template>
