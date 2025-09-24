      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
<<<<<<< HEAD
        <div class="text-center bg-white navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo text-dark" href="{{ route('beranda') }}">SIBUDE</a>
          <a class="navbar-brand brand-logo-mini  text-dark"  style="font-size: 10px !important" href="{{ route('beranda') }}">SIBUDE</a>
=======
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo text-success" href="{{ route('beranda') }}">SIBUDE</a>
          <a class="navbar-brand brand-logo-mini text-success"  style="font-size: 10px !important" href="{{ route('beranda') }}">SIBUDE</a>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>

          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <div class="nav-profile-img">
                  <img src="{{url('public/default.png')}}" alt="image">
                </div>
                <div class="nav-profile-text">
                  <p class="mb-1 text-black">{{ Auth::user()->name }}</p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown dropdown-menu-right p-0 border-0 font-size-sm" aria-labelledby="profileDropdown" data-x-placement="bottom-end">
                <div class="p-3 text-center bg-primary">
                  <img class="img-avatar img-avatar48 img-avatar-thumb" src="{{ url('public/default.png') }}" alt="">
                </div>
                <div class="p-2">
                  {{-- <h5 class="dropdown-header text-uppercase pl-2 text-dark">User Options</h5> --}}
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item py-1 d-flex align-items-center justify-content-between" type="submit">
                      <span>Log Out</span>
                      <i class="mdi mdi-logout ml-1"></i>
                    </button>
                  </form>
                    <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="{{ route('profile.index') }}">Profil  <i class="mdi mdi-account ml-1"></i></a>
                    </div>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
