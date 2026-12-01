<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @if (session('success'))
    <meta name="success-message" content="{{ session('success') }}">
  @endif
  @if (session('error'))
    <meta name="error-message" content="{{ session('error') }}">
  @endif
  <title>DiagnoComp - Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="/assets/css/style2.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @stack('style')
</head>

<body>
  <div class="dashboard-container">
    <div class="row g-0">
      <!-- Sidebar -->
      <div class="col-lg-2 col-sm-12 sidebar fixed-top">
        <div class="sidebar-header">
          <h5><i class="fas fa-laptop-medical me-2"></i>Diagno<span class="red-accent">Comp</span></h5>
        </div>
        <ul class="sidebar-menu">
          <li>
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}"><i
                class="fas fa-tachometer-alt"></i> Dashboard</a>
          </li>
          <li>
            <a href="{{ url('/diagnosa') }}" class="{{ request()->is('diagnosa*') ? 'active' : '' }}"><i
                class="fas fa-stethoscope"></i> Diagnosa</a>
          </li>
          <li>
            <a href="{{ url('/gejala') }}" class="{{ request()->is('gejala*') ? 'active' : '' }}"><i
                class="fas fa-database"></i> Daftar Gejala</a>
          </li>
          <li>
            <a href="{{ url('/rule') }}" class="{{ request()->is('rule*') ? 'active' : '' }}"><i
                class="fas fa-code-branch"></i> Daftar Rule</a>
          </li>
        </ul>
      </div>
      <div class="col-lg-2 col-sm-12"></div>
      <!-- Main Content -->
      <div class="col-lg-10 main-content">
        <!-- Navbar -->
        <nav class="navbar-dashboard">
          <div class="container-fluid">
            <div class="d-flex justify-content-between w-100">
              <div>
                <h4 class="mb-0">Dashboard</h4>
              </div>
              <div class="d-flex align-items-center user-menu">
                <div class="dropdown">
                  <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center"
                    type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                    style="color: var(--dark-gray);">
                    <div class="me-3 text-end d-none d-md-block">
                      <span>Halo, <strong id="userDisplayName"> {{ auth()->user()->nama }}</strong></span>
                    </div>
                    <div class="position-relative">
                      <div
                        class="user-avatar bg-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="fas fa-user-shield text-white"></i>
                      </div>
                      <span
                        class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle"
                        style="width: 10px; height: 10px;"></span>
                    </div>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                    <li>
                      <div class="dropdown-header">
                        <div class="d-flex align-items-center">
                          <div
                            class="user-avatar bg-primary rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">
                            <i class="fas fa-user-shield text-white"></i>
                          </div>
                          <div class="ms-2">
                            <div class="fw-bold" id="dropdownUserName"> {{ auth()->user()->username }}</div>
                            <small class="text-muted"> {{ auth()->user()->role }}</small>
                          </div>
                        </div>
                      </div>
                    </li>
                    <li>
                      <form method="POST" action="{{ url('/logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100"><i
                            class="fas fa-sign-out-alt me-2"></i>Keluar</button>
                      </form>
                    </li>
                  </ul>
                </div>
              </div>

            </div>

          </div>
        </nav>


        @yield('content')

      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script src="/assets/js/script2.js"></script>
  <script src="/assets/js/alert.js"></script>
  @stack('script')
</body>

</html>
