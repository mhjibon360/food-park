  <div class="navbar-bg"></div>
  <nav class="navbar navbar-expand-lg main-navbar">
      <form class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
              <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
              <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i
                          class="fas fa-search"></i></a></li>
          </ul>
          <div class="search-element">
              <a href="{{ route('home.index') }}" target="_blank"
                  class="btn text-warning rounded-2 bg-dark py-2 px-3"><i class="fas fa-globe"></i> &nbsp;&nbsp;visit
                  store</a>
          </div>
      </form>
      <ul class="navbar-nav navbar-right">
          <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown"
                  class="nav-link nav-link-lg message-toggle beep"><i class="far fa-envelope"></i></a>
              <div class="dropdown-menu dropdown-list dropdown-menu-right">
                  <div class="dropdown-header">Messages
                      <div class="float-right">
                          <a href="#">Mark All As Read</a>
                      </div>
                  </div>
                  <div class="dropdown-list-content dropdown-list-message">
                      <a href="#" class="dropdown-item dropdown-item-unread">
                          <div class="dropdown-item-avatar">
                              <img alt="image" src="{{ asset('backend') }}/assets/img/avatar/avatar-1.png"
                                  class="rounded-circle">
                              <div class="is-online"></div>
                          </div>
                          <div class="dropdown-item-desc">
                              <b>Kusnaedi</b>
                              <p>Hello, Bro!</p>
                              <div class="time">10 Hours Ago</div>
                          </div>
                      </a>
                  </div>
                  <div class="dropdown-footer text-center">
                      <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                  </div>
              </div>
          </li>
          <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown"
                  class="nav-link notification-toggle nav-link-lg beep"><i class="far fa-bell"></i></a>
              <div class="dropdown-menu dropdown-list dropdown-menu-right">
                  <div class="dropdown-header">Notifications
                      <div class="float-right">
                          <a href="#">Mark All As Read</a>
                      </div>
                  </div>
                  @php
                      $notifications = App\Models\Notification::latest()->limit(10)->get();
                  @endphp
                  <div class="dropdown-list-content dropdown-list-icons notification_holder" id="notification_holder">
                      @foreach ($notifications as $notification)
                          <a href="#" class="dropdown-item dropdown-item-unread">
                              <div class="dropdown-item-icon bg-primary text-white">
                                  <i class="fas fa-code"></i>
                              </div>
                              <div class="dropdown-item-desc">
                                  {{ $notification->invoice_id }} - {{ $notification->message }}
                                  <div class="time text-primary">{{ $notification->created_at->diffForHumans() }}</div>
                              </div>
                          </a>
                      @endforeach
                  </div>
                  <div class="dropdown-footer text-center">
                      <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                  </div>
              </div>
          </li>
          <li class="dropdown"><a href="#" data-toggle="dropdown"
                  class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                  <img alt="image"
                      src="{{ isset(Auth::user()->photo) ? asset(Auth::user()->photo) : Avatar::create(Auth::user()->name)->toBase64() }}"
                      class="rounded-circle mr-1">
                  <div class="d-sm-none d-lg-inline-block">Hi, {{ Auth::user()->name }}
                  </div>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                  <div class="dropdown-title">{{ Auth::user()->username }}</div>
                  <a href="{{ route('admin.profile.edit') }}" class="dropdown-item has-icon">
                      <i class="far fa-user"></i> Profile
                  </a>
                  <a href="{{ route('admin.password.edit') }}" class="dropdown-item has-icon">
                      <i class="fas fa-key"></i> Password
                  </a>
                  <a href="features-settings.html" class="dropdown-item has-icon">
                      <i class="fas fa-cog"></i> Settings
                  </a>
                  <div class="dropdown-divider"></div>
                  <form action="{{ route('admin.logout') }}" method="post">
                      @csrf
                      @method('POST')
                      <a href="{{ route('admin.logout') }}"
                          onclick="event.preventDefault();this.closest('form').submit();"
                          class="dropdown-item has-icon text-danger">
                          <i class="fas fa-sign-out-alt"></i> Logout
                      </a>
                  </form>
              </div>
          </li>
      </ul>
  </nav>
