<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="description"
        content="Professional roofing services in North Carolina, offering top-quality roof repair, service, and maintenance for commercial properties.">

    <meta name="description"
        content="Onesquare Roofing LLC Serving Charlotte, Raleigh, Greensboro, Durham, Winston-Salem, and surrounding areas. Choose us for reliable roofing maintenance. Over 2000 installs completed.">
    <!-- Keywoard -->
    <meta name="keywords"
        content="roofing, roof repair, roof installation, roof maintenance, commercial roofing, commercial roofs, roofs for commercial buildings, North Carolina roofing, residential roofing, commercial roofing, roofing services, licensed roofers, roofing contractors, roof maintenance, insured roofers, ">
    <!-- Geo location  -->
    <meta name="geo.region" content="US-NC" />
    <meta name="geo.placename" content="Charlotte" />
    <meta name="geo.position" content="35.2271;-80.8431" />
    <meta name="ICBM" content="35.2271, -80.8431" />

    <meta name="geo.region" content="US-NC" />
    <meta name="geo.placename" content="Raleigh" />
    <meta name="geo.position" content="35.7796;-78.6382" />
    <meta name="ICBM" content="35.7796, -78.6382" />

    <meta name="geo.region" content="US-NC" />
    <meta name="geo.placename" content="Greensboro" />
    <meta name="geo.position" content="36.0726;-79.7920" />
    <meta name="ICBM" content="36.0726, -79.7920" />

    <meta name="geo.region" content="US-SC" />
    <meta name="geo.placename" content="Columbia" />
    <meta name="geo.position" content="34.0007;-81.0348" />
    <meta name="ICBM" content="34.0007, -81.0348" />

    <meta name="author" content="Reliable Roofing Co.">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="geo.region" content="US-NC">
    <meta name="geo.placename" content="Raleigh">
    <meta name="geo.position" content="35.779590;-78.638179">
    <meta name="ICBM" content="35.779590, -78.638179">
    <!-- End Geo location  -->

    <!-- HTML Meta Tags -->
    {{-- <title>{{ $title}}OneSquare Roofing</title> --}}
    <title>@yield('title') OneSquareRoof LLC</title>
    <meta name="description" content="Onesquare Roofing LLC specializes in tpo, epdm, flat roof. With 15
years of experience, we offer roof maintenance and fixing damaging roofs.">

    <!-- Open Graph Meta Tags -->
    <meta property="og:url" content="http://www.onesquareroof.com/about_us.html">
    <meta property="og:type" content="website">
    <meta property="og:title" content="OneSquare Roofing">
    <meta property="og:description" content="Onesquare Roofing LLC specializes in tpo, epdm, flat roof. With 15
years of experience, we offer roof maintenance and fixing damaging roofs.">
    <meta property="og:image" content="http://www.onesquareroof.com/assets/images/roofOP.png">
    <meta property="og:image:width" content="5054">
    <meta property="og:image:height" content="3366">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="onesquareroof.com">
    <meta property="twitter:url" content="http://www.onesquareroof.com/about_us.html">
    <meta name="twitter:title" content="OneSquare Roofing">
    <meta name="twitter:description" content="Onesquare Roofing LLC specializes in tpo, epdm, flat roof. With 15
years of experience, we offer roof maintenance and fixing damaging roofs.">
    <meta name="twitter:image" content="http://www.onesquareroof.com/assets/images/roofOP.png">

    <!-- Meta Tags Generated via https://opengraph.dev -->

    <!-- favicon  -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon//apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon//favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon//favicon-16x16.png">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">


    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <!-- Custom fonts for this template-->
    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="css/fontawesome.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
        
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
 
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="{{ asset('css/styles.css')}}" rel="stylesheet" />
    {{-- <link href="{{ asset('css/style.min.css')}}" rel="stylesheet" /> --}}

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
 <ul class="navbar-nav bg-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('home')}}">
        <div  >
                 <img class="mobile_logo d-md-none" src="assets/logo/OSR_logo_white.png" alt="OneSquare roofing logo" title="OneSquare Roofing Logo" style="width:100%; height:auto;">
         </div>
        <div class="sidebar-brand-text mx-3">{{ Auth::user()->name }} </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->


    <!-- Focus -->
    <div class="py-2 text-uppercase">
        <ul style="font-size: 12px;">
            <li class="focus-item nav-item">
                <a class="nav-link {{ request()->is('table') ? 'active' : '' }}" href="{{ route('table') }}">
                    <span>Work Table</span></a>
            </li>
            <li class="focus-item nav-item  ">
                 <a class="nav-link {{ request()->is('create') ? 'active' : '' }}" href="{{ route('create') }}"> 
                    <span>Create Work</span></a>
            </li>
      
        </ul>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Heading -->
    <div class="sidebar-heading">
        Business Files
    </div>

    <!-- Nav Item - Pages Depository Menu -->

    <ul style="font-size: 12px;">
        <br>
        <br>
        <li class="focus-item nav-item  ">
            <a target="blank" class="" href="{{asset('assets/business_files/OSR_W9_edit.pdf')}}" style="text-decoration: none; color:white; "> 
               <span>OSR W9</span></a>
       </li>
       <li class="focus-item nav-item  ">
        <a target="blank" class="" href="{{asset('assets/business_files/OSR_EIN.pdf')}}"  style="text-decoration: none; color:white;"> 
           <span>OSR EIN</span></a>
        </li>
        <li class="focus-item nav-item  ">
            <a target="blank" class="" href="{{asset('assets/business_files/OSR_SS.pdf')}}"  style="text-decoration: none; color:white;">  
               <span>OSR Secretary of State</span></a>
       </li>
       <li class="focus-item nav-item  ">
        <a target="blank" class="" href="{{asset('assets/business_files/gaslamp_insurance.jpeg')}}"  style="text-decoration: none; color:white;">  
           <span>OSR Insurance</span></a>
   </li>
    </ul>
 


    <!-- Nav Item - Category Collapse Menu -->
    {{-- <li class="nav-item">
       <a class="nav-link collapsible" href="#" data-toggle="collapse" data-target="#colla pseTwo"
           aria-expanded="true" aria-controls="collapseTwo">
           <i class="fas fa-fw fa-cog"></i>
           <span>Category</span>
       </a>
       <div id="collapseTwo" class="content bg-primary" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
 
       </div>
   </li>
   <li class="nav-item">
    <a class="nav-link collapsible" href="#" data-toggle="collapse" data-target="#colla pseTwo"
        aria-expanded="true" aria-controls="collapseTwo">
        <i class="fas fa-fw fa-cog"></i>
        <span>Category Item</span>
    </a>
    <div id="collapseTwo" class="content bg-primary" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
  
    </div>
</li> --}}

    <!-- Divider -->
    {{-- <hr class="sidebar-divider"> --}}

    <!-- Heading -->
    {{-- <div class="sidebar-heading">
        Addons
    </div> --}}

    <!-- Nav Item - Pages Collapse Menu -->
    {{-- <li class="nav-item">
        <a class="nav-link collapsible collapse" href="#" data-toggle="collapse" data-target="#collapsePages"
            aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-fw fa-folder"></i>
            <span>Pages</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Accounts:</h6>

                @foreach($accounts as $account)
                <a class="collapse-items  " href="utilities-animation.html">{{ $account->account_name }}</a>
            @endforeach
            </div>
        </div>
    </li> --}}

    <!-- Nav Item - Charts -->
    {{-- <li class="nav-item">
        <a class="nav-link" href="charts.html">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Charts</span></a>
    </li> --}}

    <!-- Nav Item - Tables -->
    {{-- <li class="nav-item">
        <a class="nav-link" href="tables.html">
            <i class="fas fa-fw fa-table"></i>
            <span>Tables</span></a>
    </li> --}}

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <a href="{{route('home')}}">
            <img class="sidebar-card-illustration mb-2" src="{{asset('assets/logo/OSR_logo_white.png')}}" alt="...">
        </a>
        <p class="text-center mb-2"><strong>One Square Roof LLC</strong></p>
        {{-- <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a> --}}
    </div>

</ul>

 
<!-- End of Sidebar -->


        <!-- Content Wrapper -->
        <div id="content-wra pper " class="d-flex flex-column" style="background-color: azure;">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle color-white bg-primary d-flex align-items-center justify-content-center">
                        <div class="sidebar-brand-icon">
                            <i class="fa fa-bars" aria-hidden="true"></i>
                        </div>
                    </button>
                    

                    <!-- Topbar Search -->
                    

                    <!-- Topbar Navbar -->
                     

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid ">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
 
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
 
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Transaction</h6>

                                    {{-- Buttons  --}}
                                    <button class="btn btn-success" data-toggle="modal" data-target="#depositModal">+Deposit</button>
                                    <button class="btn btn-danger mx-2" data-toggle="modal" data-target="#expenseModal">+Expense</button>
                                    {{-- End Buttons --}}
                                    <div class="dropdown no-arrow bg-danger">
                                        {{-- <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a> --}}
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-area" style="height:400px; overflow-y: auto;">
                                        <div class=" ">
                                            <div class="table-responsive table-transaction-container ">
                                                <table class="table table-borderless text-capitalize table-striped nowrap">
                                                    <thead>
                                                        <tr style="font-size: 10px;">
                                                            <th></th>
                                                            <th>Name</th>
                                                            <th>Account</th>
                                                            <th>Comment</th>
                                                            <th>Type</th>
                                                            <th>Amount</th>
                                                            <th>Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($transactions as $transaction)
                                                            <tr style="font-size:10px;">
                                                                <td>{{ $transaction->id }}</td>
                                                                <td>{{ Str::limit($transaction->created_by ), 5, ''}}</td>
                                                                <td>{{ Str::limit(optional($transaction->account)->account_name, 7, '') }}</td>                                                                
                                                                <td>{{ Str::limit(($transaction->comment), 10)}}</td>
                                                                <td style="color: {{ $transaction->type === 'deposit' ? 'green' : 'red' }};">
                                                                    {{ Str::limit($transaction->type, 3, '') }}
                                                                </td>
                                                                <td style="color: {{ $transaction->type === 'deposit' ? 'green' : 'red'}}">${{ number_format($transaction->amount, 2) }}</td>
                                                                <td> {{ Str::limit($transaction->created_at->format('l'), 3, '') }}</td>
                                                            </tr>
                                                        @endforeach
                                                        <!-- Add more rows as needed -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    
                                        <!-- Deposit Modal -->
                                        <!-- Deposit Modal -->
                                        <div class="modal fade" id="depositModal" tabindex="-1" aria-labelledby="depositModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content bg-success text-light">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="depositModalLabel">Add Deposit</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('deposits.store') }}" method="POST">
                                                            @csrf
                                                            <div class="form-group">
                                                                <label for="account">Select Account</label>
                                                                <select class="form-control" id="account" name="account_id">
                                                                    @foreach ($accounts as $account)
                                                                        <option value="{{ $account->id }}">{{ $account->account_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="amount">Deposit Amount</label>
                                                                <input type="number" class="form-control" id="amount" name="amount" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="comment">Comment</label>
                                                                <input type="text" class="form-control" id="comment" name="comment" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Choose an Option</label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionTom" value="Tom" required>
                                                                    <label class="form-check-label" for="optionTom">
                                                                        Tom
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionKhanh" value="Khanh" required>
                                                                    <label class="form-check-label" for="optionKhanh">
                                                                        Khanh
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionYeremy" value="Yeremy" required>
                                                                    <label class="form-check-label" for="optionYeremy">
                                                                        Yeremy
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionTong" value="Tong" required>
                                                                    <label class="form-check-label" for="optionTong">
                                                                        Tong
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Expense Modal -->
                                        <div class="modal fade" id="expenseModal" tabindex="-1" aria-labelledby="expenseModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content bg-danger text-light">
                                                    <div class="modal-header ">
                                                        <h5 class="modal-title fw-bolder" id="expenseModalLabel">Add Expense</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('expenses.store') }}" method="POST">
                                                            @csrf
                                                            <div class="form-group">
                                                                <label for="account">Select Account</label>
                                                                <select class="form-control" id="account" name="account_id">
                                                                    @foreach ($accounts as $account)
                                                                        <option value="{{ $account->id }}">{{ $account->account_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="amount">Expense Amount</label>
                                                                <input type="number" class="form-control" id="amount" name="amount" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="category">Comment</label>
                                                                <input type="text" class="form-control" id="comment" name="comment"  required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Choose an Option</label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionTom" value="Tom" required>
                                                                    <label class="form-check-label" for="optionTom">
                                                                        Tom
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionKhanh" value="Khanh" required>
                                                                    <label class="form-check-label" for="optionKhanh">
                                                                        Khanh
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionYeremy" value="Yeremy" required>
                                                                    <label class="form-check-label" for="optionYeremy">
                                                                        Yeremy
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="option" id="optionTong" value="Tong" required>
                                                                    <label class="form-check-label" for="optionTong">
                                                                        Tong
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Account</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        {{-- <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div> --}}
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    @livewire('calculation.IncomeExpense')
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Content Column -->
                        <div class="col-lg-6 mb-4">

                            <!-- Project Card Example -->
                            {{-- <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Projects</h6>
                                </div>
                                <div class="card-body">
                                    <h4 class="small font-weight-bold">Server Migration <span
                                            class="float-right">20%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 20%"
                                            aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Sales Tracking <span
                                            class="float-right">40%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 40%"
                                            aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Customer Database <span
                                            class="float-right">60%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar" role="progressbar" style="width: 60%"
                                            aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Payout Details <span
                                            class="float-right">80%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: 80%"
                                            aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Account Setup <span
                                            class="float-right">Complete!</span></h4>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"
                                            aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div> --}}

                            <!-- Color System -->
                            {{-- <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-primary text-white shadow">
                                        <div class="card-body">
                                            Primary
                                            <div class="text-white-50 small">#4e73df</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-success text-white shadow">
                                        <div class="card-body">
                                            Success
                                            <div class="text-white-50 small">#1cc88a</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-info text-white shadow">
                                        <div class="card-body">
                                            Info
                                            <div class="text-white-50 small">#36b9cc</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-warning text-white shadow">
                                        <div class="card-body">
                                            Warning
                                            <div class="text-white-50 small">#f6c23e</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-danger text-white shadow">
                                        <div class="card-body">
                                            Danger
                                            <div class="text-white-50 small">#e74a3b</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-secondary text-white shadow">
                                        <div class="card-body">
                                            Secondary
                                            <div class="text-white-50 small">#858796</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-light text-black shadow">
                                        <div class="card-body">
                                            Light
                                            <div class="text-black-50 small">#f8f9fc</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-dark text-white shadow">
                                        <div class="card-body">
                                            Dark
                                            <div class="text-white-50 small">#5a5c69</div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                        </div>

                        {{-- <div class="col-lg-6 mb-4">

                            <!-- Illustrations -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Illustrations</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;"
                                            src="img/undraw_posting_photo.svg" alt="...">
                                    </div>
                                    <p>Add some quality, svg illustrations to your project courtesy of <a
                                            target="_blank" rel="nofollow" href="https://undraw.co/">unDraw</a>, a
                                        constantly updated collection of beautiful svg images that you can use
                                        completely free and without attribution!</p>
                                    <a target="_blank" rel="nofollow" href="https://undraw.co/">Browse Illustrations on
                                        unDraw &rarr;</a>
                                </div>
                            </div>

                            <!-- Approach -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Development Approach</h6>
                                </div>
                                <div class="card-body">
                                    <p>SB Admin 2 makes extensive use of Bootstrap 4 utility classes in order to reduce
                                        CSS bloat and poor page performance. Custom CSS classes are used to create
                                        custom components and custom utility classes.</p>
                                    <p class="mb-0">Before working with this theme, you should become familiar with the
                                        Bootstrap framework, especially the utility classes.</p>
                                </div>
                            </div>

                        </div> --}}
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; One Square Roof LLC 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    {{-- <script src="js/jquery.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script> --}}

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <script src="js/custom.js"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    {{-- Custom JS  --}}
    <script src="{{ asset('js/custom.js') }}"></script> </body></body>
    
         <!-- DataTables JS -->
         <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
         <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
         <!-- jEditable Plugin -->
         <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-jeditable/1.7.3/jquery.jeditable.min.js"></script>
    

    <script>
        /*!
 * Start Bootstrap - SB Admin 2 v4.1.3 (https://startbootstrap.com/theme/sb-admin-2)
 * Copyright 2013-2021 Start Bootstrap
 * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin-2/blob/master/LICENSE)
 */

!(function (l) {
    "use strict";
    l("#sidebarToggle, #sidebarToggleTop").on("click", function (e) {
      l("body").toggleClass("sidebar-toggled"),
        l(".sidebar").toggleClass("toggled"),
        l(".sidebar").hasClass("toggled") &&
          l(".sidebar .collapse").collapse("hide");
    }),
      l(window).resize(function () {
        l(window).width() < 768 && l(".sidebar .collapse").collapse("hide"),
          l(window).width() < 480 &&
            !l(".sidebar").hasClass("toggled") &&
            (l("body").addClass("sidebar-toggled"),
            l(".sidebar").addClass("toggled"),
            l(".sidebar .collapse").collapse("hide"));
      }),
      l("body.fixed-nav .sidebar").on(
        "mousewheel DOMMouseScroll wheel",
        function (e) {
          var o;
          768 < l(window).width() &&
            ((o = (o = e.originalEvent).wheelDelta || -o.detail),
            (this.scrollTop += 30 * (o < 0 ? 1 : -1)),
            e.preventDefault());
        }
      ),
      l(document).on("scroll", function () {
        100 < l(this).scrollTop()
          ? l(".scroll-to-top").fadeIn()
          : l(".scroll-to-top").fadeOut();
      }),
      l(document).on("click", "a.scroll-to-top", function (e) {
        var o = l(this);
        l("html, body")
          .stop()
          .animate(
            { scrollTop: l(o.attr("href")).offset().top },
            1e3,
            "easeInOutExpo"
          ),
          e.preventDefault();
      });
  })(jQuery);
  
        </script>
</body>

</html>