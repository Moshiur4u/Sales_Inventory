@extends('FrontEnd.Dashboard.dashboardHeader')
@extends('FrontEnd.Dashboard.dashboardSideContent')
{{-- @extends('FrontEnd.Dashboard.dashboardFooter') --}}
{{-- @include('FrontEnd.Dashboard.dashboardHeader')
@include('FrontEnd.Dashboard.dashboardSideContent')
@include('FrontEnd.Dashboard.dashboardFooter') --}}
<!doctype html>
<html lang="en">
<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--start page wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
                <!-- start-content -->

                         @yield('content')

                <!-- end-content -->
            </div>
        </div>

        <!--end page wrapper -->
    </div>
    <!--end wrapper-->
</body>

<script>
    let table = new DataTable('#myTable', {
        "pageLength": 5,
        "lengthMenu": [
            [5, 10, 25, 50, -1],
            [5, 10, 25, 50, "All"]
        ]
    });
</script>

</html>
