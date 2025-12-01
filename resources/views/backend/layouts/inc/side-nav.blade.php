  <div class="main-sidebar sidebar-style-2">
      <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
              <a href="{{ route('admin.dashboard') }}">FOOD <span class=" text-warning">PARK</span></a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
              <a href="{{ route('admin.dashboard') }}">St</a>
          </div>
          <ul class="sidebar-menu">
              <li class="menu-header">Dashboard</li>
              <li class="">
                  <a class="nav-link" href="{{ route('admin.dashboard') }}">
                      <i class="fas fa-fire"></i><span>Dashboard</span>
                  </a>
              </li>
              <li class="">
                  <a class="nav-link" href="{{ route('admin.live.chat') }}">
                      <i class="fas fa-fire"></i><span>Live Chat</span>
                  </a>
              </li>

              <li class="menu-header">Starter</li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Manage Slider</span></a>
                  <ul class="dropdown-menu">
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.slider.index') }}">List Slider</a>
                      </li>
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.slider.create') }}">Add Slider</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Manage Services</span></a>
                  <ul class="dropdown-menu">
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.chooseus.index') }}">List
                              Services</a>
                      </li>
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.chooseus.create') }}">Add
                              Services</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Manage Team/Chef</span></a>
                  <ul class="dropdown-menu">
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.chef.index') }}">List
                              Team/Chef</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.chef.create') }}">Add
                              Team/Chef</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Manage Platform</span></a>
                  <ul class="dropdown-menu">
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.platform.index') }}">List
                              Platform</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.platform.create') }}">Add
                              Platform</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Counter Data</span></a>
                  <ul class="dropdown-menu">
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.counter.index') }}">List
                              Counter</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.counter.create') }}">Add
                              Counter</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Testimonial</span></a>
                  <ul class="dropdown-menu">
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.testimonial.index') }}">List
                              Testimonial</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.testimonial.create') }}">Add
                              Testimonial</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Advertisement</span></a>
                  <ul class="dropdown-menu">
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.advertisement.index') }}">List
                              Advertisement</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.advertisement.create') }}">Add
                              Advertisement</a>
                      </li>
                  </ul>
              </li>

              <li class="menu-header">Resturent</li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                      <span>Resturent Coupon</span></a>
                  <ul class="dropdown-menu">
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.coupon.index') }}">List
                              Coupon</a>
                      </li>
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.coupon.create') }}">Add
                              Coupon</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i
                          class="fas fa-columns"></i>
                      <span>Resturent Category</span></a>
                  <ul class="dropdown-menu">
                      <li><a class="nav-link text-capitalize"
                              href="{{ route('admin.resturent-category.index') }}">List
                              Category</a>
                      </li>
                      <li><a class="nav-link text-capitalize"
                              href="{{ route('admin.resturent-category.create') }}">Add
                              Category</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i
                          class="fas fa-columns"></i>
                      <span>Manage Product</span></a>
                  <ul class="dropdown-menu">
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.product.index') }}">Product
                              List</a>
                      </li>
                      <li><a class="nav-link text-capitalize" href="{{ route('admin.product.create') }}">Product
                              Add</a>
                      </li>
                  </ul>
              </li>
              <li class="dropdown">
                  <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i
                          class="fas fa-columns"></i>
                      <span>Manage Orders</span></a>
                  <ul class="dropdown-menu">
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.all.order') }}">All Orders</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.pending.order') }}">Pending
                              Orders</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.processing.order') }}">Processing
                              Orders</a>
                      </li>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.delivered.order') }}">Delivered
                              Orders</a>
                      <li>
                          <a class="nav-link text-capitalize" href="{{ route('admin.cancel.orders') }}">Cancel
                              Orders</a>
                      </li>

              </li>
          </ul>
          </li>
          <li class="menu-header">Blog</li>
          <li class="dropdown">
              <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                  <span>Blog Category</span></a>
              <ul class="dropdown-menu">
                  <li><a class="nav-link text-capitalize" href="{{ route('admin.blog-category.index') }}">List
                          Category</a>
                  </li>
                  <li>
                      <a class="nav-link text-capitalize" href="{{ route('admin.blog-category.create') }}">Add
                          Category</a>
                  </li>
              </ul>
          </li>
          <li class="dropdown">
              <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                  <span>Blog Post</span></a>
              <ul class="dropdown-menu">
                  <li><a class="nav-link text-capitalize" href="{{ route('admin.blog.index') }}">List
                          Blog-Post</a>
                  </li>
                  <li>
                      <a class="nav-link text-capitalize" href="{{ route('admin.blog.create') }}">Add
                          Blog-Post</a>
                  </li>
              </ul>
          </li>
          <li class="dropdown">
              <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                  <span>Blog Tag</span></a>
              <ul class="dropdown-menu">
                  <li><a class="nav-link text-capitalize" href="{{ route('admin.blog-tag.index') }}">List
                          Blog-Tag</a>
                  </li>
                  <li>
                      <a class="nav-link text-capitalize" href="{{ route('admin.blog-tag.create') }}">Add
                          Blog-Tag</a>
                  </li>
              </ul>
          </li>
          <li class="menu-header">settings</li>
          <li class="">
              <a class="nav-link" href="{{ route('admin.setting') }}">
                  <i class="fas fa-fire"></i><span>Settings</span>
              </a>
          </li>
          </ul>
      </aside>
  </div>
