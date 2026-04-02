@props(['activePage', 'activeItem', 'activeSubitem'])
<aside
    class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3   bg-gradient-dark"
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none"aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex align-items-center text-wrap" href="#">
            <span class="ms-2 font-weight-bold text-white">Portal Publik- Aplikasi Wartans Kagubang</span>
        </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item mb-2 mt-0">
                <a data-bs-toggle="collapse" href="#ProfileNav" class="nav-link text-white" aria-controls="ProfileNav"
                    role="button" aria-expanded="false">
                    <i class="material-icons-round opacity-10">manage_accounts</i>
                    <span class="nav-link-text ms-2 ps-1">{{ auth()->user()->name }}</span>
                </a>
                <div class="collapse" id="ProfileNav" style="">
                    <ul class="nav ">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('users.profile.index') }}">
                                <span class="sidenav-mini-icon material-icons">settings</span>
                                <span class="sidenav-normal  ms-3  ps-1"> Pengaturan </span>
                            </a>
                        </li>
                        <form method="POST" action="{{ route('logout') }}" class="d-none" id="logout-form">
                            @csrf
                        </form>
                        <li class="nav-item">
                            <a class="nav-link text-white " href="#"
                                onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                <span class="sidenav-mini-icon"> L </span>
                                <span class="sidenav-normal  ms-3  ps-1"> Logout </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <hr class="horizontal light mt-0">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.index') }}">
                        <i class="material-icons-round opacity-10">dashboard</i>
                        <span class="nav-link-text ms-2 ps-1">Dashboard</span>
                    </a>
                </li>

            @role('admin')
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#dashboardsExamples" class="nav-link text-white" aria-controls="dashboardsExamples" role="button" aria-expanded="false">
                        <i class="material-icons-round opacity-10">person</i>
                        <span class="nav-link-text ms-2 ps-1">Pegawai</span>
                    </a>

                    <div class="collapse" id="dashboardsExamples">
                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('users.create') }}">
                                    <span class="sidenav-mini-icon"> + </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Tambah </span>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('users.index') }}">
                                    <span class="sidenav-mini-icon"> - </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Daftar </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endrole

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#transmigration-population" class="nav-link text-white" aria-controls="transmigration-population" role="button" aria-expanded="false">
                    <i class="material-icons-round opacity-10">groups</i>
                    <span class="nav-link-text ms-2 ps-1">Penduduk Trans</span>
                </a>

                <div class="collapse" id="transmigration-population">
                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('farmers.create') }}">
                                    <span class="sidenav-mini-icon"> + </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Tambah </span>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('farmers.index') }}">
                                    <span class="sidenav-mini-icon"> - </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Daftar </span>
                                </a>
                            </li>
                        </ul>
                    </div>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#grant-aid" class="nav-link text-white" aria-controls="transmigration-population" role="button" aria-expanded="false">
                    <i class="material-icons-round opacity-10">card_giftcard</i>
                    <span class="nav-link-text ms-2 ps-1">Pemberian Bantuan</span>
                </a>

                <div class="collapse" id="grant-aid">
                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('farmer-grant-aids.create') }}">
                                    <span class="sidenav-mini-icon"> + </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Tambah </span>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('farmer-grant-aids.index') }}">
                                    <span class="sidenav-mini-icon"> - </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Daftar </span>
                                </a>
                            </li>
                        </ul>
                    </div>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#rekap" class="nav-link text-white" aria-controls="rekap" role="button" aria-expanded="false">
                <i class="material-icons-round opacity-10">summarize</i>
                <span class="nav-link-text ms-2 ps-1">Rekap</span>
                </a>

                <div class="collapse" id="rekap">
                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('farmer-grant-aids.rekap') }}">
                                    <span class="sidenav-mini-icon"> - </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Bantuan </span>
                                </a>
                            </li>
                        </ul>
                    </div>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#data-master" class="nav-link text-white" aria-controls="data-master" role="button" aria-expanded="false">
                    <i class="material-icons-round opacity-10">folder</i>
                    <span class="nav-link-text ms-2 ps-1">Data Master</span>
                </a>

                <div class="collapse" id="data-master">
                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('farmer-groups.index') }}">
                                    <span class="sidenav-mini-icon"> - </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Kelompok Tani </span>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav ">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('grant-aids.index') }}">
                                    <span class="sidenav-mini-icon"> - </span>
                                    <span class="sidenav-normal  ms-2  ps-1"> Jenis Bantuan </span>
                                </a>
                            </li>
                        </ul>
                    </div>
            </li>
        </ul>
    </div>
</aside>
