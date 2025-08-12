<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <h4 class="logo-text">Lara Soft BD</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('dashboard') }}" class="">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>

        @can('product-menu')
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bx bx-category"></i></div>
                    <div class="menu-title">Product</div>
                </a>
                <ul>
                    @can('product-list')
                        <li>
                            <a href="{{ route('products.index') }}"><i class='bx bx-radio-circle'></i>All Product</a>
                        </li>
                    @endcan

                    @can('product-create')
                        <li>
                            <a href="{{ route('products.create') }}"><i class='bx bx-radio-circle'></i>Create Product</a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan

        @can('role-menu')
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class='bx bx-cart'></i>
                    </div>
                    <div class="menu-title">Role and Permission</div>
                </a>
                <ul>
                    @can('role-list')
                        <li>
                            <a href="{{ route('roles.index') }}"><i class='bx bx-radio-circle'></i>All Roles</a>
                        </li>
                    @endcan
                    @can('role-create')
                        <li>
                            <a href="{{ route('roles.create') }}"><i class='bx bx-radio-circle'></i>Create Role</a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan

        @can('user-menu')
            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class="bx bx-user-circle"></i>
                    </div>
                    <div class="menu-title">Users</div>
                </a>
                <ul>

                    @can('user-list')
                        <li>
                            <a href="{{ route('users.index') }}"><i class='bx bx-radio-circle'></i>All Users</a>
                        </li>
                    @endcan

                    @can('user-create')
                        <li>
                            <a href="{{ route('users.create') }}"><i class='bx bx-radio-circle'></i>Create User</a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endcan
        @can('activity-log')
            <li>
            <a href="{{ route('activity-log.index') }}" class="">
                <div class="parent-icon"><i class="fas fa-history"></i>
</i>
                </div>
                <div class="menu-title">Activity Log</div>
            </a>
        </li>
        @endcan


    </ul>
    <!--end navigation-->
</div>
