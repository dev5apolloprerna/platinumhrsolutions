<?php 
$role = auth()->user()->role_id;

$loginUser = auth()->user();
$userId=auth()->user()->id;
$user_role_id=session()->get('user_role_id');
?>
<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu"></span></li>
                    @if($role == '1' && ($role != 2 && $user_role_id != 2) )
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('home')) {{ 'active' }} @endif"
                                    href="{{ route('home') }}">
                                    <i class="mdi mdi-speedometer"></i>
                                    <span data-key="t-dashboards">Dashboards</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#sidebarMore" data-bs-toggle="collapse" role="button"
                                    aria-expanded="true" aria-controls="sidebarMore">
                                    <i class="fa fa-list text-white"></i>Master Entry </a>
                                <div class="menu-dropdown collapse show" id="sidebarMore" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('education.index')) {{ 'active' }} @endif"
                                                href="{{ route('education.index') }}">
                                                <i class="fas fa-book-open"></i>
                                                <span data-key="t-dashboards">Education</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('experience.index')) {{ 'active' }} @endif"
                                                href="{{ route('experience.index') }}">
                                                <i class="fa fa-briefcase"></i>
                                                <span data-key="t-dashboards">Experience</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('salary_range.index')) {{ 'active' }} @endif"
                                                href="{{ route('salary_range.index') }}">
                                                <i class="fa fa-inr"></i>
                                                <span data-key="t-dashboards">Salary range</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('industry.index')) {{ 'active' }} @endif"
                                                href="{{ route('industry.index') }}">
                                                <i class="fas fa-building"></i>
                                                <span data-key="t-dashboards">Industry</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('function.index')) {{ 'active' }} @endif"
                                                href="{{ route('function.index') }}">
                                                <i class="fa-solid fa-tasks"></i>
                                                <span data-key="t-dashboards">Function</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('city.index')) {{ 'active' }} @endif"
                                                href="{{ route('city.index') }}">
                                                <i class="fa-solid fa-city"></i>
                                                <span data-key="t-dashboards">City</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('state.index')) {{ 'active' }} @endif"
                                                href="{{ route('state.index') }}">
                                                <i class="fa-solid fa-building"></i>
                                                <span data-key="t-dashboards">State</span>
                                            </a>
                                        </li> 
                                        <li class="nav-item">
                                            <a class="nav-link menu-link @if (request()->routeIs('service.index')) {{ 'active' }} @endif"
                                                href="{{ route('service.index') }}">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                                <span data-key="t-dashboards">Service</span>
                                            </a>
                                        </li> 
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('jobs.index')) {{ 'active' }} @endif"
                                    href="{{ route('jobs.index') }}">
                                    <i class="fa-solid fa fa-briefcase"></i>
                                    <span data-key="t-dashboards">Jobs</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('jobs.searchcandidate')) {{ 'active' }} @endif"
                                    href="{{ route('jobs.searchcandidate') }}">
                                    <i class="fas fa-tasks"></i>
                                    <span data-key="t-dashboards">Search Candidate</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('user.index')) {{ 'active' }} @endif"
                                    href="{{ route('user.index') }}">
                                    <i class="fa-solid fa fa-user"></i>
                                    <span data-key="t-dashboards">User</span>
                                </a>
                            </li>
                          
                            
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('Inquiry.index')) {{ 'active' }} @endif"
                                    href="{{ route('Inquiry.index') }}">
                                    <i class="fa-solid fa-circle-question"></i>
                                    <span data-key="t-dashboards">Inquiry</span>
                                </a>
                            </li>
                            
                            
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('pages.index')) {{ 'active' }} @endif"
                                    href="{{ route('pages.index') }}">
                                    <i class="fa-solid fa fa-file"></i>
                                    <span data-key="t-dashboards">Pages</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->routeIs('company.index')) {{ 'active' }} @endif"
                                    href="{{ route('company.index') }}">
                                    <i class="fa-solid fa fa-building"></i>
                                    <span data-key="t-dashboards">Trusted Company</span>
                                </a>
                            </li>
                     @endif
            @if($user_role_id == '2' && ($role != 1 && $user_role_id != 1))
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->routeIs('userhome')) {{ 'active' }} @endif"
                        href="{{ route('userhome') }}">
                        <i class="mdi mdi-speedometer"></i>
                        <span data-key="t-dashboards">Dashboards</span>
                    </a>
                </li>
                  <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->routeIs('user-job.index')) {{ 'active' }} @endif"
                        href="{{ route('user-job.index') }}">
                        <i class="fas fa-briefcase"></i>
                        <span data-key="t-dashboards">Jobs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->routeIs('applied-job.index')) {{ 'active' }} @endif"
                        href="{{ route('applied-job.index') }}">
                        <i class="fas fa-tasks"></i>
                        <span data-key="t-dashboards">Applied Jobs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->routeIs('bucket.bucketList')) {{ 'active' }} @endif"
                        href="{{ route('bucket.bucketList') }}">
                        <i class="fas fa-bucket"></i>
                        <span data-key="t-dashboards">Bucket</span>
                    </a>
                </li>
                @endif

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>