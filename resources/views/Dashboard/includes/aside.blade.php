  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{auth('user')->user()->getImage()}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{auth('user')->user()->name}}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{url('dashboard')}}" class="nav-link {{request()->is('*/dashboard')? 'active':''}}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                {{ trans('admin.Dashboard') }}
              </p>
            </a>
          </li>

          {{-- menu-open --}}
          {{-- @if (auth('user')->user()->has_permission('read-users'))
            <li class="nav-item {{(request()->is('*/dashboard/users') || request()->is('*/dashboard/users/*') || request()->is('*/dashboard/roles') || request()->is('*/dashboard/roles/*'))? 'menu-open':''}}">
              <a href="#" class="nav-link">
                <i class="fas fa-user"></i>
                <p>
                  {{ trans('admin.Users Mangement') }}
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{url('dashboard/users')}}" class="nav-link {{(request()->is('*/dashboard/users') || request()->is('*/dashboard/users/*'))? 'active':''}}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>{{ trans('admin.Users') }}</p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="{{url('dashboard/roles')}}" class="nav-link {{(request()->is('*/dashboard/roles') || request()->is('*/dashboard/roles/*'))? 'active':''}}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>{{ trans('admin.Roles') }} </p>
                  </a>
                </li>
              </ul>
            </li>
          @endif --}}

          {{-- menu-open --}}
          <li class="nav-item {{(request()->is('*/dashboard/home') || request()->is('*/dashboard/home/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.Home') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/home/sliders')}}" class="nav-link {{(request()->is('*/dashboard/home/sliders') || request()->is('*/dashboard/home/sliders/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.sliders') }}</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/home/informations/edit')}}" class="nav-link {{(request()->is('*/dashboard/home/informations/edit') || request()->is('*/dashboard/home/informations/edit/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.informations') }}</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/home/news')}}" class="nav-link {{(request()->is('*/dashboard/home/news') || request()->is('*/dashboard/home/news/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.news') }}</p>
                </a>
              </li>

              {{-- <li class="nav-item">
                <a href="{{url('dashboard/home/videos')}}" class="nav-link {{(request()->is('*/dashboard/home/videos') || request()->is('*/dashboard/home/videos/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.videos') }}</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/home/says')}}" class="nav-link {{(request()->is('*/dashboard/home/says') || request()->is('*/dashboard/home/says/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.says') }}</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/home/our-services')}}" class="nav-link {{(request()->is('*/dashboard/home/our-services') || request()->is('*/dashboard/home/our-services/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.our-services') }}</p>
                </a>
              </li> --}}

              <li class="nav-item">
                <a href="{{url('dashboard/home/our-partners')}}" class="nav-link {{(request()->is('*/dashboard/home/our-partners') || request()->is('*/dashboard/home/our-services/*'))? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.our_parnters') }}</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item {{(request()->is('*/dashboard/about/edit') || request()->is('*/dashboard/about/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.about') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/about/edit')}}" class="nav-link {{request()->is('*/dashboard/about/edit') ||  request()->is('*/dashboard/about/edit/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.our_about') }}</p>
                </a>
              </li>

              {{-- <li class="nav-item">
                <a href="{{url('dashboard/about/institutionalists')}}" class="nav-link {{request()->is('*/dashboard/about/institutionalists') ||  request()->is('*/dashboard/about/institutionalists/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.institutionalists') }}</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/about/administrativeStructures')}}" class="nav-link {{request()->is('*/dashboard/about/administrativeStructures') ||  request()->is('*/dashboard/about/administrativeStructures/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.administrativeStructures') }}</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="{{url('dashboard/about/managers')}}" class="nav-link {{request()->is('*/dashboard/about/managers') ||  request()->is('*/dashboard/about/managers/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ trans('admin.managers') }}</p>
                </a>
              </li> --}}
              
            </ul>
          </li>

          <li class="nav-item {{(request()->is('*/dashboard/governances') || request()->is('*/dashboard/governances/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.governances') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/governances')}}" class="nav-link {{request()->is('*/dashboard/governances') ||  request()->is('*/dashboard/governances/create') ||  request()->is('*/dashboard/governances/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.governances') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/governances/files')}}" class="nav-link {{request()->is('*/dashboard/governances/files') ||  request()->is('*/dashboard/governances/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>
            </ul>
          </li>


          <li class="nav-item {{(request()->is('*/dashboard/projects') || request()->is('*/dashboard/projects/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.projects') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/projects')}}" class="nav-link {{request()->is('*/dashboard/projects') ||  request()->is('*/dashboard/projects/create') ||  request()->is('*/dashboard/projects/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.projects') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/projects/files')}}" class="nav-link {{request()->is('*/dashboard/projects/files') ||  request()->is('*/dashboard/projects/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>
            </ul>
          </li>
{{-- 
          <li class="nav-item {{(request()->is('*/dashboard/evidences') || request()->is('*/dashboard/evidences/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.evidences') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/evidences')}}" class="nav-link {{request()->is('*/dashboard/evidences') ||  request()->is('*/dashboard/evidences/create') ||  request()->is('*/dashboard/evidences/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.evidences') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/evidences/files')}}" class="nav-link {{request()->is('*/dashboard/evidences/files') ||  request()->is('*/dashboard/evidences/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>
            </ul>
          </li> --}}

          <li class="nav-item {{(request()->is('*/dashboard/electronic-services') || request()->is('*/dashboard/electronic-services/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.electronicServices') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/electronic-services')}}" class="nav-link {{request()->is('*/dashboard/electronic-services') ||  request()->is('*/dashboard/electronic-services/create') ||  request()->is('*/dashboard/electronic-services/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.electronicServices') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/electronic-services/files')}}" class="nav-link {{request()->is('*/dashboard/electronic-services/files') ||  request()->is('*/dashboard/electronic-services/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/electronic-services/job')}}" class="nav-link {{request()->is('*/dashboard/electronic-services/job') ||  request()->is('*/dashboard/electronic-services/job/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.jobApply') }}
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('dashboard/electronic-services/surveys')}}" class="nav-link {{request()->is('*/dashboard/electronic-services/surveys') ||  request()->is('*/dashboard/electronic-services/surveys/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.Poll') }}
                  </p>
                </a>
              </li>

            </ul>
          </li>

          {{-- <li class="nav-item {{(request()->is('*/dashboard/volunteers') || request()->is('*/dashboard/volunteers/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.volunteers') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/volunteers')}}" class="nav-link {{request()->is('*/dashboard/volunteers') ||  request()->is('*/dashboard/volunteers/create') ||  request()->is('*/dashboard/volunteers/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.volunteers') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/volunteers/files')}}" class="nav-link {{request()->is('*/dashboard/volunteers/files') ||  request()->is('*/dashboard/volunteers/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>
            </ul>
          </li> --}}

          <li class="nav-item {{(request()->is('*/dashboard/episodeGuides') || request()->is('*/dashboard/episodeGuides/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.volunteers') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/episodeGuides')}}" class="nav-link {{request()->is('*/dashboard/episodeGuides') ||  request()->is('*/dashboard/episodeGuides/create') ||  request()->is('*/dashboard/episodeGuides/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.volunteers') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/episodeGuides/files')}}" class="nav-link {{request()->is('*/dashboard/episodeGuides/files') ||  request()->is('*/dashboard/episodeGuides/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>
            </ul>
          </li>

          {{-- <li class="nav-item {{(request()->is('*/dashboard/offices') || request()->is('*/dashboard/offices/*'))? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="fas fa-user"></i>
              <p>
                {{ trans('admin.offices') }}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('dashboard/offices')}}" class="nav-link {{request()->is('*/dashboard/offices') ||  request()->is('*/dashboard/offices/create') ||  request()->is('*/dashboard/offices/edit')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.offices') }}
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('dashboard/offices/files')}}" class="nav-link {{request()->is('*/dashboard/offices/files') ||  request()->is('*/dashboard/offices/files/*')? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    {{ trans('admin.files') }}
                  </p>
                </a>
              </li>
            </ul>
          </li> --}}

          <li class="nav-item">
            <a href="{{url('dashboard/files')}}" class="nav-link {{request()->is('*/dashboard/files') ||  request()->is('*/dashboard/files/*')? 'active':''}}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                {{ trans('admin.files') }}
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{url('dashboard/contacts')}}" class="nav-link {{request()->is('*/dashboard/contacts') ||  request()->is('*/dashboard/contacts/*')? 'active':''}}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                {{ trans('admin.contacts') }}
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{url('dashboard/langs/edit')}}" class="nav-link {{request()->is('*/dashboard/langs/edit')? 'active':''}}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                {{ trans('admin.langs') }}
              </p>
            </a>
          </li>
          
          {{-- @if (auth('user')->user()->has_permission('read-settings'))
            <li class="nav-item">
              <a href="{{url('dashboard/settings/edit')}}" class="nav-link {{request()->is('*/dashboard/settings/edit')? 'active':''}}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  {{ trans('admin.Settings') }}
                </p>
              </a>
            </li>
          @endif --}}
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>