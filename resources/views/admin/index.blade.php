<x-app-layout>
{{-- <x-laravel-ui-adminlte::adminlte-layout> --}}
<!-- Site wrapper -->
{{-- @include('layouts.partials.header-right-auth') --}}

<div class="">
    <!-- Navbar -->
   {{-- @include('layouts.adminLayout.navbar') --}}
    <!-- /.navbar -->
 {{--
    <!-- Main Sidebar Container -->
    @include('layouts.adminLayout.sidebar') --}}


    <!-- Content Wrapper. Contains page content -->
    <div class="">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Fixed Layout</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Layout</a></li>
                <li class="breadcrumb-item active">Fixed Layout</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">

        <div class="container-fluid">
            @livewire('admin.dashboard')
        </div>
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->


    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->
{{-- </x-laravel-ui-adminlte::adminlte-layout> --}}
</x-app-layout>
